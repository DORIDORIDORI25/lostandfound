<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key');
        return view('superadmin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'website_name' => 'required|string|max:255',
            'ai_threshold' => 'required|numeric|min:0|max:100',
            'logo' => 'nullable|image|max:1024',
            'contact_email' => 'nullable|email',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
        ]);

        Setting::set('website_name', $request->website_name);
        Setting::set('ai_threshold', $request->ai_threshold);
        Setting::set('contact_email', $request->contact_email ?? '');
        Setting::set('address', $request->address ?? '');
        Setting::set('phone', $request->phone ?? '');

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('settings', 'public');
            Setting::set('logo', $path);
        }

        ActivityLog::log('settings_update', 'Update pengaturan website');
        return redirect()->back()->with('success', 'Pengaturan disimpan.');
    }
}
