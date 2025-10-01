<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Settings\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingsController extends Controller
{
    public function edit()
    {
        $locales = ['tr','en','ru'];
        $settings = SiteSetting::first();
        if (!$settings) {
            $settings = new SiteSetting();
        }
        return view('admin.settings.site', compact('settings','locales'));
    }

    public function update(Request $request)
    {
        $locales = ['tr','en','ru'];
        $rules = [
            'site_name' => ['nullable','string','max:255'],
            'logo' => ['nullable','image','mimes:jpg,jpeg,png,svg,webp','max:4096'],
            'favicon' => ['nullable','image','mimes:jpg,jpeg,png,ico,svg,webp','max:2048'],
            'primary_email' => ['nullable','email'],
            'support_email' => ['nullable','email'],
            'primary_phone' => ['nullable','string','max:50'],
            'secondary_phone' => ['nullable','string','max:50'],
            'whatsapp' => ['nullable','string','max:50'],
            'facebook_url' => ['nullable','url'],
            'instagram_url' => ['nullable','url'],
            'twitter_url' => ['nullable','url'],
            'linkedin_url' => ['nullable','url'],
            'youtube_url' => ['nullable','url'],
            'map_embed_url' => ['nullable','url'],
            'default_meta_image' => ['nullable','string','max:255'],
        ];
        foreach ($locales as $loc) {
            $rules["slogan.$loc"] = ['nullable','string','max:255'];
            $rules["footer_text.$loc"] = ['nullable','string'];
            $rules["address.$loc"] = ['nullable','string'];
            $rules["default_meta_title.$loc"] = ['nullable','string','max:255'];
            $rules["default_meta_description.$loc"] = ['nullable','string'];
            $rules["default_meta_keywords.$loc"] = ['nullable','string'];
        }

        $data = $request->validate($rules);

        $settings = SiteSetting::first();
        if (!$settings) {
            $settings = new SiteSetting();
        }

        $settings->site_name = $data['site_name'] ?? $settings->site_name;
        $settings->primary_email = $data['primary_email'] ?? null;
        $settings->support_email = $data['support_email'] ?? null;
        $settings->primary_phone = $data['primary_phone'] ?? null;
        $settings->secondary_phone = $data['secondary_phone'] ?? null;
        $settings->whatsapp = $data['whatsapp'] ?? null;
        $settings->facebook_url = $data['facebook_url'] ?? null;
        $settings->instagram_url = $data['instagram_url'] ?? null;
        $settings->twitter_url = $data['twitter_url'] ?? null;
        $settings->linkedin_url = $data['linkedin_url'] ?? null;
        $settings->youtube_url = $data['youtube_url'] ?? null;
        $settings->map_embed_url = $data['map_embed_url'] ?? null;

        // translations
        $settings->setTranslations('slogan', $data['slogan'] ?? []);
        $settings->setTranslations('footer_text', $data['footer_text'] ?? []);
        $settings->setTranslations('address', $data['address'] ?? []);
        $settings->setTranslations('default_meta_title', $data['default_meta_title'] ?? []);
        $settings->setTranslations('default_meta_description', $data['default_meta_description'] ?? []);
        $settings->setTranslations('default_meta_keywords', $data['default_meta_keywords'] ?? []);

        // Handle logo and favicon uploads
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/site');
            $settings->logo_path = str_replace('public/', 'storage/', $path);
        }
        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('public/site');
            $settings->favicon_path = str_replace('public/', 'storage/', $path);
        }
        if (isset($data['default_meta_image'])) {
            $settings->default_meta_image = $data['default_meta_image'];
        }

        $settings->save();

        return back()->with('success', __('Updated.'));
    }
}


