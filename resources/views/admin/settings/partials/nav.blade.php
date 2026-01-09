<div class="settings-nav bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
    <div class="border-b border-gray-200">
        <div class="flex overflow-x-auto">
            @foreach($groups as $group => $label)
                <a href="{{ route('admin.settings.group', $group) }}" 
                   class="px-6 py-3 text-sm font-medium whitespace-nowrap border-b-2 transition-colors duration-200 {{ request()->routeIs('admin.settings.group') && request()->route('group') == $group ? 'border-primary-pink text-primary-pink' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>
    
    <div class="p-4">
        <div class="flex flex-wrap items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    @if(request()->routeIs('admin.settings.group'))
                        {{ $groups[request()->route('group')] ?? 'Settings' }}
                    @else
                        All Settings
                    @endif
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if(request()->routeIs('admin.settings.group'))
                        Manage your {{ strtolower(request()->route('group')) }} configuration
                    @else
                        Configure your application settings
                    @endif
                </p>
            </div>
            
            <div class="flex items-center space-x-3 mt-4 sm:mt-0">
                <div class="relative">
                    <input type="text" 
                           id="search-settings" 
                           placeholder="Search settings..."
                           class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-primary-pink focus:border-primary-pink form-input w-full sm:w-64">
                    <i class="bi bi-search absolute left-3 top-2.5 text-gray-400"></i>
                </div>
                
                <button onclick="toggleViewMode()" 
                        class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                        title="Toggle view mode">
                    <i class="bi bi-grid"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function toggleViewMode() {
    const container = document.querySelector('.settings-container');
    if (container) {
        container.classList.toggle('compact-view');
    }
}

// Search functionality
document.getElementById('search-settings')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const settingItems = document.querySelectorAll('.setting-item');
    
    settingItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        item.style.display = text.includes(searchTerm) ? 'block' : 'none';
    });
});
</script>