<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profile
     */
    public function index()
    {
        return view('profile.index');
    }

    /**
     * Update data profile user
     */
    public function update(Request $request)
    {
        $user = auth()->user();

        // VALIDASI
        $request->validate([
            'name'  => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // UPDATE FOTO (jika ada)
        if ($request->hasFile('photo')) {

            // hapus foto lama jika ada
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            // simpan foto baru
            $path = $request->file('photo')->store('profile', 'public');
            $user->photo = $path;
        }

        // UPDATE NAMA
        $user->name = $request->name;

        // SIMPAN KE DATABASE
        $user->save();

        // REDIRECT KE DASHBOARD
        return redirect('/dashboard')
            ->with('success', 'Profil berhasil diperbarui');
    }
}
