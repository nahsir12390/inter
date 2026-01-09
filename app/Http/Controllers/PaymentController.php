<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentLog;
use App\Services\PaystackService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    protected $paystackService;
    protected $settingService;

    public function __construct(PaystackService $paystackService, SettingService $settingService)
    {
        $this->paystackService = $paystackService;
        $this->settingService = $settingService;
    }

    public function callback(Request $request)
    {
        $reference = $request->query('reference');
        
        Log::info('Payment callback received', [
            'reference' => $reference,
            'all_params' => $request->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);
        
        if (!$reference) {
            Log::error('Payment callback: No reference provided');
            return redirect()->route('home')->with('error', 'Invalid payment reference.');
        }
        
        // Check if we've already processed this payment (prevent duplicate processing)
        $existingLog = PaymentLog::where('reference', $reference)->first();
        if ($existingLog && $existingLog->status === 'success') {
            Log::info('Payment already processed', ['reference' => $reference]);
            
            // Redirect to success page if order exists
            $order = Order::where('payment_reference', $reference)->first();
            if ($order) {
                return redirect()->route('checkout.success', ['orderCode' => $order->order_code])
                    ->with('success', 'Payment already processed successfully.');
            }
            
            return redirect()->route('home')->with('info', 'Payment already processed.');
        }
        
        // Verify payment with Paystack
        Log::info('Verifying Paystack payment', ['reference' => $reference]);
        $verification = $this->paystackService->verifyTransaction($reference);
        
        Log::info('Paystack verification response', [
            'success' => $verification['success'],
            'status' => $verification['data']['status'] ?? 'unknown',
            'message' => $verification['message'] ?? 'No message'
        ]);
        
        if ($verification['success']) {
            $transaction = $verification['data'];
            
            DB::beginTransaction();
            
            try {
                // Log the payment
                $paymentLog = PaymentLog::create([
                    'reference' => $reference,
                    'order_code' => $transaction['metadata']['order_code'] ?? null,
                    'amount' => $this->paystackService->convertFromSmallestUnit($transaction['amount'], $transaction['currency']),
                    'currency' => $transaction['currency'],
                    'status' => $transaction['status'],
                    'transaction_data' => $transaction,
                    'event_type' => 'payment_callback',
                    'metadata' => $transaction['metadata'] ?? [],
                ]);
                
                if ($transaction['status'] === 'success') {
                    // Find the order
                    $orderCode = $transaction['metadata']['order_code'] ?? null;
                    
                    if (!$orderCode) {
                        // Try to find order by payment reference
                        $order = Order::where('payment_reference', $reference)->first();
                    } else {
                        $order = Order::where('order_code', $orderCode)->first();
                    }
                    
                    if ($order) {
                        // Update order status
                        $order->update([
                            'payment_status' => 'paid',
                            'status' => 'payment_received',
                            'paid_at' => now(),
                            'payment_reference' => $reference,
                        ]);
                        
                        // Generate WhatsApp link for delivery negotiation
                        try {
                            $whatsappLink = $order->generateWhatsAppLink();
                            $order->update(['whatsapp_link' => $whatsappLink]);
                            Log::info('WhatsApp link generated', ['order_code' => $order->order_code]);
                        } catch (\Exception $e) {
                            Log::warning('Failed to generate WhatsApp link', [
                                'order_code' => $order->order_code,
                                'error' => $e->getMessage()
                            ]);
                        }
                        
                        // Mark payment as reconciled
                        $paymentLog->update(['is_reconciled' => true, 'reconciled_at' => now()]);
                        
                        Log::info('Payment successful for order', [
                            'order_code' => $order->order_code,
                            'reference' => $reference,
                            'amount' => $order->total_amount
                        ]);
                        
                        DB::commit();
                        
                        // Redirect to success page
                        return redirect()->route('checkout.success', ['orderCode' => $order->order_code])
                            ->with('success', 'Payment successful! Your order has been confirmed.');
                    } else {
                        DB::rollBack();
                        Log::error('Payment callback: Order not found', [
                            'order_code' => $orderCode,
                            'reference' => $reference,
                            'metadata' => $transaction['metadata'] ?? []
                        ]);
                        
                        return redirect()->route('home')->with('error', 'Order not found. Please contact support with reference: ' . $reference);
                    }
                } else {
                    // Payment failed or abandoned
                    $orderCode = $transaction['metadata']['order_code'] ?? null;
                    $paymentLog->update(['error_message' => 'Payment status: ' . $transaction['status']]);
                    
                    if ($orderCode) {
                        $order = Order::where('order_code', $orderCode)->first();
                        if ($order) {
                            $order->update([
                                'payment_status' => 'failed',
                                'status' => 'pending'
                            ]);
                            
                            Log::warning('Payment failed for order', [
                                'order_code' => $orderCode,
                                'reference' => $reference,
                                'status' => $transaction['status']
                            ]);
                            
                            DB::commit();
                            
                            return redirect()->route('checkout.failed', ['orderCode' => $orderCode])
                                ->with('error', 'Payment ' . $transaction['status'] . '. Please try again.');
                        }
                    }
                    
                    DB::commit();
                    return redirect()->route('home')->with('error', 'Payment ' . $transaction['status'] . '. Please try again.');
                }
                
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Payment callback processing error', [
                    'reference' => $reference,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return redirect()->route('home')->with('error', 'Error processing payment. Please contact support.');
            }
        } else {
            Log::error('Payment verification failed', [
                'reference' => $reference,
                'error' => $verification['message'] ?? 'Unknown error',
                'response' => $verification
            ]);
            
            return redirect()->route('home')->with('error', 'Payment verification failed: ' . ($verification['message'] ?? 'Unknown error'));
        }
    }

    /**
     * Simple webhook handler (kept for compatibility, but you can remove if not needed)
     */
    public function webhook(Request $request)
    {
        Log::info('Webhook received but not used in callback-only mode', [
            'event' => $request->input('event'),
            'reference' => $request->input('data.reference')
        ]);
        
        // Since we're using callback only, just acknowledge the webhook
        return response()->json(['status' => 'success', 'message' => 'Callback mode active']);
    }

    /**
     * Check payment status via AJAX
     */
    public function checkPaymentStatus($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.'
            ], 404);
        }
        
        // If payment is already successful, return success
        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'paid' => true,
                'order' => [
                    'order_code' => $order->order_code,
                    'payment_status' => $order->payment_status,
                    'status' => $order->status,
                    'whatsapp_link' => $order->whatsapp_link,
                    'total' => $this->settingService->formatPrice($order->total_amount),
                    'paid_at' => $order->paid_at ? $order->paid_at->format('Y-m-d H:i:s') : null,
                ]
            ]);
        }
        
        // If there's a payment reference, check with Paystack
        if ($order->payment_reference) {
            $verification = $this->paystackService->verifyTransaction($order->payment_reference);
            
            if ($verification['success'] && $verification['data']['status'] === 'success') {
                // Update order status
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'payment_received',
                    'paid_at' => now(),
                ]);
                
                // Generate WhatsApp link
                $whatsappLink = $order->generateWhatsAppLink();
                $order->update(['whatsapp_link' => $whatsappLink]);
                
                return response()->json([
                    'success' => true,
                    'paid' => true,
                    'message' => 'Payment verified successfully',
                    'order' => [
                        'order_code' => $order->order_code,
                        'payment_status' => $order->payment_status,
                        'status' => $order->status,
                        'whatsapp_link' => $whatsappLink,
                        'total' => $this->settingService->formatPrice($order->total_amount),
                        'paid_at' => $order->paid_at->format('Y-m-d H:i:s'),
                    ]
                ]);
            }
        }
        
        return response()->json([
            'success' => true,
            'paid' => false,
            'order' => [
                'order_code' => $order->order_code,
                'payment_status' => $order->payment_status,
                'status' => $order->status,
                'whatsapp_link' => $order->whatsapp_link,
                'total' => $this->settingService->formatPrice($order->total_amount),
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
            ],
            'message' => 'Payment is still pending'
        ]);
    }

    /**
     * Manually verify a payment (for admin use)
     */
    public function manualVerify(Request $request)
    {
        $request->validate([
            'reference' => 'required|string',
        ]);
        
        $verification = $this->paystackService->verifyTransaction($request->reference);
        
        if ($verification['success']) {
            $transaction = $verification['data'];
            
            return response()->json([
                'success' => true,
                'data' => [
                    'reference' => $transaction['reference'],
                    'status' => $transaction['status'],
                    'amount' => $this->paystackService->convertFromSmallestUnit($transaction['amount'], $transaction['currency']),
                    'currency' => $transaction['currency'],
                    'paid_at' => $transaction['paid_at'] ?? null,
                    'metadata' => $transaction['metadata'] ?? [],
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => $verification['message'] ?? 'Verification failed'
        ], 400);
    }

    /**
     * Payment success page (redirect target from callback)
     */
    public function success(Request $request)
    {
        $orderCode = $request->query('order_code');
        
        if (!$orderCode) {
            return redirect()->route('home')->with('error', 'No order specified.');
        }
        
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }
        
        return view('frontend.payment.success', [
            'order' => $order,
            'siteTitle' => 'Payment Success - ' . $this->settingService->storeName(),
        ]);
    }

    /**
     * Payment failed page
     */
    public function failed(Request $request)
    {
        $orderCode = $request->query('order_code');
        
        if (!$orderCode) {
            return redirect()->route('home')->with('error', 'No order specified.');
        }
        
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }
        
        return view('frontend.payment.failed', [
            'order' => $order,
            'siteTitle' => 'Payment Failed - ' . $this->settingService->storeName(),
        ]);
    }

    /**
     * Payment pending page (for pending transactions)
     */
    public function pending(Request $request)
    {
        $orderCode = $request->query('order_code');
        
        if (!$orderCode) {
            return redirect()->route('home')->with('error', 'No order specified.');
        }
        
        $order = Order::where('order_code', $orderCode)->first();
        
        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }
        
        return view('frontend.payment.pending', [
            'order' => $order,
            'siteTitle' => 'Payment Pending - ' . $this->settingService->storeName(),
        ]);
    }
}