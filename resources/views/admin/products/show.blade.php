@extends('layouts.admin.app')

@section('title', 'Product Details')

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-primary-pink">Products</a>
        <i class="bi bi-chevron-right mx-2"></i>
        Product Details
    </span>
</li>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-pencil-square mr-2"></i>
        Edit Product
    </a>
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-left mr-2"></i>
        Back to Products
    </a>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Product Images & Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Product Images -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>
            
            <!-- Main Image -->
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-sm font-medium text-gray-700">Main Image</label>
                </div>
                <div class="relative">
                    <img src="{{ $product->main_image_url }}" alt="{{ $product->name }}" 
                         class="w-full h-64 object-cover rounded-lg">
                </div>
            </div>
            
            <!-- Gallery Images -->
            @if($product->images->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gallery Images</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($product->images as $image)
                            <div class="relative">
                                <img src="{{ Storage::url($image->image_path) }}" 
                                     alt="{{ $image->alt_text }}"
                                     class="w-full h-32 object-cover rounded-lg">
                                @if($image->is_default)
                                    <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">
                                        Default
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        
        <!-- Product Description -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Description</h3>
            <div class="prose max-w-none">
                {!! $product->description !!}
            </div>
            
            @if($product->short_description)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Short Description</h4>
                    <p class="text-gray-600">{{ $product->short_description }}</p>
                </div>
            @endif
        </div>
        
        <!-- Product Attributes -->
        @if($product->attributes->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Specifications</h3>
                <div class="space-y-3">
                    @foreach($product->attributes as $attribute)
                        <div class="flex justify-between py-2 border-b border-gray-100">
                            <span class="font-medium text-gray-700">{{ $attribute->key }}:</span>
                            <span class="text-gray-600">{{ $attribute->value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    
    <!-- Right Column: Product Details -->
    <div class="space-y-6">
        <!-- Product Info Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Product Info</h3>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 text-sm rounded-full {{ $product->status_badge_class }}">
                        {{ $product->status_text }}
                    </span>
                    @if($product->is_featured)
                        <span class="px-3 py-1 text-sm bg-purple-100 text-purple-800 rounded-full">
                            Featured
                        </span>
                    @endif
                    @if($product->is_trending)
                        <span class="px-3 py-1 text-sm bg-orange-100 text-orange-800 rounded-full">
                            Trending
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="space-y-4">
                <!-- Basic Info -->
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">BASIC INFORMATION</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">SKU:</span>
                            <span class="font-medium">{{ $product->sku }}</span>
                        </div>
                        @if($product->barcode)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Barcode:</span>
                            <span>{{ $product->barcode }}</span>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Category:</span>
                            <span>{{ $product->category->name ?? 'No Category' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Brand:</span>
                            <span>{{ $product->brand->name ?? 'No Brand' }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Pricing -->
                <div class="pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">PRICING</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price:</span>
                            <span class="font-bold text-lg text-gray-800">{{ $product->formatted_price }}</span>
                        </div>
                        @if($product->hasDiscount())
                            <div class="flex justify-between">
                                <span class="text-gray-600">Compare Price:</span>
                                <span class="text-gray-500 line-through">{{ $product->formatted_compare_price }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Discount:</span>
                                <span class="text-red-500 font-semibold">{{ $product->discount_percentage }}% OFF</span>
                            </div>
                        @endif
                        @if($product->cost)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Cost Price:</span>
                                <span>{{ config('app.currency_symbol', '$') }}{{ number_format($product->cost, 2) }}</span>
                            </div>
                            @if($product->margin)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Margin:</span>
                                    <span class="text-green-500 font-semibold">{{ $product->margin_percentage }}%</span>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
                
                <!-- Inventory -->
                <div class="pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">INVENTORY</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Stock Status:</span>
                            <span class="px-2 py-1 text-xs rounded-full {{ $product->stock_badge_class }}">
                                {{ $product->stock_level }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Quantity:</span>
                            <span class="font-medium">{{ $product->total_stock }} units</span>
                        </div>
                        @if($product->low_stock_threshold)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Low Stock Threshold:</span>
                                <span>{{ $product->low_stock_threshold }} units</span>
                            </div>
                        @endif
                        <div class="flex justify-between">
                            <span class="text-gray-600">Track Quantity:</span>
                            <span>{{ $product->track_quantity ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Physical Properties -->
                @if($product->weight || $product->dimensions)
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="text-sm font-medium text-gray-500 mb-2">PHYSICAL PROPERTIES</h4>
                        <div class="space-y-2">
                            @if($product->weight)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Weight:</span>
                                    <span>{{ $product->weight }} kg</span>
                                </div>
                            @endif
                            @if($product->dimensions)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Dimensions:</span>
                                    <span>{{ $product->dimensions }}</span>
                                </div>
                            @endif
                            @if($product->length && $product->width && $product->height)
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Dimensions (L×W×H):</span>
                                    <span>{{ $product->length }} × {{ $product->width }} × {{ $product->height }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                
                <!-- Performance -->
                <div class="pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">PERFORMANCE</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Sold:</span>
                            <span>{{ $product->total_sold }} units</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Views:</span>
                            <span>{{ $product->view_count }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Dates -->
                <div class="pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">DATES</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Created:</span>
                            <span>{{ $product->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Updated:</span>
                            <span>{{ $product->updated_at->format('M d, Y H:i') }}</span>
                        </div>
                        @if($product->published_at)
                            <div class="flex justify-between">
                                <span class="text-gray-600">Published:</span>
                                <span>{{ $product->published_at->format('M d, Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Variants -->
        @if($product->has_variants)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Variants ({{ $product->variants->count() }})</h3>
                <div class="space-y-3">
                    @foreach($product->variants as $variant)
                        <div class="border rounded-lg p-3 hover:bg-gray-50">
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-800">{{ $variant->name }}</span>
                                <span class="text-sm font-semibold {{ $variant->is_active ? 'text-green-600' : 'text-gray-500' }}">
                                    {{ $variant->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-2 text-sm">
                                <div>
                                    <span class="text-gray-500">SKU:</span>
                                    <span class="ml-1">{{ $variant->sku ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Price:</span>
                                    <span class="ml-1">{{ $variant->price ? config('app.currency_symbol', '$') . number_format($variant->price, 2) : 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500">Stock:</span>
                                    <span class="ml-1">{{ $variant->quantity }} units</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Meta Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">SEO & Meta Information</h3>
            <div class="space-y-3">
                @if($product->meta_title)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Title</h4>
                        <p class="text-gray-700">{{ $product->meta_title }}</p>
                    </div>
                @endif
                
                @if($product->meta_description)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Description</h4>
                        <p class="text-gray-700">{{ $product->meta_description }}</p>
                    </div>
                @endif
                
                @if($product->meta_keywords)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Keywords</h4>
                        <p class="text-gray-700">{{ $product->meta_keywords }}</p>
                    </div>
                @endif
                
                @if($product->tags)
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 mb-1">Tags</h4>
                        <div class="flex flex-wrap gap-1">
                            @foreach(explode(',', $product->tags) as $tag)
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 text-sm rounded">
                                    {{ trim($tag) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.products.edit', $product) }}" 
                   class="flex items-center justify-center w-full px-4 py-2 bg-blue-500 text-white rounded-lg hover:opacity-90 transition">
                    <i class="bi bi-pencil-square mr-2"></i>
                    Edit Product
                </a>
                
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" 
                      onsubmit="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="flex items-center justify-center w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:opacity-90 transition">
                        <i class="bi bi-trash mr-2"></i>
                        Delete Product
                    </button>
                </form>
                
               @if($product->status == 'active')
<form action="{{ route('admin.products.update-status', $product) }}" method="POST">
    @csrf
    @method('POST')
    <input type="hidden" name="status" value="inactive">
    <button type="submit" class="flex items-center justify-center w-full px-4 py-2 bg-yellow-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-eye-slash mr-2"></i>
        Set as Inactive
    </button>
</form>
@else
<form action="{{ route('admin.products.update-status', $product) }}" method="POST">
    @csrf
    @method('POST')
    <input type="hidden" name="status" value="active">
    <button type="submit" class="flex items-center justify-center w-full px-4 py-2 bg-green-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-eye mr-2"></i>
        Set as Active
    </button>
</form>
@endif
                
            <form action="{{ route('admin.products.update-featured', $product) }}" method="POST">
                    @csrf
                    @method('POST')
                    <button type="submit" class="flex items-center justify-center w-full px-4 py-2 {{ $product->is_featured ? 'bg-gray-500' : 'bg-purple-500' }} text-white rounded-lg hover:opacity-90 transition">
                        <i class="bi bi-star mr-2"></i>
                        {{ $product->is_featured ? 'Remove Featured' : 'Mark as Featured' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection