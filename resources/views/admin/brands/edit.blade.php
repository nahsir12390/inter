@extends('layouts.admin.app')

@section('title', 'Edit Brand')

@section('breadcrumb')
<li class="inline-flex items-center">
    <a href="{{ route('admin.brands.index') }}" class="text-gray-600 hover:text-primary-pink">Brands</a>
    <i class="bi bi-chevron-right mx-2 text-gray-400"></i>
    <span class="text-gray-600">Edit Brand</span>
</li>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800">Edit Brand: {{ $brand->name }}</h3>
    </div>
    
    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column -->
                <div class="lg:col-span-2">
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Brand Name *</label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $brand->name) }}"
                                   required
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea name="description" 
                                      id="description"
                                      rows="4"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old('description', $brand->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <!-- Website -->
                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-700 mb-2">Website URL</label>
                            <input type="url" 
                                   name="website" 
                                   id="website"
                                   value="{{ old('website', $brand->website) }}"
                                   placeholder="https://example.com"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                            @error('website')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Current Logo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Logo</label>
                        @if($brand->logo)
                            <div class="relative">
                                <img src="{{ Storage::url($brand->logo) }}" 
                                     alt="{{ $brand->name }}" 
                                     class="w-full h-48 object-contain rounded-lg bg-gray-100 p-4">
                                <div class="mt-2 text-center">
                                    <span class="text-xs text-gray-500">Current logo</span>
                                </div>
                            </div>
                        @else
                            <div class="h-48 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="bi bi-award text-4xl text-gray-300"></i>
                            </div>
                        @endif
                    </div>
                    
                    <!-- New Logo -->
                    <div>
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Change Logo</label>
                        <input type="file" 
                               name="logo" 
                               id="logo"
                               accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        <p class="mt-1 text-xs text-gray-500">Leave empty to keep current logo</p>
                        @error('logo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Order -->
                    <div>
                        <label for="order" class="block text-sm font-medium text-gray-700 mb-2">Display Order</label>
                        <input type="number" 
                               name="order" 
                               id="order"
                               value="{{ old('order', $brand->order) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                        @error('order')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Status -->
                    <div class="flex items-center">
                        <input type="checkbox" 
                               name="is_active" 
                               id="is_active"
                               value="1"
                               {{ old('is_active', $brand->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-primary-pink bg-gray-100 border-gray-300 rounded focus:ring-primary-pink focus:ring-2">
                        <label for="is_active" class="ml-2 text-sm text-gray-700">Active Brand</label>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end space-x-3">
                <a href="{{ route('admin.brands.index') }}" 
                   class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition duration-200">
                    Update Brand
                </button>
            </div>
        </div>
    </form>
</div>
@endsection