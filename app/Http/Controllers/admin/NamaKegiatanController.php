<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NamaKegiatan;
use App\Models\Aktivitas;
use App\Services\AktivitasService;

class NamaKegiatanController extends Controller
{
    /**
     * Index diambil alih oleh Livewire
     */
    public function index()
    {
        return view('admin.nama_kegiatan.index'); // Tampilan hanya untuk Livewire
    }

    /**
     * Store (gabungan create + simpan)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:nama_kegiatan,nama',
            ]);

            $nama_kegiatan = NamaKegiatan::create([
                'nama' => $request->nama,
            ]);

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menambahkan Data Nama Kegiatan {$nama_kegiatan->nama}"
            );

            toast_success('Nama Kegiatan berhasil ditambahkan!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Update data nama_kegiatan kerja
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:nama_kegiatan,nama,' . $id,
            ]);

            $nama_kegiatan = NamaKegiatan::findOrFail($id);
            $nama_kegiatan->nama = $request->nama;
            $nama_kegiatan->save();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Mengupdate Data Nama Kegiatan {$nama_kegiatan->nama}"
            );

            toast_info('Nama Kegiatan berhasil diperbarui!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $nama_kegiatan = NamaKegiatan::findOrFail($id);
        return view('admin.nama_kegiatan.edit', compact('nama_kegiatan'));
    }

    /**
     * Hapus data nama_kegiatan kerja
     */
    public function destroy($id)
    {
        try {
            $nama_kegiatan = NamaKegiatan::findOrFail($id);
            $nama = $nama_kegiatan->nama;
            $nama_kegiatan->delete();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menghapus Data Nama Kegiatan {$nama}"
            );

            toast_error('Nama Kegiatan berhasil dihapus.');
            return redirect()->back();

        } catch (\Exception $e) {
            toast_error('Terjadi kesalahan saat menghapus data.');
            return redirect()->back();
        }
    }
}
