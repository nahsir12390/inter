<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\SettingService;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
    }

    public function index()
    {
        return view('frontend.track.index', [
            'siteTitle' => 'Track Your Order - ' . $this->settingService->storeName(),
        ]);
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_code' => 'required|string|max:20',
            'customer_email' => 'required|email',
        ]);

        $order = Order::where('order_code', $request->order_code)
            ->where('customer_email', $request->customer_email)
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found. Please check your order code and email.');
        }

        return view('frontend.track.result', [
            'order' => $order,
            'siteTitle' => 'Order #' . $order->order_code . ' - ' . $this->settingService->storeName(),
        ]);
    }

    public function getOrderDetails($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.'
            ], 404);
        }

        $order->load('items');
        
        return response()->json([
            'success' => true,
            'order' => [
                'order_code' => $order->order_code,
                'delivery_code' => $order->delivery_code,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'created_at' => $order->created_at->format('F j, Y, g:i a'),
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->full_phone,
                'customer_address' => $order->customer_address,
                'customer_city' => $order->customer_city,
                'customer_state' => $order->customer_state,
                'customer_country' => $order->customer_country_name,
                'items' => $order->items->map(function($item) {
                    return [
                        'product_name' => $item->product_name,
                        'quantity' => $item->quantity,
                        'unit_price' => $this->settingService->formatPrice($item->unit_price),
                        'subtotal' => $this->settingService->formatPrice($item->subtotal),
                        'attributes' => $item->attributes_text,
                    ];
                }),
                'summary' => [
                    'subtotal' => $this->settingService->formatPrice($order->subtotal),
                    'shipping' => $this->settingService->formatPrice($order->shipping_amount),
                    'tax' => $this->settingService->formatPrice($order->tax_amount),
                    'discount' => $this->settingService->formatPrice($order->discount_amount),
                    'total' => $this->settingService->formatPrice($order->total_amount),
                ],
                'timeline' => $this->getOrderTimeline($order),
            ]
        ]);
    }

    private function getOrderTimeline($order)
    {
        $timeline = [];
        
        // Order created
        $timeline[] = [
            'date' => $order->created_at->format('Y-m-d H:i:s'),
            'title' => 'Order Placed',
            'description' => 'Your order has been received.',
            'status' => 'completed',
        ];
        
        // Payment received
        if ($order->payment_status === 'paid' && $order->paid_at) {
            $timeline[] = [
                'date' => $order->paid_at->format('Y-m-d H:i:s'),
                'title' => 'Payment Received',
                'description' => 'Payment has been confirmed.',
                'status' => 'completed',
            ];
        }
        
        // Order status updates
        if ($order->status === 'confirmed') {
            $timeline[] = [
                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                'title' => 'Order Confirmed',
                'description' => 'Your order is being processed.',
                'status' => 'completed',
            ];
        }
        
        if ($order->status === 'processing') {
            $timeline[] = [
                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                'title' => 'Processing',
                'description' => 'Your order is being prepared for delivery.',
                'status' => 'completed',
            ];
        }
        
        if ($order->status === 'shipped') {
            $timeline[] = [
                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                'title' => 'Shipped',
                'description' => 'Your order has been shipped.',
                'status' => 'completed',
            ];
        }
        
        if ($order->status === 'delivered' && $order->delivered_at) {
            $timeline[] = [
                'date' => $order->delivered_at->format('Y-m-d H:i:s'),
                'title' => 'Delivered',
                'description' => 'Your order has been delivered.',
                'status' => 'completed',
            ];
        }
        
        // Current status
        if ($order->status === 'pending') {
            $timeline[] = [
                'date' => now()->format('Y-m-d H:i:s'),
                'title' => 'Awaiting Payment',
                'description' => 'Waiting for payment confirmation.',
                'status' => 'current',
            ];
        } elseif ($order->status === 'payment_received') {
            $timeline[] = [
                'date' => now()->format('Y-m-d H:i:s'),
                'title' => 'Payment Received',
                'description' => 'Contact delivery agent via WhatsApp link.',
                'status' => 'current',
            ];
        } elseif ($order->status === 'cancelled') {
            $timeline[] = [
                'date' => $order->updated_at->format('Y-m-d H:i:s'),
                'title' => 'Cancelled',
                'description' => 'Your order has been cancelled.',
                'status' => 'cancelled',
            ];
        }
        
        return $timeline;
    }
}