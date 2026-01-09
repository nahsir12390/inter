@extends('layouts.admin.app')

@section('title', 'Categories')

@section('header-actions')
<a href="{{ route('admin.categories.create') }}" 
   class="px-4 py-2 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition duration-200 flex items-center">
    <i class="bi bi-plus-lg mr-2"></i> Add Category
</a>
@endsection

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="text-gray-600">Categories</span>
</li>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">All Categories</h3>
        <div class="relative">
            <input type="text" 
                   placeholder="Search categories..." 
                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent w-64">
            <i class="bi bi-search absolute left-3 top-3 text-gray-400"></i>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parent</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($categories as $category)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($category->image)
                                    <img src="{{ Storage::url($category->image) }}" 
                                         alt="{{ $category->name }}" 
                                         class="w-10 h-10 rounded-lg object-cover mr-3">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="bi bi-folder text-gray-400"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $category->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $category->parent ? $category->parent->name : '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $category->products_count ?? $category->products->count() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $category->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" 
                                   onclick="return confirmDelete(event, 'Are you sure you want to delete this category?')"
                                   class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                            <form id="delete-form-{{ $category->id }}" 
                                  action="{{ route('admin.categories.destroy', $category) }}" 
                                  method="POST" 
                                  class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if($categories->isEmpty())
        <div class="text-center py-12">
            <i class="bi bi-folder-x text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">No categories found</p>
            <a href="{{ route('admin.categories.create') }}" 
               class="inline-flex items-center mt-4 text-primary-pink hover:underline">
                <i class="bi bi-plus-lg mr-2"></i> Create your first category
            </a>
        </div>
    @endif
    
    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(event, message) {
        if (!confirm(message)) {
            event.preventDefault();
            return false;
        }
        return true;
    }
</script>
@endsection