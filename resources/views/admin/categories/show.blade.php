@extends('layouts.admin.app')

@section('title', $category->name)

@section('breadcrumb')
<li class="inline-flex items-center">
    <a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:text-primary-pink">Categories</a>
    <i class="bi bi-chevron-right mx-2 text-gray-400"></i>
    <span class="text-gray-600">{{ $category->name }}</span>
</li>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-in">
    <!-- Category Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Category Details</h3>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200 flex items-center">
                        <i class="bi bi-pencil mr-2"></i> Edit
                    </a>
                </div>
            </div>
            
            <div class="p-6">
                <div class="flex items-start space-x-6">
                    @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" 
                             alt="{{ $category->name }}" 
                             class="w-32 h-32 object-cover rounded-lg">
                    @else
                        <div class="w-32 h-32 bg-gray-100 rounded-lg flex items-center justify-center">
                            <i class="bi bi-folder text-4xl text-gray-300"></i>
                        </div>
                    @endif
                    
                    <div class="flex-1">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h2>
                        <div class="mt-2 flex items-center space-x-4">
                            <span class="px-3 py-1 rounded-full text-sm font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <span class="text-gray-600">
                                <i class="bi bi-box mr-1"></i>
                                {{ $category->products_count ?? $category->products->count() }} Products
                            </span>
                            <span class="text-gray-600">
                                <i class="bi bi-sort-numeric-down mr-1"></i>
                                Order: {{ $category->order }}
                            </span>
                        </div>
                        
                        @if($category->description)
                            <div class="mt-4">
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                                <p class="text-gray-600">{{ $category->description }}</p>
                            </div>
                        @endif
                        
                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Slug</h4>
                                <p class="text-gray-600 font-mono">{{ $category->slug }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Parent Category</h4>
                                <p class="text-gray-600">
                                    @if($category->parent)
                                        <a href="{{ route('admin.categories.show', $category->parent) }}" 
                                           class="text-primary-pink hover:underline">
                                            {{ $category->parent->name }}
                                        </a>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Created</h4>
                                <p class="text-gray-600">{{ $category->created_at->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-1">Updated</h4>
                                <p class="text-gray-600">{{ $category->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Child Categories -->
        @if($category->children->count() > 0)
            <div class="mt-6 bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Child Categories</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($category->children as $child)
                            <a href="{{ route('admin.categories.show', $child) }}" 
                               class="p-4 border border-gray-200 rounded-lg hover:border-primary-pink hover:shadow-md transition duration-200">
                                <div class="flex items-center">
                                    @if($child->image)
                                        <img src="{{ Storage::url($child->image) }}" 
                                             alt="{{ $child->name }}" 
                                             class="w-10 h-10 rounded-lg object-cover mr-3">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center mr-3">
                                            <i class="bi bi-folder text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $child->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $child->products_count ?? $child->products->count() }} products</div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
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
                        {{ $category->products_count ?? $category->products->count() }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-600">Child Categories</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                        {{ $category->children->count() }}
                    </span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <span class="text-gray-600">Display Order</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                        {{ $category->order }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Actions</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.categories.edit', $category) }}" 
                   class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="bi bi-pencil mr-2"></i> Edit Category
                </a>
                <button onclick="return confirmDelete(event, 'Are you sure you want to delete this category?')"
                        class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-200">
                    <i class="bi bi-trash mr-2"></i> Delete Category
                </button>
                <form id="delete-form" 
                      action="{{ route('admin.categories.destroy', $category) }}" 
                      method="POST" 
                      class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                <a href="{{ route('admin.categories.create') }}?parent={{ $category->id }}" 
                   class="w-full flex items-center justify-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    <i class="bi bi-plus-lg mr-2"></i> Add Child Category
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