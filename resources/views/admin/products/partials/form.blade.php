<!-- Tabs Navigation -->
<div class="mb-6">
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <button type="button" data-tab="basic" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ !request()->has('tab') || request('tab') == 'basic' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Basic Information
            </button>
            <button type="button" data-tab="inventory" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'inventory' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Inventory & Pricing
            </button>
            <button type="button" data-tab="shipping" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'shipping' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Shipping
            </button>
            <button type="button" data-tab="media" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'media' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Media
            </button>
            <button type="button" data-tab="attributes" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'attributes' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Attributes & Variants
            </button>
            <button type="button" data-tab="seo" class="tab-button py-2 px-1 border-b-2 font-medium text-sm {{ request('tab') == 'seo' ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                SEO
            </button>
        </nav>
    </div>
</div>

<!-- Tabs Content -->
<div class="tab-content">
    <!-- Basic Information Tab -->
    <div id="basic-tab" class="tab-pane {{ !request()->has('tab') || request('tab') == 'basic' ? 'block' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Product Name
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                </div>
                
                <!-- Slug -->
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                        Slug
                    </label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    <p class="mt-1 text-xs text-gray-500">URL-friendly version of the name (auto-generated if empty)</p>
                </div>
                
                <!-- SKU & Barcode -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="sku" class="block text-sm font-medium text-gray-700">
                                SKU
                            </label>
                            <button type="button" id="generateSku" class="text-xs text-primary-pink hover:underline">
                                Generate SKU
                            </button>
                        </div>
                        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku ?? '') }}" 
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                    
                    <div>
                        <label for="barcode" class="block text-sm font-medium text-gray-700 mb-1">
                            Barcode
                        </label>
                        <input type="text" id="barcode" name="barcode" value="{{ old('barcode', $product->barcode ?? '') }}" 
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                </div>
                
                <!-- Category & Brand -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1 required">
                            Category
                        </label>
                        <select id="category_id" name="category_id" 
                                class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label for="brand_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Brand
                        </label>
                        <select id="brand_id" name="brand_id" 
                                class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" 
                                        {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Short Description -->
                <div>
                    <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">
                        Short Description
                    </label>
                    <textarea id="short_description" name="short_description" rows="3"
                              class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="space-y-6">
                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Description
                    </label>
                    <textarea id="description" name="description" rows="8"
                              class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                
                <!-- Tags -->
                <div>
                    <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">
                        Tags
                    </label>
                    <input type="text" id="tags" name="tags" value="{{ old('tags', $product->tags ?? '') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    <p class="mt-1 text-xs text-gray-500">Separate tags with commas</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pricing & Inventory Tab -->
    <div id="inventory-tab" class="tab-pane {{ request('tab') == 'inventory' ? 'block' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column: Pricing -->
            <div class="space-y-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Pricing</h4>
                
                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Price
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                        </div>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                               value="{{ old('price', $product->price ?? '0') }}" 
                               class="form-input pl-8 w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                    </div>
                </div>
                
                <!-- Compare Price -->
                <div>
                    <label for="compare_price" class="block text-sm font-medium text-gray-700 mb-1">
                        Compare Price
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                        </div>
                        <input type="number" id="compare_price" name="compare_price" step="0.01" min="0"
                               value="{{ old('compare_price', $product->compare_price ?? '') }}" 
                               class="form-input pl-8 w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Original price to show discount</p>
                </div>
                
                <!-- Cost -->
                <div>
                    <label for="cost" class="block text-sm font-medium text-gray-700 mb-1">
                        Cost Price
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500">{{ config('app.currency_symbol', '$') }}</span>
                        </div>
                        <input type="number" id="cost" name="cost" step="0.01" min="0"
                               value="{{ old('cost', $product->cost ?? '') }}" 
                               class="form-input pl-8 w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">The amount you paid for this product</p>
                </div>
                
                <!-- Currency -->
                <div>
                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-1">
                        Currency
                    </label>
                    <input type="text" id="currency" name="currency" value="{{ old('currency', $product->currency ?? 'USD') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" maxlength="3">
                </div>
            </div>
            
            <!-- Right Column: Inventory -->
            <div class="space-y-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Inventory</h4>
                
                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">
                        Quantity
                    </label>
                    <input type="number" id="quantity" name="quantity" min="0"
                           value="{{ old('quantity', $product->quantity ?? 0) }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                </div>
                
                <!-- Low Stock Threshold -->
                <div>
                    <label for="low_stock_threshold" class="block text-sm font-medium text-gray-700 mb-1">
                        Low Stock Threshold
                    </label>
                    <input type="number" id="low_stock_threshold" name="low_stock_threshold" min="0"
                           value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    <p class="mt-1 text-xs text-gray-500">Get notified when stock reaches this level</p>
                </div>
                
                <!-- Track Quantity -->
                <div class="flex items-center">
                    <input type="checkbox" id="track_quantity" name="track_quantity" value="1"
                           {{ old('track_quantity', $product->track_quantity ?? true) ? 'checked' : '' }}
                           class="h-4 w-4 text-primary-pink focus:ring-primary-pink border-gray-300 rounded">
                    <label for="track_quantity" class="ml-2 block text-sm text-gray-700">
                        Track quantity
                    </label>
                </div>
                
                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1 required">
                        Status
                    </label>
                    <select id="status" name="status" 
                            class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                        <option value="active" {{ old('status', $product->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ old('status', $product->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="inactive" {{ old('status', $product->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                
                <!-- Visibility & Flags -->
                <div class="space-y-3">
                    <div class="flex items-center">
                        <input type="checkbox" id="is_visible" name="is_visible" value="1"
                               {{ old('is_visible', $product->is_visible ?? true) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-pink focus:ring-primary-pink border-gray-300 rounded">
                        <label for="is_visible" class="ml-2 block text-sm text-gray-700">
                            Visible on storefront
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1"
                               {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-pink focus:ring-primary-pink border-gray-300 rounded">
                        <label for="is_featured" class="ml-2 block text-sm text-gray-700">
                            Featured product
                        </label>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="is_trending" name="is_trending" value="1"
                               {{ old('is_trending', $product->is_trending ?? false) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-pink focus:ring-primary-pink border-gray-300 rounded">
                        <label for="is_trending" class="ml-2 block text-sm text-gray-700">
                            Trending product
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Shipping Tab -->
    <div id="shipping-tab" class="tab-pane {{ request('tab') == 'shipping' ? 'block' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Weight & Dimensions -->
            <div class="space-y-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Weight & Dimensions</h4>
                
                <!-- Weight -->
                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">
                        Weight (kg)
                    </label>
                    <input type="number" id="weight" name="weight" step="0.01" min="0"
                           value="{{ old('weight', $product->weight ?? '') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                </div>
                
                <!-- Dimensions -->
                <div>
                    <label for="dimensions" class="block text-sm font-medium text-gray-700 mb-1">
                        Dimensions (L × W × H)
                    </label>
                    <input type="text" id="dimensions" name="dimensions"
                           value="{{ old('dimensions', $product->dimensions ?? '') }}" 
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" 
                           placeholder="e.g., 10 × 5 × 2">
                </div>
                
                <!-- Individual Dimensions -->
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="length" class="block text-sm font-medium text-gray-700 mb-1">
                            Length
                        </label>
                        <input type="number" id="length" name="length" step="0.01" min="0"
                               value="{{ old('length', $product->length ?? '') }}" 
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                    <div>
                        <label for="width" class="block text-sm font-medium text-gray-700 mb-1">
                            Width
                        </label>
                        <input type="number" id="width" name="width" step="0.01" min="0"
                               value="{{ old('width', $product->width ?? '') }}" 
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 mb-1">
                            Height
                        </label>
                        <input type="number" id="height" name="height" step="0.01" min="0"
                               value="{{ old('height', $product->height ?? '') }}" 
                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Media Tab -->
    <div id="media-tab" class="tab-pane {{ request('tab') == 'media' ? 'block' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Main Image -->
            <div class="space-y-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Main Image</h4>
                
                <div>
                    <label for="main_image" class="block text-sm font-medium text-gray-700 mb-1">
                        Main Product Image
                    </label>
                    <input type="file" id="main_image" name="main_image" accept="image/*"
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    
                    <!-- Preview -->
                    <div id="mainImagePreview" class="mt-4 border border-gray-300 rounded-lg p-4">
                        @if(isset($product) && $product->main_image_url)
                            <img src="{{ $product->main_image_url }}" class="w-full h-48 object-cover rounded-lg">
                        @else
                            <div class="flex flex-col items-center justify-center h-48 text-gray-400">
                                <i class="bi bi-image text-3xl mb-2"></i>
                                <p>No image selected</p>
                            </div>
                        @endif
                    </div>
                    
                    @if(isset($product) && $product->main_image)
                        <p class="mt-2 text-sm text-gray-500">Current image will be replaced</p>
                    @endif
                </div>
            </div>
            
            <!-- Gallery Images -->
            <div class="space-y-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Gallery Images</h4>
                
                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-1">
                        Additional Images
                    </label>
                    <input type="file" id="images" name="images[]" multiple accept="image/*"
                           class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                    
                    <!-- Preview -->
                    <div id="additionalImagesPreview" class="mt-4">
                        @if(isset($product) && $product->images->count() > 0)
                            <div class="grid grid-cols-4 gap-2">
                                @foreach($product->images as $image)
                                    <div class="relative">
                                        <img src="{{ Storage::url($image->image_path) }}" 
                                             class="w-full h-24 object-cover rounded-lg border border-gray-300">
                                        <input type="checkbox" name="delete_images[]" value="{{ $image->id }}" 
                                               class="absolute top-1 left-1">
                                        <label class="absolute top-1 left-1 bg-white p-1 rounded shadow text-xs">
                                            Delete
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    
                    @if(isset($product) && $product->images->count() > 0)
                        <p class="mt-2 text-sm text-gray-500">Check images you want to delete</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attributes & Variants Tab -->
    <div id="attributes-tab" class="tab-pane {{ request('tab') == 'attributes' ? 'block' : 'hidden' }}">
        <div class="space-y-8">
            <!-- Product Attributes -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-800">Product Attributes</h4>
                    <button type="button" id="addAttribute" class="px-4 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                        <i class="bi bi-plus mr-2"></i>Add Attribute
                    </button>
                </div>
                
                <div id="attributesContainer">
                    @php
                        $attributeIndex = 0;
                    @endphp
                    
                    @if(old('attributes'))
                        @foreach(old('attributes') as $index => $attribute)
                            <div class="attribute-item border border-gray-300 rounded-lg p-4 mb-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium text-gray-700">Attribute {{ $index + 1 }}</h4>
                                    <button type="button" class="remove-attribute text-red-500 hover:text-red-700">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Key *</label>
                                        <input type="text" name="attributes[{{ $index }}][key]" 
                                               value="{{ $attribute['key'] ?? '' }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Value *</label>
                                        <input type="text" name="attributes[{{ $index }}][value]" 
                                               value="{{ $attribute['value'] ?? '' }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                </div>
                            </div>
                            @php $attributeIndex = $index + 1; @endphp
                        @endforeach
                    @elseif(isset($product) && $product->attributes->count() > 0)
                        @foreach($product->attributes as $index => $attribute)
                            <div class="attribute-item border border-gray-300 rounded-lg p-4 mb-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium text-gray-700">Attribute {{ $index + 1 }}</h4>
                                    <button type="button" class="remove-attribute text-red-500 hover:text-red-700">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Key *</label>
                                        <input type="text" name="attributes[{{ $index }}][key]" 
                                               value="{{ $attribute->key }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Value *</label>
                                        <input type="text" name="attributes[{{ $index }}][value]" 
                                               value="{{ $attribute->value }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                </div>
                            </div>
                            @php $attributeIndex = $index + 1; @endphp
                        @endforeach
                    @endif
                </div>
                
                <!-- Hidden input to track attribute count -->
                <input type="hidden" id="attributeCount" value="{{ $attributeIndex }}">
            </div>
            
            <!-- Product Variants -->
            <div>
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-semibold text-gray-800">Product Variants</h4>
                    <button type="button" id="addVariant" class="px-4 py-2 bg-primary-pink text-white rounded-lg hover:opacity-90 transition">
                        <i class="bi bi-plus mr-2"></i>Add Variant
                    </button>
                </div>
                
                <div id="variantsContainer">
                    @php
                        $variantIndex = 0;
                    @endphp
                    
                    @if(old('variants'))
                        @foreach(old('variants') as $index => $variant)
                            <div class="variant-item border border-gray-300 rounded-lg p-4 mb-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium text-gray-700">Variant {{ $index + 1 }}</h4>
                                    <button type="button" class="remove-variant text-red-500 hover:text-red-700">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                                        <input type="text" name="variants[{{ $index }}][name]" 
                                               value="{{ $variant['name'] ?? '' }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                                        <input type="text" name="variants[{{ $index }}][sku]" 
                                               value="{{ $variant['sku'] ?? '' }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                                        <input type="number" name="variants[{{ $index }}][price]" step="0.01"
                                               value="{{ $variant['price'] ?? '' }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                        <input type="number" name="variants[{{ $index }}][quantity]" 
                                               value="{{ $variant['quantity'] ?? 0 }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div class="md:col-span-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                                        <input type="file" name="variants[{{ $index }}][image]" 
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                        @if(isset($variant['old_image']) && $variant['old_image'])
                                            <p class="mt-1 text-sm text-gray-500">Current image: {{ basename($variant['old_image']) }}</p>
                                            <input type="hidden" name="variants[{{ $index }}][old_image]" value="{{ $variant['old_image'] }}">
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @php $variantIndex = $index + 1; @endphp
                        @endforeach
                    @elseif(isset($product) && $product->variants->count() > 0)
                        @foreach($product->variants as $index => $variant)
                            <div class="variant-item border border-gray-300 rounded-lg p-4 mb-4">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="font-medium text-gray-700">Variant {{ $index + 1 }}</h4>
                                    <button type="button" class="remove-variant text-red-500 hover:text-red-700">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                                        <input type="text" name="variants[{{ $index }}][name]" 
                                               value="{{ $variant->name }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                                        <input type="text" name="variants[{{ $index }}][sku]" 
                                               value="{{ $variant->sku }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                                        <input type="number" name="variants[{{ $index }}][price]" step="0.01"
                                               value="{{ $variant->price }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                        <input type="number" name="variants[{{ $index }}][quantity]" 
                                               value="{{ $variant->quantity }}"
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                    </div>
                                    <div class="md:col-span-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                                        <input type="file" name="variants[{{ $index }}][image]" 
                                               class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                                        @if($variant->image)
                                            <p class="mt-1 text-sm text-gray-500">Current image: {{ basename($variant->image) }}</p>
                                            <input type="hidden" name="variants[{{ $index }}][old_image]" value="{{ $variant->image }}">
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @php $variantIndex = $index + 1; @endphp
                        @endforeach
                    @endif
                </div>
                
                <!-- Hidden input to track variant count -->
                <input type="hidden" id="variantCount" value="{{ $variantIndex }}">
            </div>
        </div>
    </div>
    
    <!-- SEO Tab -->
    <div id="seo-tab" class="tab-pane {{ request('tab') == 'seo' ? 'block' : 'hidden' }}">
        <div class="space-y-6">
            <!-- Meta Title -->
            <div>
                <label for="meta_title" class="block text-sm font-medium text-gray-700 mb-1">
                    Meta Title
                </label>
                    <input type="text" id="meta_title" name="meta_title" 
                       value="{{ old('meta_title', $product->meta_title ?? '') }}" 
                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                <p class="mt-1 text-xs text-gray-500">Recommended: 50-60 characters</p>
            </div>
            
            <!-- Meta Description -->
            <div>
                <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-1">
                    Meta Description
                </label>
                <textarea id="meta_description" name="meta_description" rows="3"
                          class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Recommended: 150-160 characters</p>
            </div>
            
            <!-- Meta Keywords -->
            <div>
                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 mb-1">
                    Meta Keywords
                </label>
                <input type="text" id="meta_keywords" name="meta_keywords" 
                       value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}" 
                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                <p class="mt-1 text-xs text-gray-500">Separate keywords with commas</p>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for dynamic attribute/variant management -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tab Switching
    document.querySelectorAll('.tab-button').forEach(button => {
        button.addEventListener('click', function() {
            const tabId = this.getAttribute('data-tab');
            
            // Update URL without reloading
            const url = new URL(window.location);
            url.searchParams.set('tab', tabId);
            window.history.pushState({}, '', url);
            
            // Hide all tabs
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.add('hidden');
            });
            
            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('border-primary-pink', 'text-primary-pink');
                btn.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected tab
            document.getElementById(tabId + '-tab').classList.remove('hidden');
            
            // Add active class to clicked button
            this.classList.remove('border-transparent', 'text-gray-500');
            this.classList.add('border-primary-pink', 'text-primary-pink');
        });
    });
    
    // Remove attribute/variant buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-attribute')) {
            if (confirm('Are you sure you want to remove this attribute?')) {
                e.target.closest('.attribute-item').remove();
                updateAttributeIndices();
            }
        }
        
        if (e.target.closest('.remove-variant')) {
            if (confirm('Are you sure you want to remove this variant?')) {
                e.target.closest('.variant-item').remove();
                updateVariantIndices();
            }
        }
    });
    
    // Attribute Management
    const addAttributeBtn = document.getElementById('addAttribute');
    const attributesContainer = document.getElementById('attributesContainer');
    let attributeCount = parseInt(document.getElementById('attributeCount').value) || 0;
    
    if (addAttributeBtn) {
        addAttributeBtn.addEventListener('click', function() {
            const template = `
                <div class="attribute-item border border-gray-300 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-medium text-gray-700">New Attribute</h4>
                        <button type="button" class="remove-attribute text-red-500 hover:text-red-700">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Key *</label>
                            <input type="text" name="attributes[${attributeCount}][key]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Value *</label>
                            <input type="text" name="attributes[${attributeCount}][value]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                        </div>
                    </div>
                </div>
            `;
            
            attributesContainer.insertAdjacentHTML('beforeend', template);
            attributeCount++;
            document.getElementById('attributeCount').value = attributeCount;
        });
    }
    
    // Variant Management
    const addVariantBtn = document.getElementById('addVariant');
    const variantsContainer = document.getElementById('variantsContainer');
    let variantCount = parseInt(document.getElementById('variantCount').value) || 0;
    
    if (addVariantBtn) {
        addVariantBtn.addEventListener('click', function() {
            const template = `
                <div class="variant-item border border-gray-300 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-medium text-gray-700">New Variant</h4>
                        <button type="button" class="remove-variant text-red-500 hover:text-red-700">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                            <input type="text" name="variants[${variantCount}][name]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" name="variants[${variantCount}][sku]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                            <input type="number" name="variants[${variantCount}][price]" step="0.01"
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" name="variants[${variantCount}][quantity]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                            <input type="file" name="variants[${variantCount}][image]" 
                                   class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-primary-pink focus:ring-2 focus:ring-primary-pink focus:ring-opacity-50">
                        </div>
                    </div>
                </div>
            `;
            
            variantsContainer.insertAdjacentHTML('beforeend', template);
            variantCount++;
            document.getElementById('variantCount').value = variantCount;
        });
    }
    
    // Update attribute indices after deletion
    function updateAttributeIndices() {
        const attributeItems = attributesContainer.querySelectorAll('.attribute-item');
        attributeCount = 0;
        
        attributeItems.forEach((item, index) => {
            // Update title
            const title = item.querySelector('h4');
            title.textContent = `Attribute ${index + 1}`;
            
            // Update input names
            const keyInput = item.querySelector('input[name$="[key]"]');
            const valueInput = item.querySelector('input[name$="[value]"]');
            
            keyInput.name = `attributes[${index}][key]`;
            valueInput.name = `attributes[${index}][value]`;
            
            attributeCount = index + 1;
        });
        
        document.getElementById('attributeCount').value = attributeCount;
    }
    
    // Update variant indices after deletion
    function updateVariantIndices() {
        const variantItems = variantsContainer.querySelectorAll('.variant-item');
        variantCount = 0;
        
        variantItems.forEach((item, index) => {
            // Update title
            const title = item.querySelector('h4');
            title.textContent = `Variant ${index + 1}`;
            
            // Update input names
            const nameInput = item.querySelector('input[name$="[name]"]');
            const skuInput = item.querySelector('input[name$="[sku]"]');
            const priceInput = item.querySelector('input[name$="[price]"]');
            const quantityInput = item.querySelector('input[name$="[quantity]"]');
            const imageInput = item.querySelector('input[type="file"][name$="[image]"]');
            const oldImageInput = item.querySelector('input[type="hidden"][name$="[old_image]"]');
            
            if (nameInput) nameInput.name = `variants[${index}][name]`;
            if (skuInput) skuInput.name = `variants[${index}][sku]`;
            if (priceInput) priceInput.name = `variants[${index}][price]`;
            if (quantityInput) quantityInput.name = `variants[${index}][quantity]`;
            if (imageInput) imageInput.name = `variants[${index}][image]`;
            if (oldImageInput) oldImageInput.name = `variants[${index}][old_image]`;
            
            variantCount = index + 1;
        });
        
        document.getElementById('variantCount').value = variantCount;
    }
    
    // Check for tab in URL on page load
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    if (tab) {
        const tabButton = document.querySelector(`[data-tab="${tab}"]`);
        if (tabButton) {
            tabButton.click();
        }
    }
    
    // Image preview for main image
    const mainImageInput = document.getElementById('main_image');
    const mainImagePreview = document.getElementById('mainImagePreview');
    
    if (mainImageInput && mainImagePreview) {
        mainImageInput.addEventListener('change', function(e) {
            if (e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    mainImagePreview.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-48 object-cover rounded-lg">
                    `;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    }
    
    // Additional images preview
    const additionalImagesInput = document.getElementById('images');
    const additionalImagesPreview = document.getElementById('additionalImagesPreview');
    
    if (additionalImagesInput && additionalImagesPreview) {
        additionalImagesInput.addEventListener('change', function(e) {
            if (e.target.files) {
                // Clear existing preview (except current images in edit mode)
                const currentImages = additionalImagesPreview.querySelectorAll('img[src*="storage"]');
                if (currentImages.length === 0) {
                    additionalImagesPreview.innerHTML = '';
                }
                
                Array.from(e.target.files).forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'inline-block mr-2 mb-2';
                        div.innerHTML = `
                            <img src="${e.target.result}" class="w-24 h-24 object-cover rounded-lg border border-gray-300">
                        `;
                        additionalImagesPreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            }
        });
    }
});
</script>