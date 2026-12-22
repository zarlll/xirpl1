<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    // Menampilkan pengaturan website
    public function index()
    {
        $siteSetting = SiteSetting::first();

        return view('admin.site-settings.index', compact('siteSetting'));
    }

    // Memperbarui pengaturan website
    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'hero_title' => 'required|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'whatsapp' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'tiktok' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
        ]);

        $siteSetting = SiteSetting::first() ?? new SiteSetting();

        $data = $request->only([
            'site_name',
            'hero_title',
            'hero_subtitle',
            'whatsapp',
            'github',
            'tiktok',
            'instagram',
        ]);

        // Upload background halaman utama
        if ($request->hasFile('hero_image')) {
            if ($siteSetting->hero_image) {
                Storage::disk('public')->delete($siteSetting->hero_image);
            }

            $data['hero_image'] = $request->file('hero_image')
                ->store('settings', 'public');
        }

        // Upload logo kelas
        if ($request->hasFile('logo')) {
            if ($siteSetting->logo) {
                Storage::disk('public')->delete($siteSetting->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('settings', 'public');
        }

        $siteSetting->fill($data);
        $siteSetting->save();

        return redirect()->route('admin.site-settings.index')
            ->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}