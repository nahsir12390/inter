<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentLog;
use App\Models\Order;
use App\Services\PaystackService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paystackService;
    protected $settingService;

    public function __construct(PaystackService $paystackService, SettingService $settingService)
    {
        $this->paystackService = $paystackService;
        $this->settingService = $settingService;
    }

    public function index()
    {
        $payments = PaymentLog::with('order')
            ->latest()
            ->paginate(20);
            
        $stats = [
            'total' => PaymentLog::count(),
            'successful' => PaymentLog::successful()->count(),
            'failed' => PaymentLog::failed()->count(),
            'pending' => PaymentLog::pending()->count(),
            'total_amount' => PaymentLog::successful()->sum('amount')
        ];
        
        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function show(PaymentLog $payment)
    {
        $payment->load('order.items');
        return view('admin.payments.show', compact('payment'));
    }

    public function verifyPayment(Request $request, PaymentLog $payment)
    {
        try {
            // Use PaystackService to verify payment
            $result = $this->paystackService->verifyTransaction($payment->reference);
            
            if ($result['success']) {
                $payment->update([
                    'status' => $result['data']['status'],
                    'transaction_data' => $result['data'],
                    'is_reconciled' => true,
                    'reconciled_at' => now()
                ]);

                if ($result['data']['status'] === 'success' && $payment->order) {
                    // Update order (NO shipping included)
                    $payment->order->update([
                        'payment_status' => 'paid',
                        'status' => 'payment_received',
                        'paid_at' => now(),
                        'shipping_amount' => 0,
                        'total_amount' => $payment->order->subtotal + $payment->order->tax_amount
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Payment verified and order updated.',
                        'status' => 'success'
                    ]);
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Payment verified.',
                    'status' => $result['data']['status']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Payment verification failed.'
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Admin payment verification error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error verifying payment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function refundPayment(Request $request, PaymentLog $payment)
    {
        $request->validate([
            'reason' => 'required|string|max:255'
        ]);

        try {
            $payment->update([
                'status' => 'refunded',
                'metadata' => array_merge($payment->metadata ?? [], [
                    'refund_reason' => $request->reason,
                    'refunded_at' => now()->toDateTimeString()
                ])
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'refunded',
                    'status' => 'cancelled'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment refund initiated successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Refund payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error processing refund: ' . $e->getMessage()
            ], 500);
        }
    }

    public function resendNotification(Request $request, Order $order)
    {
        $request->validate([
            'type' => 'required|in:whatsapp,email,both'
        ]);

        try {
            $responses = [];
            
            if (in_array($request->type, ['whatsapp', 'both'])) {
                if ($order->whatsapp_link) {
                    $responses['whatsapp'] = [
                        'success' => true,
                        'link' => $order->whatsapp_link,
                        'message' => 'WhatsApp link already exists.'
                    ];
                } else {
                    // Create a simple WhatsApp link
                    $whatsappNumber = $this->settingService->whatsappNumber();
                    $whatsappNumber = preg_replace('/[^0-9+]/', '', $whatsappNumber);
                    
                    if (!str_starts_with($whatsappNumber, '+') && !str_starts_with($whatsappNumber, '234')) {
                        $whatsappNumber = '234' . ltrim($whatsappNumber, '0');
                    }
                    
                    $message = "Order #{$order->order_code} - Customer: {$order->customer_name} - Phone: {$order->full_phone}";
                    $encodedMessage = urlencode($message);
                    
                    $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";
                    $order->update(['whatsapp_link' => $whatsappLink]);
                    
                    $responses['whatsapp'] = [
                        'success' => true,
                        'link' => $whatsappLink,
                        'message' => 'WhatsApp link generated.'
                    ];
                }
            }
            
            if (in_array($request->type, ['email', 'both'])) {
                // You would need to create email sending logic here
                $responses['email'] = [
                    'success' => false,
                    'message' => 'Email sending not implemented yet.'
                ];
            }

            return response()->json([
                'success' => true,
                'message' => 'Notifications processed.',
                'data' => $responses
            ]);

        } catch (\Exception $e) {
            Log::error('Resend notification error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error sending notification: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStats(Request $request)
    {
        $request->validate([
            'period' => 'nullable|in:today,week,month,year,custom',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $period = $request->get('period', 'month');
        
        $query = PaymentLog::query();
        
        switch ($period) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month)
                      ->whereYear('created_at', now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', now()->year);
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $query->whereBetween('created_at', [
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59'
                    ]);
                }
                break;
        }

        $stats = [
            'total_payments' => $query->count(),
            'successful_payments' => $query->clone()->successful()->count(),
            'failed_payments' => $query->clone()->failed()->count(),
            'total_amount' => $query->clone()->successful()->sum('amount'),
            'average_amount' => $query->clone()->successful()->avg('amount') ?? 0
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'period' => $period
        ]);
    }
}