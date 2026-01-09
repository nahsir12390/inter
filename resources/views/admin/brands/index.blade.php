@extends('layouts.admin.app')

@section('title', 'Brands')

@section('header-actions')
<a href="{{ route('admin.brands.create') }}" 
   class="px-4 py-2 bg-gradient-to-r from-primary-pink to-secondary-pink text-white rounded-lg hover:opacity-90 transition duration-200 flex items-center">
    <i class="bi bi-plus-lg mr-2"></i> Add Brand
</a>
@endsection

@section('breadcrumb')
<li class="inline-flex items-center">
    <span class="text-gray-600">Brands</span>
</li>
@endsection

@section('content')
<div class="bg-white rounded-2xl shadow-lg overflow-hidden animate-fade-in">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800">All Brands</h3>
        <div class="relative">
            <input type="text" 
                   placeholder="Search brands..." 
                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent w-64">
            <i class="bi bi-search absolute left-3 top-3 text-gray-400"></i>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Products</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Website</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($brands as $brand)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($brand->logo)
                                    <img src="{{ Storage::url($brand->logo) }}" 
                                         alt="{{ $brand->name }}" 
                                         class="w-10 h-10 rounded-lg object-cover mr-3">
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="bi bi-award text-gray-400"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ $brand->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $brand->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $brand->products_count ?? $brand->products->count() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($brand->website)
                                <a href="{{ $brand->website }}" 
                                   target="_blank" 
                                   class="text-primary-pink hover:underline truncate max-w-xs block">
                                    {{ $brand->website }}
                                </a>
                            @else
                                <span class="text-gray-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $brand->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $brand->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.brands.show', $brand) }}" 
                                   class="text-gray-600 hover:text-primary-pink" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.brands.edit', $brand) }}" 
                                   class="text-blue-600 hover:text-blue-900" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" 
                                   onclick="return confirmDelete(event, 'Are you sure you want to delete this brand?')"
                                   class="text-red-600 hover:text-red-900" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                            <form id="delete-form-{{ $brand->id }}" 
                                  action="{{ route('admin.brands.destroy', $brand) }}" 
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
    
    @if($brands->isEmpty())
        <div class="text-center py-12">
            <i class="bi bi-award text-4xl text-gray-300 mb-4"></i>
            <p class="text-gray-500">No brands found</p>
            <a href="{{ route('admin.brands.create') }}" 
               class="inline-flex items-center mt-4 text-primary-pink hover:underline">
                <i class="bi bi-plus-lg mr-2"></i> Create your first brand
            </a>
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