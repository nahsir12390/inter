@extends('layouts.admin.app')

@section('title', 'Settings - ' . ucfirst($group))

@section('breadcrumb')
    <li>
        <div class="flex items-center">
            <i class="bi bi-chevron-right text-gray-400"></i>
            <a href="{{ route('admin.settings.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-primary-pink">
                Settings
            </a>
        </div>
    </li>
    <li>
        <div class="flex items-center">
            <i class="bi bi-chevron-right text-gray-400"></i>
            <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2">{{ ucfirst($group) }}</span>
        </div>
    </li>
@endsection

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Settings Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $groups[$group] ?? ucfirst($group) . ' Settings' }}</h2>
                    <p class="text-gray-600 mt-1">Configure your {{ $group }} settings</p>
                </div>
                <div class="mt-3 sm:mt-0 flex space-x-2">
                    <a href="{{ route('admin.settings.index') }}" 
                       class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <i class="bi bi-arrow-left mr-2"></i>
                        Back to All Settings
                    </a>
                    <button type="button" onclick="clearSettingsCache()" 
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        <i class="bi bi-arrow-clockwise mr-2"></i>
                        Clear Cache
                    </button>
                </div>
            </div>
        </div>

        <!-- Settings Tabs -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-1 px-6 overflow-x-auto" aria-label="Tabs">
                @foreach($groups as $g => $label)
                    <a href="{{ route('admin.settings.group', $g) }}" 
                       class="px-4 py-3 font-medium text-sm rounded-t-lg transition-colors duration-200 {{ $g == $group ? 'text-primary-pink border-b-2 border-primary-pink' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Settings Form -->
        <div class="p-6">
            <form method="POST" action="{{ route('admin.settings.update') }}" id="settings-form" class="space-y-6">
                @csrf
                @method('PUT')
                
                @if(count($settings) > 0)
                    <div class="space-y-6">
                        @foreach($settings as $setting)
                            <div class="bg-gray-50 rounded-lg border border-gray-200 p-5">
                                <div class="mb-4">
                                    <label for="setting_{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                                        {{ $setting->label }}
                                    </label>
                                    @if($setting->description)
                                        <p class="text-xs text-gray-500">{{ $setting->description }}</p>
                                    @endif
                                </div>
                                
                                <div>
                                    @if($setting->type === 'boolean')
                                        <select name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                                            <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    
                                    @elseif($setting->type === 'text')
                                        <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                  rows="4"
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">{{ old($setting->key, $setting->value) }}</textarea>
                                    
                                    @elseif($setting->type === 'json')
                                        <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                  rows="4"
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent font-mono text-sm"
                                                  placeholder='Example: ["USD", "NGN"] or {"USD": 1.0, "NGN": 1500.0}'>{{ old($setting->key, $setting->value) }}</textarea>
                                    
                                    @elseif($setting->type === 'decimal')
                                        <div class="relative">
                                            <input type="number" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                   step="0.01"
                                                   value="{{ old($setting->key, $setting->value) }}"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                                        </div>
                                    
                                    @elseif($setting->type === 'integer')
                                        <input type="number" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                               step="1"
                                               value="{{ old($setting->key, $setting->value) }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                                    
                                    @else
                                        <input type="text" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                               value="{{ old($setting->key, $setting->value) }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent">
                                    @endif
                                    
                                    @error($setting->key)
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="bg-gray-50 rounded-lg p-4 border-t border-gray-200">
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.settings.index') }}" 
                               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-primary-pink text-white rounded-lg hover:bg-dark-pink transition-colors duration-200 flex items-center">
                                <i class="bi bi-save mr-2"></i>
                                Save {{ ucfirst($group) }} Settings
                            </button>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="bi bi-gear text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-700 mb-2">No settings found</h3>
                        <p class="text-gray-500">There are no settings configured for this group.</p>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>

<!-- JavaScript (same as index page) -->
<script>
// Function to clear settings cache
function clearSettingsCache() {
    if (confirm('Are you sure you want to clear settings cache?')) {
        fetch('{{ route("admin.settings.clear-cache") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'Failed to clear cache');
        });
    }
}

// AJAX form submission
document.getElementById('settings-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const form = this;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.innerHTML = '<i class="bi bi-hourglass-split mr-2"></i>Saving...';
    submitButton.disabled = true;
    
    // Collect form data
    const formData = new FormData(form);
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('success', result.message);
            
            // Reload page after 1.5 seconds
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            showAlert('error', result.message || 'Failed to save settings');
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('error', 'Network error. Please try again.');
        submitButton.innerHTML = originalText;
        submitButton.disabled = false;
        
        // Fallback to normal form submission
        form.removeEventListener('submit', arguments.callee);
        form.submit();
    }
});

// Helper function to show alerts
function showAlert(type, message) {
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    const alert = document.createElement('div');
    alert.className = `custom-alert fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg flex items-center ${
        type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
        type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
        'bg-blue-100 text-blue-800 border border-blue-200'
    }`;
    
    const icon = type === 'success' ? 'check-circle-fill' : 
                 type === 'error' ? 'exclamation-circle-fill' : 'info-circle-fill';
    
    alert.innerHTML = `
        <i class="bi bi-${icon} mr-2 text-lg"></i>
        <span class="font-medium">${message}</span>
        <button onclick="this.parentElement.remove()" class="ml-4 text-gray-500 hover:text-gray-700">
            <i class="bi bi-x"></i>
        </button>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        if (alert.parentElement) {
            alert.remove();
        }
    }, 5000);
}

// Initialize tooltips for JSON fields
document.addEventListener('DOMContentLoaded', function() {
    const jsonFields = document.querySelectorAll('textarea[name$="currencies"], textarea[name$="rates"]');
    jsonFields.forEach(field => {
        field.addEventListener('focus', function() {
            if (!this.hasAttribute('data-tooltip-shown')) {
                showAlert('info', 'Enter valid JSON format. Example: ["USD", "NGN"] or {"USD": 1.0, "NGN": 1500.0}');
                this.setAttribute('data-tooltip-shown', 'true');
            }
        });
    });
});
</script>

<style>
.custom-alert {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>
@endsection