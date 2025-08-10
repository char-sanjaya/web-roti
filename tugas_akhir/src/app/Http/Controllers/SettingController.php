<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        // Ambil semua settings dan ubah menjadi format yang mudah diakses di view
        $settings = Setting::all()->keyBy('key');
        return view('dashboards.settings.index', compact('settings'));
    }

    /**
     * Update the settings.
     */
    public function update(Request $request)
    {
        $rules = [
            'free_shipping_threshold' => 'nullable|numeric|min:0',
            'store_banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'store_banner_kedua' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'shipping_cost' => 'nullable|numeric|min:0',
        ];

        $validatedData = $request->validate($rules);

        // Simpan pengaturan gratis ongkir
        Setting::updateOrCreate(
            ['key' => 'free_shipping_threshold'],
            ['value' => $validatedData['free_shipping_threshold'] ?? 0]
        );

        // Handle upload banner
        if ($request->hasFile('store_banner')) {
            // Hapus banner lama jika ada
            $oldBanner = Setting::where('key', 'store_banner')->first();
            if ($oldBanner && $oldBanner->value) {
                Storage::disk('public')->delete($oldBanner->value);
            }

            // Simpan banner baru dan update path di database
            $path = $request->file('store_banner')->store('settings/banners', 'public');
            Setting::updateOrCreate(
                ['key' => 'store_banner'],
                ['value' => $path]
            );
        }

        // Handle upload banner kedua
        if ($request->hasFile('store_banner_kedua')) {
            // Hapus banner lama kedua jika ada
            $oldBannerKedua = Setting::where('key', 'store_banner_kedua')->first();
            if ($oldBannerKedua && $oldBannerKedua->value) {
                Storage::disk('public')->delete($oldBannerKedua->value);
            } 

            // Simpan banner kedua baru dan update path di database
            $pathKedua = $request->file('store_banner_kedua')->store('settings/banners', 'public');
            Setting::updateOrCreate(
                ['key' => 'store_banner_kedua'],
                ['value' => $pathKedua]
            );
        }

        

        // Simpan biaya pengiriman
        Setting::updateOrCreate(
            ['key' => 'shipping_cost'],
            ['value' => $validatedData['shipping_cost'] ?? 0]
        );

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
