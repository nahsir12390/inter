@extends('layouts.admin.app')

@section('title', 'Edit Product: ' . $product->name)

@section('breadcrumb')
    <li class="inline-flex items-center">
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-primary-pink">Products</a>
    </li>
    <li class="inline-flex items-center">
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-500">{{ $product->name }}</span>
    </li>
@endsection

@section('header-actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.products.show', $product) }}" 
           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="bi bi-eye mr-2"></i> View Product
        </a>
    </div>
@endsection

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Basic Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('sku')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="6" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                        <textarea name="short_description" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Images Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>
                
                <!-- Current Main Image -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Main Image</label>
                    @php
                        $mainImage = $product->images()->where('is_default', true)->first();
                    @endphp
                    
                    @if($mainImage)
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <img src="{{ asset('storage/' . $mainImage->image_path) }}" 
                                     alt="{{ $product->name }}"
                                     class="w-24 h-24 object-cover rounded-lg">
                                <div class="absolute top-1 right-1 bg-primary-pink text-white text-xs px-2 py-1 rounded-full">
                                    Main
                                </div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Upload new image to replace</p>
                                <input type="file" name="main_image" accept="image/*"
                                       class="mt-2 text-sm text-gray-500">
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 mb-2">No main image set</p>
                        <input type="file" name="main_image" accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    @endif
                </div>
                
                <!-- Additional Images -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Images</label>
                    
                    @if($product->images()->where('is_default', false)->count() > 0)
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            @foreach($product->images()->where('is_default', false)->get() as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" 
                                         alt="{{ $image->alt_text }}"
                                         class="w-full h-32 object-cover rounded-lg">
                                    <div class="absolute top-1 left-1">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" 
                                               id="delete_image_{{ $image->id }}"
                                               class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        <label for="delete_image_{{ $image->id }}" class="text-xs text-white bg-red-500 px-1 py-0.5 rounded">
                                            Delete
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    
                    <input type="file" name="images[]" multiple accept="image/*"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <p class="mt-1 text-sm text-gray-500">Upload additional images for product gallery</p>
                </div>
            </div>
            
            <!-- Dimensions Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Dimensions & Weight (for shipping)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" name="weight" step="0.01" min="0" value="{{ old('weight', $product->weight) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Length (cm)</label>
                        <input type="number" name="length" step="0.01" min="0" value="{{ old('length', $product->length) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Width (cm)</label>
                        <input type="number" name="width" step="0.01" min="0" value="{{ old('width', $product->width) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" step="0.01" min="0" value="{{ old('height', $product->height) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                </div>
            </div>
            
            <!-- Attributes Card -->
            @if($attributes->count() > 0)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Attributes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($attributes as $attribute)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ $attribute->name }}
                                    @if($attribute->is_required)
                                        <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                
                                @php
                                    $currentValue = $product->attributeValues->where('attribute_id', $attribute->id)->first();
                                @endphp
                                
                                @if($attribute->isSelectType() && $attribute->values->count() > 0)
                                    <select name="attributes[{{ $attribute->id }}]"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent"
                                            {{ $attribute->is_required ? 'required' : '' }}>
                                        <option value="">Select {{ $attribute->name }}</option>
                                        @foreach($attribute->values as $value)
                                            <option value="{{ $value->id }}"
                                                {{ ($currentValue && $currentValue->attribute_value_id == $value->id) || old('attributes.' . $attribute->id) == $value->id ? 'selected' : '' }}>
                                                {{ $value->value }}
                                                @if($attribute->type === 'color' && $value->color_code)
                                                    <span class="inline-block w-4 h-4 rounded-full ml-2" style="background-color: {{ $value->color_code }}"></span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="attributes[{{ $attribute->id }}]"
                                           value="{{ old('attributes.' . $attribute->id, $currentValue ? $currentValue->text_value : '') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent"
                                           {{ $attribute->is_required ? 'required' : '' }}
                                           placeholder="Enter {{ $attribute->name }}">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Right Column: Settings & Pricing -->
        <div class="space-y-6">
            <!-- Status & Visibility Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Status & Visibility</h3>
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" 
                               {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-primary-pink focus:ring-primary-pink">
                        <label for="is_featured" class="text-sm font-medium text-gray-700">Featured Product</label>
                    </div>
                </div>
            </div>

            <!-- Pricing Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pricing ({{ config('app.currency') }})</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                        <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Compare at Price</label>
                        <input type="number" name="compare_price" step="0.01" min="0" value="{{ old('compare_price', $product->compare_price) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cost per Item</label>
                        <input type="number" name="cost" step="0.01" min="0" value="{{ old('cost', $product->cost) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                </div>
            </div>

            <!-- Inventory Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Inventory</h3>
                <div class="space-y-4">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="track_quantity" id="track_quantity" value="1" 
                               {{ old('track_quantity', $product->track_quantity) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-primary-pink focus:ring-primary-pink">
                        <label for="track_quantity" class="text-sm font-medium text-gray-700">Track Quantity</label>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                        <input type="number" name="quantity" min="0" step="1" value="{{ old('quantity', $product->quantity) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" min="0" step="1" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Get notified when stock reaches this level</p>
                    </div>
                </div>
            </div>

            <!-- Categories & Brands Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Organization</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select name="category_id" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                        <select name="brand_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Actions -->
    <div class="mt-6 flex items-center justify-between">
        <div>
            <a href="{{ route('admin.products.show', $product) }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition mr-3">
                Cancel
            </a>
            <button type="button" onclick="confirmDelete('{{ route('admin.products.destroy', $product) }}')"
                    class="px-6 py-3 border border-red-300 text-red-700 rounded-lg hover:bg-red-50 transition">
                Delete Product
            </button>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.products.create') }}" 
               class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                <i class="bi bi-plus-lg mr-2"></i> Add New
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition">
                <i class="bi bi-check-lg mr-2"></i> Update Product
            </button>
        </div>
    </div>
</form>

<form id="delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    function confirmDelete(url) {
        if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
            document.getElementById('delete-form').action = url;
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endpush