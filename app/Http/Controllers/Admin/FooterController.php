<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function index()
    {
        $footerSettings = FooterSetting::getSettings();
        return view('admin.footer.index', compact('footerSettings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
        ]);

        $footerSettings = FooterSetting::first();
        
        if ($footerSettings) {
            $footerSettings->update($request->all());
        } else {
            FooterSetting::create($request->all());
        }

        return redirect()->route('admin.footer.index')
            ->with('success', 'Footer berhasil diperbarui!');
    }
}
