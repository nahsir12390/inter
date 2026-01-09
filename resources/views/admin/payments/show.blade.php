@extends('layouts.admin.app')

@section('title', 'Payment Details: ' . $payment->reference)

@section('breadcrumb')
    <li class="inline-flex items-center">
        <a href="{{ route('admin.payments.index') }}" class="text-gray-500 hover:text-primary-pink">Payments</a>
    </li>
    <li class="inline-flex items-center">
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-500">{{ $payment->reference }}</span>
    </li>
@endsection

@section('header-actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.payments.index') }}" 
           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="bi bi-arrow-left mr-2"></i> Back to Payments
        </a>
        @if($payment->order)
            <a href="{{ route('admin.orders.show', $payment->order) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="bi bi-receipt mr-2"></i> View Order
            </a>
        @endif
    </div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Payment Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Payment Overview Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col md:flex-row md:items-start justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Payment #{{ $payment->reference }}</h2>
                    <div class="flex items-center space-x-4 text-gray-600">
                        <span class="flex items-center">
                            <i class="bi bi-calendar mr-2"></i>
                            {{ $payment->created_at->format('M d, Y h:i A') }}
                        </span>
                        <span class="flex items-center">
                            <i class="bi bi-credit-card mr-2"></i>
                            {{ ucfirst($payment->gateway) }}
                        </span>
                    </div>
                </div>
                <div class="mt-4 md:mt-0">
                    @php
                        $statusClasses = [
                            'success' => 'bg-green-100 text-green-800',
                            'failed' => 'bg-red-100 text-red-800',
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'refunded' => 'bg-gray-100 text-gray-800',
                        ];
                    @endphp
                    <span class="px-4 py-2 text-sm font-semibold rounded-full {{ $statusClasses[$payment->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>
            </div>
            
            <!-- Payment Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Information</h3>
                    <div class="space-y-3">
                        <div>
                            <div class="text-sm text-gray-600">Amount</div>
                            <div class="text-2xl font-bold text-gray-800">₦{{ number_format($payment->amount, 2) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Currency</div>
                            <div class="text-sm font-medium text-gray-900">{{ $payment->currency }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Gateway</div>
                            <div class="text-sm font-medium text-gray-900">{{ ucfirst($payment->gateway) }}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Transaction Reference</div>
                            <div class="text-sm font-medium text-gray-900">{{ $payment->reference }}</div>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer Information</h3>
                    @if($payment->order)
                        <div class="space-y-3">
                            <div>
                                <div class="text-sm text-gray-600">Customer Name</div>
                                <div class="text-sm font-medium text-gray-900">{{ $payment->order->customer_name }}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-600">Phone Number</div>
                                <div class="text-sm font-medium text-gray-900">{{ $payment->order->full_phone }}</div>
                            </div>
                            @if($payment->order->customer_email)
                                <div>
                                    <div class="text-sm text-gray-600">Email Address</div>
                                    <div class="text-sm font-medium text-gray-900">{{ $payment->order->customer_email }}</div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-gray-500">No customer information available</div>
                    @endif
                </div>
            </div>
            
            <!-- Order Information -->
            @if($payment->order)
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Information</h3>
                <div class="space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Order Code</div>
                            <div class="text-sm font-medium text-gray-900">
                                <a href="{{ route('admin.orders.show', $payment->order) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    {{ $payment->order->order_code }}
                                </a>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Delivery Code</div>
                            <div class="text-sm font-medium text-gray-900">{{ $payment->order->delivery_code }}</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Order Status</div>
                            <div class="text-sm font-medium text-gray-900">
                                <span class="px-2 py-1 text-xs rounded-full {{ $payment->order->status_badge_class }}">
                                    {{ ucfirst($payment->order->status) }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Payment Status</div>
                            <div class="text-sm font-medium text-gray-900">
                                <span class="px-2 py-1 text-xs rounded-full {{ $payment->order->payment_status_badge_class }}">
                                    {{ ucfirst($payment->order->payment_status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Order Items -->
        @if($payment->order && $payment->order->items->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="space-y-4">
                @foreach($payment->order->items as $item)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 h-16 w-16">
                                @if($item->product && $item->product->main_image_url)
                                    <img class="h-16 w-16 rounded-lg object-cover" 
                                         src="{{ $item->product->main_image_url }}" 
                                         alt="{{ $item->product_name }}">
                                @else
                                    <div class="h-16 w-16 rounded-lg bg-gradient-to-r from-gray-200 to-gray-300 flex items-center justify-center">
                                        <i class="bi bi-box text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $item->product_name }}</div>
                                <div class="text-sm text-gray-500">SKU: {{ $item->product_sku }}</div>
                                @if($item->attributes_text)
                                    <div class="text-xs text-gray-500">{{ $item->attributes_text }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-sm font-semibold text-gray-900">{{ $item->formatted_unit_price }}</div>
                            <div class="text-sm text-gray-500">Qty: {{ $item->quantity }}</div>
                            <div class="text-sm font-semibold text-gray-900">{{ $item->formatted_subtotal }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Raw Metadata -->
        @if($payment->metadata)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Metadata</h3>
            <div class="bg-gray-50 rounded-lg p-4">
                <pre class="text-sm text-gray-800 whitespace-pre-wrap overflow-auto max-h-64">{{ json_encode($payment->metadata, JSON_PRETTY_PRINT) }}</pre>
            </div>
        </div>
        @endif
    </div>

    <!-- Right Column: Actions & Timeline -->
    <div class="space-y-6">
        <!-- Payment Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Actions</h3>
            <div class="space-y-3">
                @if($payment->status === 'pending')
                    <button onclick="verifyPayment()" 
                            class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center justify-center">
                        <i class="bi bi-check-lg mr-2"></i> Verify Payment
                    </button>
                @endif
                
                @if($payment->status === 'success' && $payment->order)
                    <button onclick="showRefundModal()" 
                            class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center">
                        <i class="bi bi-arrow-return-left mr-2"></i> Refund Payment
                    </button>
                    
                    <button onclick="resendNotification('whatsapp')" 
                            class="w-full px-4 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition flex items-center justify-center">
                        <i class="bi bi-whatsapp mr-2"></i> Resend WhatsApp
                    </button>
                @endif
                
                @if($payment->order)
                    <a href="{{ route('admin.orders.print-invoice', $payment->order) }}" target="_blank"
                       class="block w-full px-4 py-3 text-center bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="bi bi-printer mr-2"></i> Print Invoice
                    </a>
                @endif
            </div>
        </div>

        <!-- Payment Timeline -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Timeline</h3>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                            <i class="bi bi-credit-card text-green-600 text-sm"></i>
                        </div>
                    </div>
                    <div class="ml-3">
                        <div class="text-sm font-medium text-gray-900">Payment Initiated</div>
                        <div class="text-sm text-gray-500">{{ $payment->created_at->format('M d, Y h:i A') }}</div>
                    </div>
                </div>
                
                @if($payment->status === 'success')
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="bi bi-check-lg text-green-600 text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-sm font-medium text-gray-900">Payment Successful</div>
                            <div class="text-sm text-gray-500">Verified by {{ $payment->gateway }}</div>
                        </div>
                    </div>
                @endif
                
                @if($payment->status === 'failed')
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                <i class="bi bi-x-lg text-red-600 text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-sm font-medium text-gray-900">Payment Failed</div>
                            <div class="text-sm text-gray-500">{{ $payment->error_message ?? 'Unknown error' }}</div>
                        </div>
                    </div>
                @endif
                
                @if($payment->status === 'refunded' && isset($payment->metadata['refunded_at']))
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                                <i class="bi bi-arrow-return-left text-gray-600 text-sm"></i>
                            </div>
                        </div>
                        <div class="ml-3">
                            <div class="text-sm font-medium text-gray-900">Payment Refunded</div>
                            <div class="text-sm text-gray-500">{{ $payment->metadata['refund_reason'] ?? 'Refund processed' }}</div>
                            <div class="text-sm text-gray-500">{{ date('M d, Y h:i A', strtotime($payment->metadata['refunded_at'])) }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Technical Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Technical Details</h3>
            <div class="space-y-3 text-sm">
                <div>
                    <div class="text-gray-600">Payment ID</div>
                    <div class="font-mono text-gray-900">{{ $payment->id }}</div>
                </div>
                <div>
                    <div class="text-gray-600">Gateway Reference</div>
                    <div class="font-mono text-gray-900">{{ $payment->gateway_reference ?? 'N/A' }}</div>
                </div>
                <div>
                    <div class="text-gray-600">IP Address</div>
                    <div class="font-mono text-gray-900">{{ $payment->ip_address ?? 'N/A' }}</div>
                </div>
                <div>
                    <div class="text-gray-600">User Agent</div>
                    <div class="font-mono text-gray-900 truncate" title="{{ $payment->user_agent ?? 'N/A' }}">
                        {{ $payment->user_agent ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Refund Modal -->
<div id="refund-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Refund Payment</h3>
            
            <form id="refund-form" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Refund Reason *</label>
                    <textarea id="refund-reason" rows="3" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent"
                              placeholder="Enter reason for refund..."></textarea>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3">
                    <div class="flex">
                        <i class="bi bi-exclamation-triangle text-yellow-600 mr-2"></i>
                        <div class="text-sm text-yellow-800">
                            <p class="font-medium">Important:</p>
                            <p>Refund Amount: ₦{{ number_format($payment->amount, 2) }}</p>
                            <p>Refunds are processed through Paystack and may take 3-5 business days.</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeRefundModal()" 
                            class="px-4 py-2 text-gray-600 hover:text-gray-800">
                        Cancel
                    </button>
                    <button type="button" onclick="submitRefund()" 
                            class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:opacity-90">
                        Process Refund
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function verifyPayment() {
        if (confirm('Are you sure you want to verify this payment?')) {
            fetch('{{ route("admin.payments.verify", $payment) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => {
                alert('Error verifying payment');
            });
        }
    }

    function resendNotification(type) {
        if (!confirm('Resend ' + type + ' notification?')) {
            return;
        }

       fetch('{{ route("admin.orders.resend-notification", $payment->order) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ type: type })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success && data.whatsapp_link) {
                window.open(data.whatsapp_link, '_blank');
            }
        })
        .catch(error => {
            alert('Error sending notification');
        });
    }

    function showRefundModal() {
        document.getElementById('refund-modal').classList.remove('hidden');
    }

    function closeRefundModal() {
        document.getElementById('refund-modal').classList.add('hidden');
        document.getElementById('refund-reason').value = '';
    }

    function submitRefund() {
        const reason = document.getElementById('refund-reason').value;
        
        if (!reason.trim()) {
            alert('Please enter a refund reason.');
            return;
        }
        
        if (!confirm('Are you sure you want to process this refund?')) {
            return;
        }
        
        fetch('{{ route("admin.payments.refund", $payment) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ reason: reason })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                closeRefundModal();
                location.reload();
            }
        })
        .catch(error => {
            alert('Error processing refund');
        });
    }

    // Close modal when clicking outside
    document.getElementById('refund-modal').addEventListener('click', function(e) {
        if (e.target.id === 'refund-modal') {
            closeRefundModal();
        }
    });
</script>
@endpush