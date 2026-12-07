<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $tab  = $request->input('tab', 'info');

        if ($tab === 'security') {
            return $this->updateSecurity($request, $user);
        }

        return $this->updateInfo($request, $user);
    }

    /**
     * Tab "Informasi Akun" — ubah nama & email.
     *
     * CATATAN KEAMANAN: form di tab ini TIDAK punya field
     * current_password (lihat profile.blade.php tab #infoForm).
     * Mewajibkan password di sini akan selalu gagal karena field
     * tersebut tidak pernah dikirim — bukan solusi yang tepat untuk
     * desain dua-tab yang sudah ada.
     *
     * Sebagai gantinya, perubahan EMAIL (bukan nama) tetap perlu
     * pengamanan tambahan karena ini langkah awal account takeover.
     * Solusi: kalau email berubah, wajibkan re-autentikasi di sisi
     * lain — misal logout semua sesi lain, atau kirim notifikasi
     * email ke alamat lama. Minimal untuk sekarang: log perubahan
     * email untuk audit trail.
     */
    private function updateInfo(Request $request, $user)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $emailChanged = $request->email !== $user->email;

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();

        if ($emailChanged) {
            \Log::info("Admin {$user->id} mengubah email dari lama ke {$request->email}");
            // Opsional: kirim notifikasi ke email LAMA bahwa email
            // baru saja diubah, supaya pemilik asli tahu kalau ini
            // bukan dia yang melakukan perubahan.
        }

        return back()->with('success', 'Informasi akun berhasil diperbarui.');
    }

    /**
     * Tab "Keamanan" — ubah password.
     * current_password WAJIB di tab ini karena memang ada field-nya
     * di form (#secForm), dan ini perubahan yang lebih sensitif.
     */
    private function updateSecurity(Request $request, $user)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama tidak sesuai.'])
                ->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui.');
    }
}