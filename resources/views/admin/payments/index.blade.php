@extends('layouts.admin.app')

@section('title', 'Payments Management')

@section('breadcrumb')
    <li class="inline-flex items-center">
        <span class="text-gray-500">Payments</span>
    </li>
@endsection

@section('header-actions')
    <div class="flex items-center space-x-2">
        <button onclick="loadStats()" 
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            <i class="bi bi-arrow-clockwise mr-2"></i> Refresh Stats
        </button>
    </div>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <!-- Header with Stats -->
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center justify-between space-y-4 md:space-y-0 mb-6">
            <h2 class="text-xl font-bold text-gray-800">Payment Transactions</h2>
            
            <div class="flex space-x-3">
                <select id="period-filter" onchange="loadStats()"
                        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    <option value="today">Today</option>
                    <option value="week" selected>This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                    <option value="custom">Custom Range</option>
                </select>
                
                <div id="custom-date-range" class="hidden flex space-x-2">
                    <input type="date" id="start-date" class="border border-gray-300 rounded-lg px-3 py-2">
                    <input type="date" id="end-date" class="border border-gray-300 rounded-lg px-3 py-2">
                    <button onclick="loadStats()" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                        Apply
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div id="stats-container" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg">
                <div class="text-sm text-blue-600">Total Payments</div>
                <div class="text-2xl font-bold text-blue-800">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <div class="text-sm text-green-600">Successful</div>
                <div class="text-2xl font-bold text-green-800">{{ $stats['successful'] }}</div>
            </div>
            <div class="bg-red-50 p-4 rounded-lg">
                <div class="text-sm text-red-600">Failed</div>
                <div class="text-2xl font-bold text-red-800">{{ $stats['failed'] }}</div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <div class="text-sm text-yellow-600">Pending</div>
                <div class="text-2xl font-bold text-yellow-800">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <div class="text-sm text-purple-600">Total Amount</div>
                <div class="text-2xl font-bold text-purple-800">₦{{ number_format($stats['total_amount'], 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reference</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $payment->reference }}</div>
                            <div class="text-sm text-gray-500">{{ $payment->gateway }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payment->order)
                                <a href="{{ route('admin.orders.show', $payment->order) }}" 
                                   class="text-sm text-blue-600 hover:text-blue-800">
                                    {{ $payment->order->order_code }}
                                </a>
                            @else
                                <span class="text-sm text-gray-500">No order linked</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payment->order)
                                <div class="text-sm font-medium text-gray-900">{{ $payment->order->customer_name }}</div>
                                <div class="text-sm text-gray-500">{{ $payment->order->customer_phone }}</div>
                            @else
                                <span class="text-sm text-gray-500">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">₦{{ number_format($payment->amount, 2) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClasses = [
                                    'success' => 'bg-green-100 text-green-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'refunded' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses[$payment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $payment->created_at->format('M d, Y') }}</div>
                            <div class="text-sm text-gray-500">{{ $payment->created_at->format('h:i A') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.payments.show', $payment) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($payment->status === 'pending')
                                    <button onclick="verifyPayment('{{ $payment->id }}')"
                                            class="text-green-600 hover:text-green-900" title="Verify Payment">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                @endif
                                @if($payment->status === 'success' && $payment->order)
                                    <button onclick="showRefundModal('{{ $payment->id }}')"
                                            class="text-red-600 hover:text-red-900" title="Refund Payment">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            <div class="flex flex-col items-center py-8">
                                <i class="bi bi-credit-card text-4xl text-gray-300 mb-3"></i>
                                <p class="text-lg font-medium text-gray-600">No payment records found</p>
                                <p class="text-gray-500">No payment transactions have been recorded yet</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($payments->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $payments->links() }}
        </div>
    @endif
</div>

<!-- Refund Modal -->
<div id="refund-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Refund Payment</h3>
            
            <form id="refund-form" class="space-y-4">
                @csrf
                <input type="hidden" id="refund-payment-id">
                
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
                            <p>Refunds are processed through Paystack and may take 3-5 business days to reflect in customer's account.</p>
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
    // Toggle custom date range
    document.getElementById('period-filter').addEventListener('change', function(e) {
        const customRange = document.getElementById('custom-date-range');
        if (e.target.value === 'custom') {
            customRange.classList.remove('hidden');
        } else {
            customRange.classList.add('hidden');
        }
    });

    // Load stats with period filter
    function loadStats() {
        const period = document.getElementById('period-filter').value;
        let params = { period: period };
        
        if (period === 'custom') {
            const startDate = document.getElementById('start-date').value;
            const endDate = document.getElementById('end-date').value;
            
            if (!startDate || !endDate) {
                alert('Please select both start and end dates for custom range.');
                return;
            }
            
            params.start_date = startDate;
            params.end_date = endDate;
        }
        
        fetch('{{ route("admin.payments.stats") }}?' + new URLSearchParams(params))
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateStats(data.stats);
                }
            })
            .catch(error => {
                console.error('Error loading stats:', error);
            });
    }

    function updateStats(stats) {
        const statsContainer = document.getElementById('stats-container');
        statsContainer.innerHTML = `
            <div class="bg-blue-50 p-4 rounded-lg">
                <div class="text-sm text-blue-600">Total Payments</div>
                <div class="text-2xl font-bold text-blue-800">${stats.total_payments}</div>
            </div>
            <div class="bg-green-50 p-4 rounded-lg">
                <div class="text-sm text-green-600">Successful</div>
                <div class="text-2xl font-bold text-green-800">${stats.successful_payments}</div>
            </div>
            <div class="bg-red-50 p-4 rounded-lg">
                <div class="text-sm text-red-600">Failed</div>
                <div class="text-2xl font-bold text-red-800">${stats.failed_payments}</div>
            </div>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <div class="text-sm text-yellow-600">Pending</div>
                <div class="text-2xl font-bold text-yellow-800">${stats.total_payments - stats.successful_payments - stats.failed_payments}</div>
            </div>
            <div class="bg-purple-50 p-4 rounded-lg">
                <div class="text-sm text-purple-600">Total Amount</div>
                <div class="text-2xl font-bold text-purple-800">₦${parseFloat(stats.total_amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,')}</div>
            </div>
        `;
    }

    // Verify payment
    function verifyPayment(paymentId) {
        if (confirm('Are you sure you want to verify this payment?')) {
            fetch('{{ route("admin.payments.verify", ":paymentId") }}'.replace(':paymentId', paymentId), {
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

    // Refund modal functions
    function showRefundModal(paymentId) {
        document.getElementById('refund-payment-id').value = paymentId;
        document.getElementById('refund-modal').classList.remove('hidden');
    }

    function closeRefundModal() {
        document.getElementById('refund-modal').classList.add('hidden');
        document.getElementById('refund-reason').value = '';
    }

    function submitRefund() {
        const paymentId = document.getElementById('refund-payment-id').value;
        const reason = document.getElementById('refund-reason').value;
        
        if (!reason.trim()) {
            alert('Please enter a refund reason.');
            return;
        }
        
        if (!confirm('Are you sure you want to process this refund?')) {
            return;
        }
        
        fetch('{{ route("admin.payments.refund", ":paymentId") }}'.replace(':paymentId', paymentId), {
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