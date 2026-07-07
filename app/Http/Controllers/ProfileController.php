<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function resetPassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        // ================= PENGECEKAN: sudah pernah reset atau belum =================
        if ($user->reset_password) {
            return back()->withErrors([
                'password' => 'Anda sudah pernah melakukan reset password sebelumnya dan tidak bisa mengulanginya lagi.',
            ]);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
            'reset_password' => true,
        ]);

        return back()->with('success', 'Password berhasil direset. Gunakan password baru untuk login berikutnya.');
    }
}