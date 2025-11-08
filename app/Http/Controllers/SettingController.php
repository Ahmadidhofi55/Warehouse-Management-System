<?php
namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class SettingController extends Controller
{
    /**
     * Display the application settings form.
     */
    public function index(): View
    {
        // Ambil semua pengaturan, kelompokkan berdasarkan 'setting_group'
        $settings = SystemSetting::all()->groupBy('setting_group');

        return view('admin.setting', compact('settings'));
    }

    /**
     * Update the application settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $systemSettings = SystemSetting::all()->keyBy('setting_key');
        $rules          = [];

        foreach ($systemSettings as $setting) {
            $rule = [];
            // Determine type dynamically based on key, similar to model's helper
            $type = $this->determineTypeForValidation($setting->setting_key);

            switch ($type) {
                case 'text':
                case 'url':
                case 'email':
                case 'textarea':
                    $rule[] = 'nullable';
                    if ($type === 'email') {
                        $rule[] = 'email';
                    }

                    if ($type === 'url') {
                        $rule[] = 'url';
                    }

                    $rule[] = 'string';
                    $rule[] = 'max:2000';
                    break;
                case 'number':
                    $rule[] = 'nullable';
                    $rule[] = 'integer';
                    $rule[] = 'min:0';
                    $rule[] = 'max:1000000';
                    break;
                case 'boolean':
                    $rule[] = 'nullable';
                    $rule[] = 'boolean';
                    break;
                default:
                    $rule[] = 'nullable';
            }

            if (in_array($setting->setting_key, ['app_name', 'contact_email', 'default_order_quantity'])) {
                array_unshift($rule, 'required');
            }

            $rules[$setting->setting_key] = $rule;
        }

        $validatedData = $request->validate($rules);

        foreach ($validatedData as $key => $value) {
            $setting = SystemSetting::where('setting_key', $key)->first();
            if ($setting) {
                $type = $this->determineTypeForValidation($key);
                if ($type === 'boolean') {
                    $setting->setting_value = $value ? '1' : '0';
                } else {
                    $setting->setting_value = $value;
                }
                $setting->save();
                ActivityLog::create([
                    'user_id' => Auth::id(),
                    'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Setting: ' . $setting->setting_key,
                ]);
            }
        }

        return Redirect::route('admin.settings.index')->with('status', 'settings-updated');
    }

    // Helper method to determine type based on setting_key for validation
    private function determineTypeForValidation($key)
    {
        // This list should ideally be consistent with the one in the model
        // or fetched from a central configuration/enum.
        $types = [
            'logo_url'                           => 'url',
            'contact_email'                      => 'email',
            'company_address'                    => 'textarea',
            'default_order_quantity'             => 'number',
            'inventory_refresh_interval_minutes' => 'number',
            'feature_dark_mode'                  => 'boolean',
            'feature_email_notifications'        => 'boolean',
            'feature_advanced_reporting'         => 'boolean',
        ];

        return $types[$key] ?? 'text';
    }
}
