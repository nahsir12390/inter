@foreach($settings as $setting)
<div class="setting-item border border-gray-200 rounded-lg p-4 mb-4 hover:shadow-md transition-shadow duration-300" id="setting-{{ $setting->key }}-container">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-3">
        <div class="flex-1">
            <label for="setting-{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1">
                {{ $setting->label }}
                @if($setting->is_public)
                    <span class="ml-2 px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Public</span>
                @endif
            </label>
            
            @if($setting->description)
                <p class="text-sm text-gray-500 mb-2">{{ $setting->description }}</p>
            @endif
            
            <div class="flex items-center space-x-3 text-xs text-gray-400">
                <span>Key: <code class="bg-gray-100 px-1 py-0.5 rounded">{{ $setting->key }}</code></span>
                <span>Type: {{ $setting->type_label }}</span>
                <span>Group: {{ $setting->group_label }}</span>
            </div>
        </div>
        
        <div class="mt-2 md:mt-0">
            @if($setting->type === 'boolean')
                <span class="px-3 py-1 rounded-full text-sm {{ $setting->value ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $setting->value ? 'Enabled' : 'Disabled' }}
                </span>
            @endif
        </div>
    </div>

    <div class="mt-3">
        @switch($setting->type)
            @case('string')
                <input type="text"
                       name="settings[{{ $setting->key }}]"
                       id="setting-{{ $setting->key }}"
                       value="{{ old('settings.' . $setting->key, $setting->value) }}"
                       class="form-input w-full"
                       placeholder="Enter value...">
                @break

            @case('text')
                <textarea name="settings[{{ $setting->key }}]"
                          id="setting-{{ $setting->key }}"
                          rows="3"
                          class="form-input w-full"
                          placeholder="Enter value...">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                @break

            @case('boolean')
                <div class="flex items-center">
                    <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox"
                               name="settings[{{ $setting->key }}]"
                               id="setting-{{ $setting->key }}"
                               value="1"
                               class="sr-only peer"
                               {{ old('settings.' . $setting->key, $setting->value) == '1' ? 'checked' : '' }}>
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-pink"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">
                            {{ old('settings.' . $setting->key, $setting->value) == '1' ? 'Enabled' : 'Disabled' }}
                        </span>
                    </label>
                </div>
                @break

            @case('integer')
                <input type="number"
                       name="settings[{{ $setting->key }}]"
                       id="setting-{{ $setting->key }}"
                       value="{{ old('settings.' . $setting->key, $setting->value) }}"
                       class="form-input w-full"
                       step="1"
                       placeholder="Enter number...">
                @break

            @case('decimal')
                <input type="number"
                       name="settings[{{ $setting->key }}]"
                       id="setting-{{ $setting->key }}"
                       value="{{ old('settings.' . $setting->key, $setting->value) }}"
                       class="form-input w-full"
                       step="0.01"
                       placeholder="Enter decimal...">
                @break

            @case('json')
                <textarea name="settings[{{ $setting->key }}]"
                          id="setting-{{ $setting->key }}"
                          rows="4"
                          class="form-input w-full font-mono text-sm"
                          placeholder='{"key": "value", ...}'>{{ old('settings.' . $setting->key, is_array($setting->value) ? json_encode($setting->value, JSON_PRETTY_PRINT) : $setting->value) }}</textarea>
                <p class="text-xs text-gray-500 mt-1">Enter valid JSON data</p>
                @break

            @default
                <input type="text"
                       name="settings[{{ $setting->key }}]"
                       id="setting-{{ $setting->key }}"
                       value="{{ old('settings.' . $setting->key, $setting->value) }}"
                       class="form-input w-full"
                       placeholder="Enter value...">
        @endswitch
    </div>
</div>
@endforeach