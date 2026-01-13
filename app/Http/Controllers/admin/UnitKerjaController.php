<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UnitKerja;
use App\Models\Aktivitas;
use App\Services\AktivitasService;

class UnitKerjaController extends Controller
{
    /**
     * Index (diambil alih oleh Livewire)
     */
    public function index()
    {
        return view('admin.unit_kerja.index');
    }

    /**
     * Simpan data unit kerja
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'id_org'   => 'required|numeric',
                'kode_org' => 'required|string|max:20|unique:unit_kerja,kode_org',
                'nama'     => 'required|string|max:255|unique:unit_kerja,nama',
            ]);

            $unit = UnitKerja::create([
                'id_org'   => $request->id_org,
                'kode_org' => $request->kode_org,
                'nama'     => $request->nama,
            ]);

            AktivitasService::create(
                "Menambahkan Data Unit Kerja {$unit->nama}"
            );

            toast_success('Unit kerja berhasil ditambahkan!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Update data unit kerja
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'id_org'   => 'required|numeric',
                'kode_org' => 'required|string|max:20|unique:unit_kerja,kode_org,' . $id . ',id',
                'nama'     => 'required|string|max:255|unique:unit_kerja,nama,' . $id . ',id',
            ]);

            $unit = UnitKerja::findOrFail($id);

            $unit->update([
                'id_org'   => $request->id_org,
                'kode_org' => $request->kode_org,
                'nama'     => $request->nama,
            ]);

            AktivitasService::create(
                "Mengupdate Data Unit Kerja {$unit->nama}"
            );

            toast_info('Unit kerja berhasil diperbarui!');
            return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Hapus data unit kerja
     */
    public function destroy($id)
    {
        try {
            $unit = UnitKerja::findOrFail($id);
            $nama = $unit->nama;

            $unit->delete();

            AktivitasService::create(
                "Menghapus Data Unit Kerja {$nama}"
            );

            toast_error('Unit kerja berhasil dihapus!');
            return redirect()->back();

        } catch (\Exception $e) {
            toast_error('Data tidak dapat dihapus (terkait data lain).');
            return redirect()->back();
        }
    }
}
