<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Self service: karyawan mengubah password sendiri.
 * Tanpa verifikasi password lama / email, karena reset dilakukan lewat HRD.
 */
class PasswordController extends Controller
{
    public function edit()
    {
        return view('admin.users.password', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Ulangi password tidak sama.',
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('password.own.edit')
            ->with('success', 'Password berhasil diubah. Gunakan password baru saat login berikutnya.');
    }
}