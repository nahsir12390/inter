@extends('layouts.admin.app')

@section('title', 'Products')

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        Products
    </span>
</li>
@endsection

@section('header-actions')
<a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition">
    <i class="bi bi-plus-lg mr-2"></i>
    Add New Product
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <!-- Filters -->
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search products..." 
                       class="w-full rounded-lg border-gray-300 focus:border-primary-pink focus:ring-primary-pink">
            </div>
            
            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category" class="w-full rounded-lg border-gray-300 focus:border-primary-pink focus:ring-primary-pink">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Brand -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                <select name="brand" class="w-full rounded-lg border-gray-300 focus:border-primary-pink focus:ring-primary-pink">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-300 focus:border-primary-pink focus:ring-primary-pink">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            
            <!-- Action Buttons -->
            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="px-4 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-funnel mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    <i class="bi bi-arrow-clockwise mr-2"></i>Reset
                </a>
                <a href="{{ route('admin.products.export', request()->all()) }}" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition ml-auto">
                    <i class="bi bi-download mr-2"></i>Export CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Product
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        SKU
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Price
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Stock
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <!-- Product Info -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-12 w-12">
                                <img class="h-12 w-12 rounded-lg object-cover" src="{{ $product->main_image_url }}" alt="{{ $product->name }}">
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $product->name }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ $product->category->name ?? 'No Category' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    
                    <!-- SKU -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $product->sku }}</div>
                    </td>
                    
                    <!-- Price -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $product->formatted_price }}</div>
                        @if($product->hasDiscount())
                            <div class="text-xs text-gray-500 line-through">{{ $product->formatted_compare_price }}</div>
                        @endif
                    </td>
                    
                    <!-- Stock -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->stock_badge_class }}">
                            {{ $product->stock_level }}
                        </span>
                        <div class="text-xs text-gray-500 mt-1">
                            {{ $product->total_stock }} in stock
                        </div>
                    </td>
                    
                    <!-- Status -->
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $product->status_badge_class }}">
                            {{ $product->status_text }}
                        </span>
                        <div class="flex space-x-1 mt-1">
                            @if($product->is_featured)
                                <span class="px-2 py-1 text-xs bg-purple-100 text-purple-800 rounded">Featured</span>
                            @endif
                            @if($product->is_trending)
                                <span class="px-2 py-1 text-xs bg-orange-100 text-orange-800 rounded">Trending</span>
                            @endif
                        </div>
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 hover:text-blue-900">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="{{ route('admin.products.show', $product) }}" class="text-green-600 hover:text-green-900">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this product?')" 
                                        class="text-red-600 hover:text-red-900">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center py-8">
                            <i class="bi bi-box text-4xl text-gray-300 mb-2"></i>
                            <p class="text-gray-500">No products found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Quick status update
    function updateProductStatus(productId, status) {
        fetch(`/admin/products/${productId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
    
    // Quick featured toggle
    function toggleFeatured(productId) {
        fetch(`/admin/products/${productId}/featured`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    }
</script>
@endpush