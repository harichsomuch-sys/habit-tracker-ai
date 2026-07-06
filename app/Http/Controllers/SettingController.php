<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Wajib di-import untuk cek dan enkripsi password
use App\Models\User;

class SettingController extends Controller
{
    // Logic untuk update Nama dan Email (Sudah beres)
    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success_profile', 'Mantap bro, profil lo berhasil diperbarui!');
    }

    // TAMBAHAN: Logic untuk update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'new_password' => ['required', 'string', 'min:8'], // Minimal 8 karakter
        ]);

        /** @var User $user */
        $user = Auth::user();

        // Cek apakah password lama yang dimasukkan sesuai dengan di database
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang lo masukkan salah.']);
        }

        // Enkripsi dan simpan password baru
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success_password', 'Keamanan akun lo berhasil diperbarui!');
    }
}