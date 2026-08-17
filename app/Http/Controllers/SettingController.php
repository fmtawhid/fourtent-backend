<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::getSetting();
        return view('admin.setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'site_favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,ico|max:1024',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'tiktok' => 'nullable|url|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'telegram' => 'nullable|string|max:255',
            'footer_text' => 'nullable|string',
            'copyright_text' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'google_map' => 'nullable|string',
            'google_analytics' => 'nullable|string|max:255',
        ]);

        $setting = Setting::getSetting();
        $data = $request->only([
            'site_name',
            'site_tagline',
            'email',
            'phone',
            'phone_2',
            'address',
            'facebook',
            'instagram',
            'twitter',
            'linkedin',
            'youtube',
            'tiktok',
            'whatsapp',
            'telegram',
            'footer_text',
            'copyright_text',
            'meta_title',
            'meta_description',
            'meta_keywords',
            'google_map',
            'google_analytics',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload Site Logo
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('site_logo')) {
            // Delete old logo
            if ($setting->site_logo && file_exists(public_path($setting->site_logo))) {
                unlink(public_path($setting->site_logo));
            }

            $logo = $request->file('site_logo');
            $logoName = time() . '_' . Str::slug(
                pathinfo(
                    $logo->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) . '.' . $logo->getClientOriginalExtension();

            // Save logo to public/img/settings
            $logo->move(public_path('img/settings'), $logoName);
            $data['site_logo'] = 'img/settings/' . $logoName;
        }

        /*
        |--------------------------------------------------------------------------
        | Upload Site Favicon
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('site_favicon')) {
            // Delete old favicon
            if ($setting->site_favicon && file_exists(public_path($setting->site_favicon))) {
                unlink(public_path($setting->site_favicon));
            }

            $favicon = $request->file('site_favicon');
            $faviconName = time() . '_' . Str::slug(
                pathinfo(
                    $favicon->getClientOriginalName(),
                    PATHINFO_FILENAME
                )
            ) . '.' . $favicon->getClientOriginalExtension();

            // Save favicon to public/img/settings
            $favicon->move(public_path('img/settings'), $faviconName);
            $data['site_favicon'] = 'img/settings/' . $faviconName;
        }

        $setting->update($data);

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }
}
