@extends('layouts.admin.app')

@section('title', 'Edit Product')

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-primary-pink">Products</a>
        <i class="bi bi-chevron-right mx-2"></i>
        Edit Product
    </span>
</li>
@endsection

@section('header-actions')
<div class="flex space-x-2">
    <a href="{{ route('admin.products.show', $product) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg hover:opacity-90 transition">
        <i class="bi bi-eye mr-2"></i>
        View Product
    </a>
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
        <i class="bi bi-arrow-left mr-2"></i>
        Back to Products
    </a>
</div>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800">Edit Product: {{ $product->name }}</h2>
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
        
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.products.partials.form', ['product' => $product])
            
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition">
                    Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Variant Management
        let variantCount = {{ $product->variants->count() }};
        
        document.getElementById('addVariant').addEventListener('click', function() {
            variantCount++;
            const variantTemplate = `
                <div class="variant-item border rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-medium text-gray-700">New Variant</h4>
                        <button type="button" class="remove-variant text-red-500 hover:text-red-700">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                            <input type="text" name="variants[${variantCount}][name]" class="w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" name="variants[${variantCount}][sku]" class="w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                            <input type="number" name="variants[${variantCount}][price]" step="0.01" class="w-full rounded-lg border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                            <input type="number" name="variants[${variantCount}][quantity]" value="0" class="w-full rounded-lg border-gray-300">
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                            <input type="file" name="variants[${variantCount}][image]" class="w-full rounded-lg border-gray-300">
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('variantsContainer').insertAdjacentHTML('beforeend', variantTemplate);
            
            const newVariant = document.querySelector('.variant-item:last-child');
            newVariant.querySelector('.remove-variant').addEventListener('click', function() {
                newVariant.remove();
            });
        });
        
        // Attribute Management
        let attributeCount = {{ $product->attributes->count() }};
        
        document.getElementById('addAttribute').addEventListener('click', function() {
            attributeCount++;
            const attributeTemplate = `
                <div class="attribute-item border rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-medium text-gray-700">New Attribute</h4>
                        <button type="button" class="remove-attribute text-red-500 hover:text-red-700">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Key *</label>
                            <input type="text" name="attributes[${attributeCount}][key]" class="w-full rounded-lg border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Value *</label>
                            <input type="text" name="attributes[${attributeCount}][value]" class="w-full rounded-lg border-gray-300" required>
                        </div>
                    </div>
                </div>
            `;
            
            document.getElementById('attributesContainer').insertAdjacentHTML('beforeend', attributeTemplate);
            
            const newAttribute = document.querySelector('.attribute-item:last-child');
            newAttribute.querySelector('.remove-attribute').addEventListener('click', function() {
                newAttribute.remove();
            });
        });
        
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
                            <button type="button" class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600" onclick="document.getElementById('main_image').value = ''; this.parentElement.innerHTML = '<img src=\"{{ $product->main_image_url }}\" class=\"w-full h-48 object-cover rounded-lg\">'">
                                <i class="bi bi-x"></i>
                            </button>
                        `;
                    };
                    reader.readAsDataURL(e.target.files[0]);
                }
            });
        }
        
        // Delete image confirmation
        document.querySelectorAll('.delete-image-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this image?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Auto slug generation - uses model's boot method, but keep for UX
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        
        if (nameInput && slugInput) {
            nameInput.addEventListener('blur', function() {
                const slug = this.value.toLowerCase()
                    .replace(/[^\w\s]/gi, '')
                    .replace(/\s+/g, '-');
                slugInput.value = slug;
            });
        }
        
        // Toggle track quantity functionality
        const trackQuantityCheckbox = document.getElementById('track_quantity');
        const quantityInput = document.getElementById('quantity');
        const lowStockInput = document.getElementById('low_stock_threshold');
        
        function updateQuantityField() {
            if (trackQuantityCheckbox.checked) {
                quantityInput.removeAttribute('disabled');
                lowStockInput.removeAttribute('disabled');
            } else {
                quantityInput.setAttribute('disabled', 'disabled');
                lowStockInput.setAttribute('disabled', 'disabled');
                quantityInput.value = 0;
                lowStockInput.value = 0;
            }
        }
        
        if (trackQuantityCheckbox) {
            trackQuantityCheckbox.addEventListener('change', updateQuantityField);
            updateQuantityField(); // Initial call
        }
    });
</script>
@endpush