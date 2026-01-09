@extends('layouts.admin.app')

@section('title', 'Create Product')

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="inline-flex items-center text-sm font-medium text-gray-700">
        <i class="bi bi-chevron-right mx-2"></i>
        <a href="{{ route('admin.products.index') }}" class="text-gray-700 hover:text-primary-pink">Products</a>
        <i class="bi bi-chevron-right mx-2"></i>
        Create Product
    </span>
</li>
@endsection

@section('header-actions')
<a href="{{ route('admin.products.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
    <i class="bi bi-arrow-left mr-2"></i>
    Back to Products
</a>
@endsection

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Add New Product</h2>
        
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @include('admin.products.partials.form', ['product' => null])
            
            <div class="flex justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 btn-primary rounded-lg hover:opacity-90 transition">
                    Create Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // SKU Generation
        const skuInput = document.getElementById('sku');
        const generateSkuBtn = document.getElementById('generateSku');
        
        if (generateSkuBtn) {
            generateSkuBtn.addEventListener('click', function() {
                const randomSku = 'PROD-' + Math.random().toString(36).substr(2, 8).toUpperCase();
                skuInput.value = randomSku;
            });
        }
        
        // Attribute Management
        let attributeCount = 0;
        
        const addAttributeBtn = document.getElementById('addAttribute');
        if (addAttributeBtn) {
            addAttributeBtn.addEventListener('click', function() {
                attributeCount++;
                const attributeTemplate = `
                    <div class="attribute-item border border-gray-300 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-medium text-gray-700">Attribute ${attributeCount}</h4>
                            <button type="button" class="remove-attribute text-red-500 hover:text-red-700">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Key *</label>
                                <input type="text" name="attributes[${attributeCount}][key]" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Value *</label>
                                <input type="text" name="attributes[${attributeCount}][value]" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('attributesContainer').insertAdjacentHTML('beforeend', attributeTemplate);
                
                // Add remove event to new attribute
                const newAttribute = document.querySelector('.attribute-item:last-child');
                newAttribute.querySelector('.remove-attribute').addEventListener('click', function() {
                    if (confirm('Are you sure you want to remove this attribute?')) {
                        newAttribute.remove();
                        attributeCount--;
                    }
                });
            });
        }
        
        // Variant Management
        let variantCount = 0;
        
        const addVariantBtn = document.getElementById('addVariant');
        if (addVariantBtn) {
            addVariantBtn.addEventListener('click', function() {
                variantCount++;
                const variantTemplate = `
                    <div class="variant-item border border-gray-300 rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-medium text-gray-700">Variant ${variantCount}</h4>
                            <button type="button" class="remove-variant text-red-500 hover:text-red-700">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                                <input type="text" name="variants[${variantCount}][name]" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                                <input type="text" name="variants[${variantCount}][sku]" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                                <input type="number" name="variants[${variantCount}][price]" step="0.01" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                                <input type="number" name="variants[${variantCount}][quantity]" value="0" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                                <input type="file" name="variants[${variantCount}][image]" 
                                       class="form-input w-full px-3 py-2 border border-gray-300 rounded-lg">
                            </div>
                        </div>
                    </div>
                `;
                
                document.getElementById('variantsContainer').insertAdjacentHTML('beforeend', variantTemplate);
                
                // Add remove event to new variant
                const newVariant = document.querySelector('.variant-item:last-child');
                newVariant.querySelector('.remove-variant').addEventListener('click', function() {
                    if (confirm('Are you sure you want to remove this variant?')) {
                        newVariant.remove();
                        variantCount--;
                    }
                });
            });
        }
        
        // Image preview
        const mainImageInput = document.getElementById('main_image');
        const mainImagePreview = document.getElementById('mainImagePreview');
        
        if (mainImageInput && mainImagePreview) {
            mainImageInput.addEventListener('change', function(e) {
                if (e.target.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewHTML = `
                            <div class="relative">
                                <img src="${e.target.result}" class="w-full h-48 object-cover rounded-lg">
                                <button type="button" class="remove-main-image absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        `;
                        mainImagePreview.innerHTML = previewHTML;
                        
                        // Add event listener for remove button
                        document.querySelector('.remove-main-image').addEventListener('click', function() {
                            mainImageInput.value = '';
                            mainImagePreview.innerHTML = `
                                <div class="flex flex-col items-center justify-center h-48 text-gray-400">
                                    <i class="bi bi-image text-3xl mb-2"></i>
                                    <p>No image selected</p>
                                </div>
                            `;
                        });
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
                    additionalImagesPreview.innerHTML = '';
                    Array.from(e.target.files).forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const div = document.createElement('div');
                            div.className = 'relative';
                            div.innerHTML = `
                                <img src="${e.target.result}" class="w-32 h-32 object-cover rounded-lg border border-gray-300">
                            `;
                            additionalImagesPreview.appendChild(div);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            });
        }
        
        // Auto slug generation
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');
        
        if (nameInput && slugInput) {
            nameInput.addEventListener('blur', function() {
                if (!slugInput.value) {
                    const slug = this.value.toLowerCase()
                        .replace(/[^\w\s]/gi, '')
                        .replace(/\s+/g, '-');
                    slugInput.value = slug;
                }
            });
        }
        
        // Toggle track quantity functionality
        const trackQuantityCheckbox = document.getElementById('track_quantity');
        const quantityInput = document.getElementById('quantity');
        const lowStockInput = document.getElementById('low_stock_threshold');
        
        function updateQuantityField() {
            if (trackQuantityCheckbox && trackQuantityCheckbox.checked) {
                quantityInput.removeAttribute('disabled');
                lowStockInput.removeAttribute('disabled');
            } else {
                if (quantityInput) quantityInput.setAttribute('disabled', 'disabled');
                if (lowStockInput) lowStockInput.setAttribute('disabled', 'disabled');
            }
        }
        
        if (trackQuantityCheckbox) {
            trackQuantityCheckbox.addEventListener('change', updateQuantityField);
            updateQuantityField(); // Initial call
        }
        
        // Event delegation for remove buttons
        document.addEventListener('click', function(e) {
            // Remove attribute
            if (e.target.closest('.remove-attribute')) {
                const attributeItem = e.target.closest('.attribute-item');
                if (attributeItem && confirm('Are you sure you want to remove this attribute?')) {
                    attributeItem.remove();
                }
            }
            
            // Remove variant
            if (e.target.closest('.remove-variant')) {
                const variantItem = e.target.closest('.variant-item');
                if (variantItem && confirm('Are you sure you want to remove this variant?')) {
                    variantItem.remove();
                }
            }
        });
        
        // Tab functionality
        const tabButtons = document.querySelectorAll('.tab-button');
        if (tabButtons.length > 0) {
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-tab');
                    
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
                    const selectedTab = document.getElementById(tabId + '-tab');
                    if (selectedTab) {
                        selectedTab.classList.remove('hidden');
                    }
                    
                    // Add active class to clicked button
                    this.classList.remove('border-transparent', 'text-gray-500');
                    this.classList.add('border-primary-pink', 'text-primary-pink');
                });
            });
        }
    });
</script>
@endpush