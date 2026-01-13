<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UnitKerja;
use App\Models\Aktivitas;
use App\Services\AktivitasService;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Index diambil alih oleh Livewire
     */
    public function index()
    {
        return view('admin.users.index'); // Livewire UserTable akan tampil di sini
    }

    /**
     * Store (gabungan create + simpan)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'          => 'required|string|max:255',
                'email'         => 'required|email|unique:users,email',
                'password'      => 'required|string|min:8',
                'role'          => 'required|in:admin,user',
                'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            ]);

            $user = User::create([
                'name'          => $request->name,
                'email'         => $request->email,
                'password'      => Hash::make($request->password),
                'role'          => $request->role,
                'unit_kerja_id' => $request->unit_kerja_id,
            ]);

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menambahkan Data Pengguna {$user->name}"
            );

            toast_success('Pengguna berhasil ditambahkan!');
            return redirect()->back();

        } catch (\Exception $e) {
            toast_error('Terjadi kesalahan saat menambahkan user.');
            return redirect()->back();
        }
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'name'          => 'required|string|max:255',
                'email'         => 'required|email|unique:users,email,' . $id,
                'password'      => 'nullable|string|min:6',
                'role'          => 'required|in:admin,user',
                'unit_kerja_id' => 'nullable|exists:unit_kerja,id',
            ]);

            $user = User::findOrFail($id);
            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = $request->role;
            $user->unit_kerja_id = $request->unit_kerja_id;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Mengupdate Data Pengguna {$user->name}"
            );

            toast_info('Pengguna berhasil diperbarui!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Edit user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $unitKerja = UnitKerja::all();
        return view('admin.users.edit', compact('users', 'unitKerja'));
    }

    /**
     * Hapus data user
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $nama = $user->name;
            $user->delete();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menghapus Data Pengguna {$nama}"
            );

            toast_error('Pengguna berhasil dihapus.');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
