<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    protected $settingService;

    public function __construct(SettingService $settingService)
    {
        $this->settingService = $settingService;
        $this->middleware('admin');
    }

    public function index()
    {
        $groups = [
            'general' => 'General Settings',
            'store' => 'Store Settings',
            'payment' => 'Payment Settings',
            'shipping' => 'Shipping Settings',
            'email' => 'Email Settings',
            'seo' => 'SEO Settings',
            'social' => 'Social Media Settings'
        ];

        $settings = [];
        foreach ($groups as $group => $label) {
            $settings[$group] = Setting::group($group)->ordered()->get();
        }

        return view('admin.settings.index', compact('groups', 'settings'));
    }

    public function group($group)
    {
        $groups = [
            'general' => 'General Settings',
            'store' => 'Store Settings',
            'payment' => 'Payment Settings',
            'shipping' => 'Shipping Settings',
            'email' => 'Email Settings',
            'seo' => 'SEO Settings',
            'social' => 'Social Media Settings'
        ];

        if (!array_key_exists($group, $groups)) {
            abort(404, 'Settings group not found');
        }

        $settings = Setting::group($group)->ordered()->get();

        return view('admin.settings.group', compact('group', 'settings', 'groups'));
    }

    public function show($key)
    {
        $setting = Setting::where('key', $key)->firstOrFail();
        return view('admin.settings.show', compact('setting'));
    }

    public function update(Request $request)
    {
        try {
            \Log::info('=== SETTINGS UPDATE REQUEST START ===');
            \Log::info('Request Method: ' . $request->method());
            \Log::info('Content-Type: ' . $request->header('Content-Type'));
            
            // Get ALL request data
            $allData = $request->all();
            \Log::info('All Request Data:', $allData);
            
            // Check if this is AJAX/JSON request
            if ($request->isJson()) {
                $jsonData = $request->json()->all();
                \Log::info('JSON Data:', $jsonData);
                $settings = $jsonData;
            } else {
                $settings = $allData;
            }
            
            // Remove CSRF token and method spoofing
            unset($settings['_token'], $settings['_method']);
            
            \Log::info('Processed settings to update:', $settings);
            
            if (empty($settings)) {
                \Log::warning('NO SETTINGS DATA RECEIVED!');
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No settings data received from form.',
                        'debug' => [
                            'received_data' => $allData,
                            'method' => $request->method(),
                            'content_type' => $request->header('Content-Type')
                        ]
                    ], 400);
                }
                
                return redirect()->back()
                    ->with('error', 'No settings data received from form. Please check your form submission.');
            }
            
            $updatedCount = 0;
            foreach ($settings as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                
                if ($setting) {
                    \Log::info("Processing setting: {$key}", [
                        'type' => $setting->type, 
                        'original_value' => $setting->value,
                        'new_value' => $value
                    ]);
                    
                    // Handle checkbox values for booleans
                    if ($setting->type === 'boolean') {
                        $value = ($value === '1' || $value === true || $value === 'true' || $value === 'on' || $value === 1) ? '1' : '0';
                        \Log::info("Boolean processed: {$key} -> {$value}");
                    }
                    
                    // Handle empty values
                    if ($value === null || $value === '') {
                        $value = $setting->type === 'boolean' ? '0' : '';
                        \Log::info("Empty handled: {$key} -> '{$value}'");
                    }
                    
                    // Handle JSON type
                    if ($setting->type === 'json' && !empty($value)) {
                        // If it's already an array, encode it
                        if (is_array($value)) {
                            $value = json_encode($value);
                            \Log::info("JSON encoded from array: {$key}");
                        }
                        // If it's a string, try to validate it
                        elseif (is_string($value)) {
                            // Remove any slashes added by magic quotes
                            $value = stripslashes($value);
                            
                            // Try to decode to validate
                            $decoded = json_decode($value, true);
                            if ($decoded === null && json_last_error() !== JSON_ERROR_NONE) {
                                \Log::warning("Invalid JSON for setting {$key}: " . json_last_error_msg());
                                // Try to fix common JSON issues
                                $value = str_replace(["\r", "\n"], '', $value);
                                $value = trim($value, '"');
                                // If still invalid JSON, try to encode as array with single value
                                if (!json_decode($value, true)) {
                                    $value = json_encode([$value]);
                                    \Log::info("Fixed invalid JSON for {$key}: wrapped in array");
                                }
                            } else {
                                \Log::info("JSON valid for {$key}");
                            }
                        }
                    }
                    
                    // Handle text/string fields with line breaks
                    if (in_array($setting->type, ['text', 'string']) && is_string($value)) {
                        $value = trim($value);
                    }
                    
                    // Update the setting
                    $setting->value = $value;
                    if ($setting->save()) {
                        $updatedCount++;
                        \Log::info("✓ Successfully updated setting: {$key} with value: " . (is_string($value) ? $value : json_encode($value)));
                    } else {
                        \Log::error("✗ Failed to update setting: {$key}");
                    }
                } else {
                    \Log::warning("Setting not found in database: {$key}");
                }
            }

            // Clear all setting caches
            $this->settingService->clearCache();
            
            \Log::info("=== SETTINGS UPDATE COMPLETE ===");
            \Log::info("Updated {$updatedCount} settings successfully");
            \Log::info('=== SETTINGS UPDATE REQUEST END ===');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $updatedCount . ' settings updated successfully.',
                    'updated_count' => $updatedCount
                ]);
            }

            return redirect()->route('admin.settings.index')
                ->with('success', $updatedCount . ' settings updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Settings update error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating settings: ' . $e->getMessage(),
                    'error_details' => $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error updating settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function updateGroup(Request $request, $group)
    {
        try {
            // This method might not be needed since we have the main update method
            // But keeping it for backward compatibility
            $settings = $request->except(['_token', '_method']);
            
            $updatedCount = 0;
            foreach ($settings as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                if ($setting && $setting->group === $group) {
                    // Handle checkbox values for booleans
                    if ($setting->type === 'boolean') {
                        $value = ($value === '1' || $value === true || $value === 'true' || $value === 'on') ? '1' : '0';
                    }
                    
                    // Handle empty values
                    if ($value === null || $value === '') {
                        $value = $setting->type === 'boolean' ? '0' : '';
                    }
                    
                    // Handle JSON type
                    if ($setting->type === 'json' && is_string($value) && !empty($value)) {
                        $decoded = json_decode($value, true);
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            \Log::error("Invalid JSON for setting {$key}: " . json_last_error_msg());
                            continue;
                        }
                    }
                    
                    $setting->update(['value' => $value]);
                    $updatedCount++;
                }
            }

            // Clear caches
            $this->settingService->clearCache();

            return redirect()->route('admin.settings.index')
                ->with('success', ucfirst($group) . ' settings updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Group settings update error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error updating settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function clearCache(Request $request)
    {
        try {
            $this->settingService->clearCache();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Settings cache cleared successfully.'
                ]);
            }

            return redirect()->back()
                ->with('success', 'Settings cache cleared successfully.');

        } catch (\Exception $e) {
            \Log::error('Clear cache error: ' . $e->getMessage());
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error clearing cache: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Error clearing cache: ' . $e->getMessage());
        }
    }
}