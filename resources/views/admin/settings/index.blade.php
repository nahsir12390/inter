@extends('layouts.admin.app')

@section('title', 'Settings')

@section('breadcrumb')
    <li>
        <div class="flex items-center">
            <i class="bi bi-chevron-right text-gray-400 text-xs md:text-sm"></i>
            <span class="ml-1 text-xs md:text-sm font-medium text-gray-700 md:ml-2">Settings</span>
        </div>
    </li>
@endsection

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-4 sm:py-6">
    <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <!-- Settings Header -->
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="mb-2 sm:mb-0">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-800">System Settings</h2>
                    <p class="text-xs sm:text-sm text-gray-600 mt-1">Configure your store settings</p>
                </div>
                <div class="mt-2 sm:mt-0">
                    <button type="button" onclick="clearSettingsCache()" 
                            class="w-full sm:w-auto inline-flex items-center justify-center px-3 sm:px-4 py-1.5 sm:py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200 text-xs sm:text-sm">
                        <i class="bi bi-arrow-clockwise mr-1 sm:mr-2 text-sm"></i>
                        Clear Cache
                    </button>
                </div>
            </div>
        </div>

        <!-- Settings Tabs - Mobile friendly scrollable -->
        <div class="border-b border-gray-200">
            <nav class="flex space-x-1 px-3 sm:px-6 overflow-x-auto py-1 sm:py-0" aria-label="Tabs">
                @foreach($groups as $group => $label)
                    <a href="{{ route('admin.settings.group', $group) }}" 
                       class="whitespace-nowrap px-3 sm:px-4 py-2 sm:py-3 font-medium text-xs sm:text-sm rounded-t-lg transition-colors duration-200 {{ request()->is('*settings/'.$group) || (request()->routeIs('admin.settings.index') && $group == 'general') ? 'text-primary-pink border-b-2 border-primary-pink' : 'text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </div>

        <!-- Settings Form -->
        <div class="p-3 sm:p-6">
            <form method="POST" action="{{ route('admin.settings.update') }}" id="settings-form" class="space-y-4 sm:space-y-6">
                @csrf
                @method('PUT')
                
                @foreach($settings as $group => $groupSettings)
                    @if(count($groupSettings) > 0)
                        <div class="bg-gray-50 rounded-lg p-3 sm:p-4 mb-4 sm:mb-6">
                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4 flex items-center">
                                @if($group == 'general')
                                    <i class="bi bi-gear mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'store')
                                    <i class="bi bi-shop mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'payment')
                                    <i class="bi bi-credit-card mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'shipping')
                                    <i class="bi bi-truck mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'email')
                                    <i class="bi bi-envelope mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'seo')
                                    <i class="bi bi-search mr-2 text-sm sm:text-base"></i>
                                @elseif($group == 'social')
                                    <i class="bi bi-share mr-2 text-sm sm:text-base"></i>
                                @endif
                                <span class="text-sm sm:text-base">{{ ucfirst($group) }} Settings</span>
                            </h3>
                            
                            <div class="space-y-3 sm:space-y-4">
                                @foreach($groupSettings as $setting)
                                    <div class="bg-white rounded-lg border border-gray-200 p-3 sm:p-4">
                                        <div class="mb-2 sm:mb-3">
                                            <label for="setting_{{ $setting->key }}" class="block text-xs sm:text-sm font-medium text-gray-700 mb-1">
                                                {{ $setting->label }}
                                            </label>
                                            @if($setting->description)
                                                <p class="text-xs text-gray-500 mb-2">{{ $setting->description }}</p>
                                            @endif
                                        </div>
                                        
                                        <div>
                                            @if($setting->type === 'boolean')
                                                <select name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                        class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent text-xs sm:text-sm">
                                                    <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Yes</option>
                                                    <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>No</option>
                                                </select>
                                            
                                            @elseif($setting->type === 'text')
                                                <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                          rows="2"
                                                          class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent text-xs sm:text-sm">{{ old($setting->key, $setting->value) }}</textarea>
                                            
                                            @elseif($setting->type === 'json')
                                                <textarea name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                          rows="2"
                                                          class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent font-mono text-xs sm:text-sm"
                                                          placeholder='["USD", "NGN"] or {"USD": 1.0, "NGN": 1500.0}'>{{ old($setting->key, $setting->value) }}</textarea>
                                            
                                            @elseif($setting->type === 'decimal')
                                                <div class="relative">
                                                    <input type="number" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                           step="0.01"
                                                           value="{{ old($setting->key, $setting->value) }}"
                                                           class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent text-xs sm:text-sm">
                                                </div>
                                            
                                            @elseif($setting->type === 'integer')
                                                <input type="number" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                       step="1"
                                                       value="{{ old($setting->key, $setting->value) }}"
                                                       class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent text-xs sm:text-sm">
                                            
                                            @else
                                                <input type="text" name="{{ $setting->key }}" id="setting_{{ $setting->key }}" 
                                                       value="{{ old($setting->key, $setting->value) }}"
                                                       class="w-full px-2 sm:px-3 py-1.5 sm:py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-pink focus:border-transparent text-xs sm:text-sm">
                                            @endif
                                            
                                            @error($setting->key)
                                                <p class="mt-1 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
                
                <!-- Form Actions -->
                <div class="bg-gray-50 rounded-lg p-3 sm:p-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="w-full sm:w-auto inline-flex items-center justify-center px-3 sm:px-4 py-1.5 sm:py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 text-xs sm:text-sm">
                            <i class="bi bi-x-lg mr-1 sm:mr-2 text-sm"></i>
                            Cancel
                        </a>
                        <button type="submit" 
                                class="w-full sm:w-auto inline-flex items-center justify-center px-3 sm:px-4 py-1.5 sm:py-2 bg-primary-pink text-white rounded-lg hover:bg-dark-pink transition-colors duration-200 text-xs sm:text-sm">
                            <i class="bi bi-save mr-1 sm:mr-2 text-sm"></i>
                            Save All Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for AJAX form submission -->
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

// AJAX form submission as fallback
document.getElementById('settings-form').addEventListener('submit', async function(e) {
    e.preventDefault(); // Prevent normal form submission
    
    const form = this;
    const submitButton = form.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading state
    submitButton.innerHTML = '<i class="bi bi-hourglass-split mr-1 sm:mr-2 text-sm"></i><span class="text-xs sm:text-sm">Saving...</span>';
    submitButton.disabled = true;
    
    // Collect form data
    const formData = new FormData(form);
    
    try {
        const response = await fetch(form.action, {
            method: 'POST', // Use POST for AJAX
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Show success message
            showAlert('success', result.message);
            
            // Reload page after 1.5 seconds to show updated values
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
        
        // Fallback to normal form submission if AJAX fails
        form.removeEventListener('submit', arguments.callee);
        form.submit();
    }
});

// Helper function to show alerts
function showAlert(type, message) {
    // Remove existing alerts
    const existingAlert = document.querySelector('.custom-alert');
    if (existingAlert) {
        existingAlert.remove();
    }
    
    // Create alert element
    const alert = document.createElement('div');
    alert.className = `custom-alert fixed top-16 sm:top-4 right-2 sm:right-4 left-2 sm:left-auto z-50 px-3 sm:px-4 py-2 sm:py-3 rounded-lg shadow-lg flex items-center text-xs sm:text-sm ${
        type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
        type === 'error' ? 'bg-red-100 text-red-800 border border-red-200' :
        'bg-blue-100 text-blue-800 border border-blue-200'
    }`;
    
    const icon = type === 'success' ? 'check-circle-fill' : 
                 type === 'error' ? 'exclamation-circle-fill' : 'info-circle-fill';
    
    alert.innerHTML = `
        <i class="bi bi-${icon} mr-2 text-sm sm:text-base"></i>
        <span class="font-medium flex-1">${message}</span>
        <button onclick="this.parentElement.remove()" class="ml-2 sm:ml-4 text-gray-500 hover:text-gray-700">
            <i class="bi bi-x text-sm sm:text-base"></i>
        </button>
    `;
    
    document.body.appendChild(alert);
    
    // Auto-remove after 5 seconds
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

// Handle mobile view better
function handleMobileView() {
    const isMobile = window.innerWidth < 640;
    
    // Adjust form field sizes on mobile
    if (isMobile) {
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.setAttribute('rows', '3');
        });
    } else {
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.setAttribute('rows', '2');
        });
    }
}

// Run on load and resize
window.addEventListener('load', handleMobileView);
window.addEventListener('resize', handleMobileView);
</script>

<style>
.custom-alert {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Mobile optimizations */
@media (max-width: 640px) {
    .container {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }
    
    /* Better touch targets */
    select, input, textarea, button {
        font-size: 16px !important; /* Prevents zoom on iOS */
    }
    
    /* Improve form field spacing */
    .space-y-3 > * + * {
        margin-top: 0.75rem;
    }
    
    /* Reduce padding in cards */
    .p-3 {
        padding: 0.75rem;
    }
}

/* Improve readability on small screens */
@media (max-width: 400px) {
    h2 {
        font-size: 1.125rem !important;
    }
    
    h3 {
        font-size: 1rem !important;
    }
    
    .text-sm {
        font-size: 0.8125rem !important;
    }
    
    .text-xs {
        font-size: 0.75rem !important;
    }
}

/* Prevent horizontal scroll */
html, body {
    overflow-x: hidden;
}

/* Better form input sizing on mobile */
input, select, textarea {
    min-height: 44px; /* Minimum touch target size */
}
</style>
@endsection