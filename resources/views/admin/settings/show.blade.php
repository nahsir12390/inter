@extends('layouts.admin.app')

@section('title', 'Setting: ' . $setting->label)
@section('breadcrumb')
    <li class="inline-flex items-center">
        <a href="{{ route('admin.settings.index') }}" class="text-sm font-medium text-gray-700 hover:text-primary-pink">
            Settings
        </a>
    </li>
    <li class="inline-flex items-center">
        <a href="{{ route('admin.settings.group', $setting->group) }}" 
           class="text-sm font-medium text-gray-700 hover:text-primary-pink">
            {{ ucfirst($setting->group) }}
        </a>
    </li>
    <li class="inline-flex items-center">
        <span class="text-sm text-gray-500">{{ $setting->label }}</span>
    </li>
@endsection

@section('header-actions')
    <div class="flex space-x-3">
        <a href="{{ route('admin.settings.group', $setting->group) }}" 
           class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors flex items-center">
            <i class="bi bi-arrow-left mr-2"></i> Back
        </a>
        <button onclick="editSetting()" class="btn-primary flex items-center">
            <i class="bi bi-pencil-square mr-2"></i> Edit
        </button>
    </div>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <!-- Setting Details Card -->
    <div class="card mb-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $setting->label }}</h2>
                <div class="flex items-center space-x-3 mt-1">
                    <span class="text-sm text-gray-500">Key: <code class="bg-gray-100 px-2 py-1 rounded">{{ $setting->key }}</code></span>
                    <span class="text-sm text-gray-500">Group: {{ $setting->group_label }}</span>
                </div>
            </div>
            <div class="flex space-x-2">
                <span class="px-3 py-1 rounded-full text-xs {{ $setting->is_public ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $setting->is_public ? 'Public' : 'Private' }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                    {{ $setting->type_label }}
                </span>
            </div>
        </div>

        @if($setting->description)
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="font-medium text-gray-700 mb-2 flex items-center">
                    <i class="bi bi-info-circle mr-2"></i> Description
                </h3>
                <p class="text-gray-600">{{ $setting->description }}</p>
            </div>
        @endif

        <!-- Current Value -->
        <div class="mb-6">
            <h3 class="font-medium text-gray-700 mb-3">Current Value</h3>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                @if($setting->type === 'boolean')
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ $setting->value ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }} flex items-center justify-center mr-3">
                            <i class="bi {{ $setting->value ? 'bi-check-lg' : 'bi-x-lg' }}"></i>
                        </div>
                        <span class="font-medium">{{ $setting->value ? 'Enabled' : 'Disabled' }}</span>
                    </div>
                @elseif($setting->type === 'json')
                    <pre class="text-sm bg-gray-800 text-gray-100 p-4 rounded-lg overflow-auto max-h-96">{{ json_encode(json_decode($setting->value), JSON_PRETTY_PRINT) }}</pre>
                @else
                    <p class="text-lg font-mono">{{ $setting->formatted_value }}</p>
                @endif
            </div>
        </div>

        <!-- Raw Value -->
        <div class="mb-6">
            <h3 class="font-medium text-gray-700 mb-3">Raw Value</h3>
            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                <code class="text-sm">{{ $setting->value }}</code>
            </div>
        </div>

        <!-- Metadata -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-gray-50 rounded-lg">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Created</h4>
                <p class="text-gray-800">{{ $setting->created_at->format('F j, Y, g:i A') }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-lg">
                <h4 class="text-sm font-medium text-gray-500 mb-2">Last Updated</h4>
                <p class="text-gray-800">{{ $setting->updated_at->format('F j, Y, g:i A') }}</p>
            </div>
        </div>
    </div>

    <!-- Edit Form (Initially Hidden) -->
    <div id="edit-form-container" class="card hidden">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Edit Setting</h3>
        <form id="edit-setting-form" method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')
            
            <input type="hidden" name="setting_key" value="{{ $setting->key }}">

            <div class="space-y-4">
                <div>
                    <label for="edit_value" class="block text-sm font-medium text-gray-700 mb-2">
                        New Value
                    </label>
                    
                    @switch($setting->type)
                        @case('string')
                        @case('text')
                            @if($setting->type === 'text')
                                <textarea name="settings[{{ $setting->key }}]" 
                                          id="edit_value"
                                          rows="4"
                                          class="form-input w-full"
                                          required>{{ $setting->value }}</textarea>
                            @else
                                <input type="text" 
                                       name="settings[{{ $setting->key }}]" 
                                       id="edit_value"
                                       value="{{ $setting->value }}"
                                       class="form-input w-full"
                                       required>
                            @endif
                            @break

                        @case('boolean')
                            <div class="flex items-center">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                    <input type="checkbox" 
                                           name="settings[{{ $setting->key }}]" 
                                           id="edit_value"
                                           value="1"
                                           class="sr-only peer"
                                           {{ $setting->value == '1' ? 'checked' : '' }}>
                                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-pink"></div>
                                    <span class="ml-3 text-sm font-medium text-gray-700">
                                        {{ $setting->value == '1' ? 'Enabled' : 'Disabled' }}
                                    </span>
                                </label>
                            </div>
                            @break

                        @case('integer')
                        @case('decimal')
                            <input type="number" 
                                   name="settings[{{ $setting->key }}]" 
                                   id="edit_value"
                                   value="{{ $setting->value }}"
                                   class="form-input w-full"
                                   {{ $setting->type === 'decimal' ? 'step="0.01"' : 'step="1"' }}
                                   required>
                            @break

                        @case('json')
                            <textarea name="settings[{{ $setting->key }}]" 
                                      id="edit_value"
                                      rows="6"
                                      class="form-input w-full font-mono text-sm"
                                      required>{{ is_array($setting->value) ? json_encode($setting->value, JSON_PRETTY_PRINT) : $setting->value }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Enter valid JSON data</p>
                            @break

                        @default
                            <input type="text" 
                                   name="settings[{{ $setting->key }}]" 
                                   id="edit_value"
                                   value="{{ $setting->value }}"
                                   class="form-input w-full"
                                   required>
                    @endswitch
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="cancelEdit()" 
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="btn-primary px-4 py-2 flex items-center">
                        <i class="bi bi-save mr-2"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
function editSetting() {
    document.getElementById('edit-form-container').classList.remove('hidden');
    document.getElementById('edit-form-container').scrollIntoView({ behavior: 'smooth' });
    document.getElementById('edit_value').focus();
}

function cancelEdit() {
    document.getElementById('edit-form-container').classList.add('hidden');
}

document.getElementById('edit-setting-form').addEventListener('submit', function(e) {
    // Validate JSON if type is json
    @if($setting->type === 'json')
        try {
            if (document.getElementById('edit_value').value.trim()) {
                JSON.parse(document.getElementById('edit_value').value);
            }
        } catch (error) {
            e.preventDefault();
            alert('Invalid JSON format. Please check your JSON syntax.');
            document.getElementById('edit_value').focus();
        }
    @endif
});

// Update checkbox label
const editCheckbox = document.querySelector('#edit-form-container input[type="checkbox"]');
if (editCheckbox) {
    const editSpan = editCheckbox.closest('label').querySelector('span');
    editCheckbox.addEventListener('change', function() {
        editSpan.textContent = this.checked ? 'Enabled' : 'Disabled';
    });
}
</script>
@endsection