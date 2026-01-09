@extends('layouts.admin.app')

@section('title', 'Add New Product')

@section('breadcrumb')
    <li class="inline-flex items-center">
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-primary-pink">Products</a>
    </li>
    <li class="inline-flex items-center">
        <span class="mx-2 text-gray-400">/</span>
        <span class="text-gray-500">Add New</span>
    </li>
@endsection

@section('header-actions')
    <div class="flex items-center space-x-2">
        <a href="{{ route('admin.products.index') }}" 
           class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition">
            <i class="bi bi-arrow-left mr-2"></i> Back to Products
        </a>
    </div>
@endsection

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Basic Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">SKU *</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('sku')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                        <textarea name="description" rows="6" required
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                        <textarea name="short_description" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old('short_description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Images Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Product Images</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Main Image</label>
                        <input type="file" name="main_image" accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Recommended: 800x800 pixels</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Additional Images</label>
                        <input type="file" name="images[]" multiple accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Upload multiple images for product gallery</p>
                    </div>
                </div>
            </div>
            
            <!-- Dimensions Card -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Dimensions & Weight (for shipping)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Weight (kg)</label>
                        <input type="number" name="weight" step="0.01" min="0" value="{{ old('weight') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Length (cm)</label>
                        <input type="number" name="length" step="0.01" min="0" value="{{ old('length') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Width (cm)</label>
                        <input type="number" name="width" step="0.01" min="0" value="{{ old('width') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Height (cm)</label>
                        <input type="number" name="height" step="0.01" min="0" value="{{ old('height') }}"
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
                                
                                @if($attribute->isSelectType() && $attribute->values->count() > 0)
                                    <select name="attributes[{{ $attribute->id }}]"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent"
                                            {{ $attribute->is_required ? 'required' : '' }}>
                                        <option value="">Select {{ $attribute->name }}</option>
                                        @foreach($attribute->values as $value)
                                            <option value="{{ $value->id }}" {{ old('attributes.' . $attribute->id) == $value->id ? 'selected' : '' }}>
                                                {{ $value->value }}
                                                @if($attribute->type === 'color' && $value->color_code)
                                                    <span class="inline-block w-4 h-4 rounded-full ml-2" style="background-color: {{ $value->color_code }}"></span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="attributes[{{ $attribute->id }}]"
                                           value="{{ old('attributes.' . $attribute->id) }}"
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
                               {{ old('is_featured') ? 'checked' : '' }}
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
                        <input type="number" name="price" step="0.01" min="0" value="{{ old('price') }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Compare at Price</label>
                        <input type="number" name="compare_price" step="0.01" min="0" value="{{ old('compare_price') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        <p class="mt-1 text-sm text-gray-500">Show the original price crossed out</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cost per Item</label>
                        <input type="number" name="cost" step="0.01" min="0" value="{{ old('cost') }}"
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
                               {{ old('track_quantity', true) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-primary-pink focus:ring-primary-pink">
                        <label for="track_quantity" class="text-sm font-medium text-gray-700">Track Quantity</label>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantity *</label>
                        <input type="number" name="quantity" min="0" step="1" value="{{ old('quantity', 0) }}" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" min="0" step="1" value="{{ old('low_stock_threshold', 5) }}"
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
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                        <select name="brand_id"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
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
        <a href="{{ route('admin.products.index') }}" 
           class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
            Cancel
        </a>
        <button type="submit" 
                class="px-6 py-3 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition">
            <i class="bi bi-check-lg mr-2"></i> Create Product
        </button>
    </div>
</form>
@endsection

@push('scripts')
<script>
    // Auto-generate SKU from product name
    document.querySelector('input[name="name"]').addEventListener('input', function(e) {
        const skuField = document.querySelector('input[name="sku"]');
        if (!skuField.value) {
            const sku = e.target.value
                .toUpperCase()
                .replace(/[^A-Z0-9]/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            skuField.value = sku + '-' + Date.now().toString().slice(-4);
        }
    });

    // Handle numeric input for price fields
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value && !isNaN(this.value)) {
                if (this.name === 'price' || this.name === 'compare_price' || this.name === 'cost') {
                    this.value = parseFloat(this.value).toFixed(2);
                }
            }
        });
    });
</script>
@endpush