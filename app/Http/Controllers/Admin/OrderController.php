<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->latest()
            ->paginate(20);
            
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'items.variant']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $order->load(['items.product', 'items.variant']);
        
        // Add the new 'payment_received' status
        $statuses = [
            'pending' => 'Pending',
            'payment_received' => 'Payment Received', // Add this
            'confirmed' => 'Confirmed',
            'processing' => 'Processing',
            'shipped' => 'Shipped',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled'
        ];
        
        $paymentStatuses = [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'failed' => 'Failed',
            'refunded' => 'Refunded'
        ];
        
        return view('admin.orders.edit', compact('order', 'statuses', 'paymentStatuses'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,payment_received,confirmed,processing,shipped,delivered,cancelled', // Updated
            'payment_status' => 'required|in:pending,paid,failed,refunded',
            'admin_notes' => 'nullable|string',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email',
            'customer_address' => 'nullable|string',
            'customer_city' => 'nullable|string',
            'customer_state' => 'nullable|string',
            'shipping_amount' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0'
        ]);

        // Recalculate total if amounts changed
        if (isset($validated['shipping_amount']) || isset($validated['tax_amount']) || isset($validated['discount_amount'])) {
            $validated['total_amount'] = $order->subtotal 
                + ($validated['tax_amount'] ?? $order->tax_amount)
                + ($validated['shipping_amount'] ?? $order->shipping_amount)
                - ($validated['discount_amount'] ?? $order->discount_amount);
        }

        // Update delivered_at timestamp if status changed to delivered
        if ($validated['status'] === 'delivered' && $order->status !== 'delivered') {
            $validated['delivered_at'] = now();
        }

        // Update paid_at timestamp if payment status changed to paid
        if ($validated['payment_status'] === 'paid' && $order->payment_status !== 'paid') {
            $validated['paid_at'] = now();
        }

        $order->update($validated);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        DB::beginTransaction();
        
        try {
            // Delete order items
            $order->items()->delete();
            
            // Delete the order
            $order->delete();
            
            DB::commit();
            
            return redirect()->route('admin.orders.index')
                ->with('success', 'Order deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error deleting order: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,payment_received,confirmed,processing,shipped,delivered,cancelled' // Updated
        ]);

        $order->update(['status' => $request->status]);

        if ($request->status === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.'
        ]);
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded'
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        if ($request->payment_status === 'paid') {
            $order->update(['paid_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated successfully.'
        ]);
    }

    public function printInvoice(Order $order)
    {
        $order->load(['items.product', 'items.variant']);
        return view('admin.orders.invoice', compact('order'));
    }

    public function exportOrders(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'nullable|string'
        ]);

        $query = Order::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->with('items')->get();

        return response()->json([
            'success' => true,
            'count' => $orders->count(),
            'data' => $orders
        ]);
    }

    /**
     * Admin: Resend WhatsApp link for delivery negotiation
     */
    public function resendWhatsAppLink(Order $order)
    {
        try {
            if ($order->payment_status !== 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order is not paid yet.'
                ], 400);
            }

            // Create a simple WhatsApp link
            $whatsappNumber = '+2348100000000'; // Replace with your delivery agent number
            $message = "Order #{$order->order_code} needs delivery negotiation. Customer: {$order->customer_name}, Phone: {$order->full_phone}, Address: {$order->customer_address}";
            $encodedMessage = urlencode($message);
            
            $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";
            
            $order->update(['whatsapp_link' => $whatsappLink]);
            
            return response()->json([
                'success' => true,
                'message' => 'WhatsApp link generated.',
                'whatsapp_link' => $whatsappLink
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}