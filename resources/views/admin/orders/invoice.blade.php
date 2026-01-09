<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $order->order_code }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
            .invoice-container { box-shadow: none !important; border: none !important; }
        }
        
        @page {
            margin: 0.5in;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: white !important;
        }
        
        .invoice-header {
            background: linear-gradient(135deg, var(--primary-pink) 0%, var(--secondary-pink) 100%);
            color: white;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-4xl mx-auto p-8 bg-white rounded-xl shadow-lg border border-gray-200 invoice-container">
        <!-- Print Controls -->
        <div class="no-print mb-6 flex justify-between items-center p-4 bg-gray-50 rounded-lg">
            <div>
                <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    <i class="bi bi-arrow-left mr-2"></i>
                    Back to Order
                </a>
            </div>
            <div class="flex space-x-2">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-printer mr-2"></i>
                    Print Invoice
                </button>
                <button onclick="downloadPDF()" class="inline-flex items-center px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-download mr-2"></i>
                    Download PDF
                </button>
            </div>
        </div>
        
        <!-- Invoice Header -->
        <div class="invoice-header rounded-xl p-6 mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">INVOICE</h1>
                    <p class="text-sm opacity-90">ACE ORBIS - Stylish International E-commerce</p>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold">{{ $order->order_code }}</h2>
                    <p class="text-sm opacity-90">Delivery: {{ $order->delivery_code }}</p>
                    <p class="text-sm opacity-90">{{ $order->created_at->format('F d, Y') }}</p>
                </div>
            </div>
        </div>
        
        <!-- Company & Customer Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
            <!-- Company Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">From:</h3>
                <div class="p-4 border border-gray-200 rounded-lg">
                    <p class="font-bold text-lg">ACE ORBIS</p>
                    <p class="text-gray-600">Stylish International E-commerce</p>
                    <p class="text-gray-600">Online Store</p>
                    <p class="text-gray-600">support@aceorbis.com</p>
                    <p class="text-gray-600">www.aceorbis.com</p>
                </div>
            </div>
            
            <!-- Customer Info -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">To:</h3>
                <div class="p-4 border border-gray-200 rounded-lg">
                    <p class="font-bold text-lg">{{ $order->customer_name }}</p>
                    @if($order->customer_email)
                    <p class="text-gray-600">{{ $order->customer_email }}</p>
                    @endif
                    <p class="text-gray-600">{{ $order->full_phone }}</p>
                    @if($order->customer_address)
                    <p class="text-gray-600">{{ $order->customer_address }}</p>
                    @endif
                    @if($order->customer_city)
                    <p class="text-gray-600">{{ $order->customer_city }}, {{ $order->customer_state }}</p>
                    @endif
                    @if($order->customer_country)
                    <p class="text-gray-600">{{ $order->customer_country }}</p>
                    @endif
                    @if($order->customer_postal_code)
                    <p class="text-gray-600">Postal Code: {{ $order->customer_postal_code }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Order Details -->
        <div class="mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Order Status</p>
                    <p class="text-lg font-semibold capitalize">{{ $order->status }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-500">Payment Status</p>
                    <p class="text-lg font-semibold capitalize">{{ $order->payment_status }}</p>
                </div>
            </div>
            
            @if($order->paid_at)
            <div class="p-4 bg-green-50 border border-green-200 rounded-lg mb-4">
                <p class="text-sm text-green-600">
                    <i class="bi bi-check-circle mr-2"></i>
                    Payment received on {{ $order->paid_at->format('F d, Y h:i A') }}
                </p>
            </div>
            @endif
        </div>
        
        <!-- Items Table -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Items</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-4">
                                <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                @if($item->product_sku)
                                <p class="text-sm text-gray-500">SKU: {{ $item->product_sku }}</p>
                                @endif
                                @if($item->attributes_text)
                                <p class="text-xs text-gray-500">{{ $item->attributes_text }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-gray-900">{{ $item->formatted_unit_price }}</td>
                            <td class="px-4 py-4 text-gray-900">{{ $item->quantity }}</td>
                            <td class="px-4 py-4 font-semibold text-gray-900">{{ $item->formatted_subtotal }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Totals -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="col-span-2"></div>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-medium">{{ $order->formatted_subtotal }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Shipping:</span>
                    <span class="font-medium">{{ $order->formatted_shipping }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tax:</span>
                    <span class="font-medium">{{ $order->formatted_tax }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Discount:</span>
                    <span class="font-medium text-red-500">-{{ $order->formatted_discount }}</span>
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-lg font-semibold text-gray-800">Total:</span>
                        <span class="text-lg font-bold text-gray-800">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Payment Terms</h4>
                    <p class="text-sm text-gray-600">Payment due upon receipt</p>
                    <p class="text-sm text-gray-600">Please make payment to ACE ORBIS</p>
                </div>
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Notes</h4>
                    @if($order->notes)
                    <p class="text-sm text-gray-600">{{ $order->notes }}</p>
                    @else
                    <p class="text-sm text-gray-600">No additional notes</p>
                    @endif
                </div>
                <div class="text-center">
                    <div class="inline-block p-4 border-2 border-dashed border-gray-300 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">Authorized Signature</h4>
                        <div class="h-16"></div>
                    </div>
                </div>
            </div>
            
            <!-- Thank You Message -->
            <div class="mt-8 p-4 bg-gray-50 rounded-lg text-center">
                <p class="text-gray-600">
                    <i class="bi bi-heart-fill" style="color: var(--primary-pink); margin-right: 0.5rem;"></i>
                    Thank you for your business! We appreciate your trust in ACE ORBIS.
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    For any questions about this invoice, please contact support@aceorbis.com
                </p>
            </div>
        </div>
        
        <!-- Invoice Footer -->
        <div class="mt-8 pt-4 border-t border-gray-200 text-center text-gray-500 text-sm">
            <p>ACE ORBIS - Stylish International E-commerce</p>
            <p>www.aceorbis.com | support@aceorbis.com</p>
            <p class="mt-2">Invoice generated on {{ now()->format('F d, Y h:i A') }}</p>
        </div>
    </div>
    
    <script>
    function downloadPDF() {
        // This would typically use a library like jsPDF or html2pdf
        // For now, we'll just print
        window.print();
    }
    
    // Auto-print if requested
    @if(request()->has('autoprint'))
    window.onload = function() {
        window.print();
    }
    @endif
    </script>
</body>
</html>