<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturSekolah;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua akun pengguna
     */
    public function index()
    {
        $users = User::orderBy('role', 'asc')
            ->orderBy('nama', 'asc')
            ->get();

        $totalAdmin = $users->where('role', 'admin')->count();
        $totalGuru  = $users->where('role', 'guru')->count();
        $totalAktif = $users->where('status', 'aktif')->count();

        try {
            $guruList = StrukturSekolah::orderBy('nama', 'asc')->get();
        } catch (\Throwable $e) {
            $guruList = collect();
        }

        return view('admin.users', compact('users', 'totalAdmin', 'totalGuru', 'totalAktif', 'guruList'));
    }

    /**
     * Menyimpan akun pengguna baru
     */
    public function store(Request $request)
    {
        $role = $request->input('role');

        $rules = [
            'role'     => 'required|in:admin,guru',
            'username' => 'required|email|max:100|unique:user,username',
            'password' => 'required|string|min:6',
        ];

        $messages = [
            'role.required'     => 'Role pengguna wajib dipilih.',
            'username.required' => 'Username (email) wajib diisi.',
            'username.email'    => 'Username harus menggunakan format email yang valid.',
            'username.unique'   => 'Email/username ini sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal harus 6 karakter.',
        ];

        if ($role === 'guru') {
            $rules['guru_nip'] = 'required|exists:struktur_sekolah,nip';
            $messages['guru_nip.required'] = 'Silakan pilih nama guru yang terdaftar di TK Harapan Bunda.';
            $messages['guru_nip.exists']   = 'Guru yang dipilih tidak terdaftar di data struktur sekolah.';
        } else {
            $rules['nama'] = 'required|string|max:255';
            $messages['nama.required'] = 'Nama pengguna wajib diisi.';
        }

        $validated = $request->validate($rules, $messages);

        $foto = null;
        if ($validated['role'] === 'guru') {
            $guru = StrukturSekolah::where('nip', $validated['guru_nip'])->firstOrFail();
            $nama = $guru->nama;
            $foto = $guru->foto;
        } else {
            $nama = trim($validated['nama']);
        }

        $username = strtolower(trim($validated['username']));

        User::create([
            'nama'           => $nama,
            'foto'           => $foto,
            'username'       => $username,
            'password'       => Hash::make($validated['password']),
            'plain_password' => Crypt::encryptString($validated['password']),
            'role'           => $validated['role'],
            'status'         => 'aktif',
        ]);

        return redirect()->route('admin.users')
            ->with('success', 'Akun pengguna "' . $nama . '" (' . $username . ') berhasil dibuat.');
    }

    /**
     * Memperbarui data akun pengguna
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:user,username,' . $id . ',id_user',
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,guru',
            'status'   => 'required|in:aktif,nonaktif',
        ], [
            'nama.required'     => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique'   => 'Username ini sudah digunakan oleh akun lain.',
            'password.min'      => 'Password baru minimal harus 6 karakter.',
            'role.required'     => 'Role pengguna wajib dipilih.',
            'status.required'   => 'Status pengguna wajib dipilih.',
        ]);

        // Cegah admin mengunci diri sendiri
        if (Auth::id() == $user->id_user) {
            if ($validated['status'] === 'nonaktif') {
                return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri yang sedang digunakan.');
            }
            if ($validated['role'] !== 'admin') {
                return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri menjadi non-admin.');
            }
        }

        $user->nama     = trim($validated['nama']);
        $user->username = strtolower(trim($validated['username']));
        $user->role     = $validated['role'];
        $user->status   = $validated['status'];

        if (!empty($validated['password'])) {
            $user->password       = Hash::make($validated['password']);
            $user->plain_password = Crypt::encryptString($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users')
            ->with('success', 'Data akun pengguna "' . $user->nama . '" berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah menghapus akun yang sedang login
        if (Auth::id() == $user->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'Akun pengguna "' . $nama . '" berhasil dihapus.');
    }
}
