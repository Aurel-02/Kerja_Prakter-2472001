<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:user,username,' . $user->id_user . ',id_user',
            'password' => 'nullable|string|min:6|confirmed',
            'foto'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username ini sudah digunakan oleh akun lain.',
            'password.min'       => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'foto.image'         => 'File foto profil harus berupa gambar.',
            'foto.mimes'         => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'           => 'Ukuran foto maksimal 2MB.',
        ]);

        $updateData = [
            'nama'     => trim($validated['nama']),
            'username' => trim($validated['username']),
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $destDir = public_path('uploads/profil');
            if (! is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($destDir, $filename);
            $updateData['foto'] = 'uploads/profil/' . $filename;
        }

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
            $updateData['plain_password'] = Crypt::encryptString($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('profile.edit')->with('success', 'Profil akun berhasil diperbarui.');
    }
}
