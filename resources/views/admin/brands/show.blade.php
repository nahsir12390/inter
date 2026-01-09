@extends('layouts.admin.app')

@section('title', $brand->name)

@section('breadcrumb')
<li class="inline-flex items-center">
    <a href="{{ route('admin.brands.index') }}" class="text-gray-600 hover:text-primary-pink">Brands</a>
    <i class="bi bi-chevron-right mx-2 text-gray-400"></i>
    <span class="text-gray-600">{{ $brand->name }}</span>
</li>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in">
    <!-- Brand Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Brand Details</h3>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.brands.edit', $brand) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 flex items-center">
                        <i class="bi bi-pencil mr-2"></i> Edit
                    </a>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex items-start space-x-6">
                    @if($brand->logo)
                        <img src="{{ Storage::url($brand->logo) }}" 
                             alt="{{ $brand->name }}" 
                             class="w-32 h-32 object-contain rounded-lg bg-gray-100 p-4">
                    @else
                        <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-award text-4xl text-gray-300"></i>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $brand->name }}</h2>
                        <div class="mt-2 flex items-center space-x-4">
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $brand->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $brand->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span class="text-gray-600">
                                <i class="bi bi-box mr-1"></i>
                                {{ $brand->products_count ?? $brand->products->count() }} Products
                            </span>
                            <span class="text-gray-600">
                                <i class="bi bi-sort-numeric-down mr-1"></i>
                                Order: {{ $brand->order }}
                            </span>
                        </div>
                        
                        @if($brand->description)
                            <div class="mt-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                                <p class="text-gray-600">{{ $brand->description }}</p>
                            </div>
                        @endif
                        
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Slug</h4>
                                <p class="text-gray-600 font-mono">{{ $brand->slug }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Website</h4>
                                @if($brand->website)
                                    <a href="{{ $brand->website }}" 
                                       target="_blank" 
                                       class="text-primary-pink hover:underline">
                                        {{ $brand->website }}
                                    </a>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Created</h4>
                                <p class="text-gray-600">{{ $brand->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Updated</h4>
                                <p class="text-gray-600">{{ $brand->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Products -->
        <div class="mt-6 bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Products</h3>
            </div>
            <div class="p-6">
                @if($brand->products->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($brand->products->take(5) as $product)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3">
                                            <div class="flex items-center">
                                                @if($product->images->first())
                                                    <img src="{{ Storage::url($product->images->first()->image_path) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="w-10 h-10 rounded-lg object-cover mr-3">
                                                @endif
                                                <div>
                                                    <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">{{ $product->sku ?? 'N/A' }}</td>
                                        <td class="px-4 py-3">${{ number_format($product->price, 2) }}</td>
                                        <td class="px-4 py-3">
                                            <span class="{{ $product->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $product->quantity }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $product->is_visible ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $product->is_visible ? 'Visible' : 'Hidden' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($brand->products->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route('admin.products.index') }}?brand={{ $brand->id }}" 
                               class="text-primary-pink hover:underline">
                                View all {{ $brand->products->count() }} products →
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <i class="bi bi-box-seam text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No products found for this brand</p>
                        <a href="{{ route('admin.products.create') }}?brand={{ $brand->id }}" 
                           class="inline-flex items-center mt-4 text-primary-pink hover:underline">
                            <i class="bi bi-plus-lg mr-2"></i> Add Product
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Stats -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Stats</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-600">Total Products</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $brand->products_count ?? $brand->products->count() }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-600">Active Products</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        {{ $brand->products->where('is_visible', true)->count() }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-600">Display Order</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                        {{ $brand->order }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.brands.edit', $brand) }}" 
                   class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="bi bi-pencil mr-2"></i> Edit Brand
                </a>
                <button onclick="return confirmDelete(event, 'Are you sure you want to delete this brand?')"
                        class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-200">
                    <i class="bi bi-trash mr-2"></i> Delete Brand
                </button>
                <form id="delete-form" 
                      action="{{ route('admin.brands.destroy', $brand) }}" 
                      method="POST" 
                      class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                <a href="{{ route('admin.products.create') }}?brand={{ $brand->id }}" 
                   class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    <i class="bi bi-plus-lg mr-2"></i> Add Product
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(event, message) {
        if (!confirm(message)) {
            event.preventDefault();
            return false;
        }
        document.getElementById('delete-form').submit();
        return true;
    }
</script>
@endsection