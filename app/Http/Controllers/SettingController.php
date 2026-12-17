<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan.
     */
    public function index()
    {
        $setting = Setting::getActive();
        return view('setting', compact('setting'));
    }

    /**
     * Simpan / perbarui pengaturan.
     */
    public function update(Request $request)
    {
        $request->validate([
            'store_name'                => 'required|string|max:255',
            'store_address'             => 'required|string',
            'phone_number'              => 'required|string|max:50',
            'receipt_footer'            => 'nullable|string|max:500',
            'tax_name'                  => 'required|string|max:50',
            'tax_percentage'            => 'required|numeric|min:0|max:100',
            'store_logo'                => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'store_name.required'   => 'Nama toko wajib diisi.',
            'store_address.required'=> 'Alamat toko wajib diisi.',
            'phone_number.required' => 'Nomor telepon wajib diisi.',
        ]);

        $setting = Setting::getActive();

        $data = [
            'store_name'                 => $request->store_name,
            'store_address'              => $request->store_address,
            'phone_number'               => $request->phone_number,
            'receipt_footer'             => $request->receipt_footer,
            'tax_enabled'                => $request->boolean('tax_enabled'),
            'tax_percentage'             => $request->tax_percentage,
            'tax_name'                   => $request->tax_name,
        ];

        // Handle logo upload
        if ($request->hasFile('store_logo')) {
            // Hapus logo lama jika ada
            if ($setting->store_logo) {
                Storage::disk('public')->delete($setting->store_logo);
            }
            $data['store_logo'] = $request->file('store_logo')->store('logos', 'public');
        }

        // Handle hapus logo
        if ($request->input('remove_logo') == '1') {
            if ($setting->store_logo) {
                Storage::disk('public')->delete($setting->store_logo);
            }
            $data['store_logo'] = null;
        }

        $setting->update($data);

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
