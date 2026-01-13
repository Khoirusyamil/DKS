<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisDokumen;
use App\Models\Aktivitas;
use App\Services\AktivitasService;

class JenisDokumenController extends Controller
{
    /**
     * Index diambil alih oleh Livewire
     */
    public function index()
    {
        return view('admin.jenis_dokumen.index'); // Tampilan hanya untuk Livewire
    }

    /**
     * Store (gabungan create + simpan)
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:jenis_dokumen,nama',
            ]);

            $jenis = JenisDokumen::create([
                'nama' => $request->nama,
            ]);

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menambahkan Data Jenis Dokumen {$jenis->nama}"
            );

            toast_success('Jenis dokumen berhasil ditambahkan!');
            return redirect()->back();

        } catch (\Exception $e) {
            toast_error('Terjadi kesalahan saat menambahkan jenis dokumen.');
            return redirect()->back();
        }
    }

    /**
     * Update data 
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nama' => 'required|string|max:255|unique:jenis_dokumen,nama,' . $id,
            ]);

            $jenis = JenisDokumen::findOrFail($id);
            $jenis->nama = $request->nama;
            $jenis->save();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Mengupdate Data Jenis Dokumen {$jenis->nama}"
            );

            toast_info('Jenis dokumen berhasil diperbarui!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $jenis_dokumen = JenisDokumen::findOrFail($id);
        return view('admin.jenis_dokumen.edit', compact('jenis_dokumen'));
    }

    /**
     * Hapus data 
     */
    public function destroy($id)
    {
        try {
            $jenis = JenisDokumen::findOrFail($id);
            $nama = $jenis->nama;
            $jenis->delete();

            // ✅ Catat aktivitas
            AktivitasService::create(
                "Menghapus Data Jenis Dokumen {$nama}"
            );

            toast_error('Jenis dokumen berhasil dihapus.');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
