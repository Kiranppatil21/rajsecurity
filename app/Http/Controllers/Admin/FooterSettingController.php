<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FooterSetting;

class FooterSettingController extends Controller
{
    // Edit form (GET)
    public function edit()
    {
        $footerSetting = FooterSetting::first(); // always 1 row
        return view('admin.footer_settings.edit', compact('footerSetting'));
    }

    // Save (POST)
    public function update(Request $request)
    {
        $footerSetting = FooterSetting::first();

        $data = $request->validate([
            'about_text'    => 'nullable|max:500',
            'phone1'        => 'nullable|max:30',
            'phone2'        => 'nullable|max:30',
            'phone3'        => 'nullable|max:30',
            'email1'        => 'nullable|email',
            'email2'        => 'nullable|email',
            'facebook_url'  => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'twitter_url'   => 'nullable|url',
            'logo'          => 'nullable|image|mimes:jpg,jpeg,png,gif,svg|max:2048'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->move(public_path('images'), $filename);
            $data['logo_path'] = '/images/' . $filename;

            // (optional) Delete old logo file here if desired
        }

        $footerSetting->update($data);

        return redirect()->back()->with('success', 'Footer settings updated!');
    }
}
