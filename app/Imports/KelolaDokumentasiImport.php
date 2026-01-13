<?php

namespace App\Imports;

use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class KelolaDokumentasiImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $unitKerja = UnitKerja::where('nama', $row['unit_kerja'])->first();
        $kegiatan  = NamaKegiatan::where('nama', $row['nama_kegiatan'])->first();
        $jenis     = JenisDokumen::where('nama', $row['jenis_dokumen'])->first();

        // ❌ TIDAK ada user lookup dari Excel
        $userId = Auth::id();

        // skip baris jika relasi tidak ditemukan atau user belum login
        if (!$unitKerja || !$kegiatan || !$jenis || !$userId) {
            return null;
        }

        return new Dokumentasi([
            'unit_kerja_id'     => $unitKerja->id,
            'nama_kegiatan_id'  => $kegiatan->id,
            'jenis_dokumen_id'  => $jenis->id,
            'user_id'           => $userId, // 🔒 OTOMATIS
            'judul_kegiatan'    => $row['judul_kegiatan'],
            'bulan'             => $row['bulan'],
            'tahun'             => $row['tahun'],
            'tahun_terbit'      => $row['tahun_terbit'],
        ]);
    }

    /* =========================
        VALIDATION
    ========================== */

    public function rules(): array
    {
        return [
            '*.unit_kerja'      => 'required',
            '*.nama_kegiatan'  => 'required',
            '*.jenis_dokumen'  => 'required',
            '*.judul_kegiatan' => 'required',
            '*.tahun'          => 'required|numeric',
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.unit_kerja.required' => 'Unit kerja wajib diisi',
            '*.nama_kegiatan.required' => 'Nama kegiatan wajib diisi',
            '*.jenis_dokumen.required' => 'Jenis dokumen wajib diisi',
            '*.judul_kegiatan.required' => 'Judul kegiatan wajib diisi',
            '*.tahun.required' => 'Tahun wajib diisi',
            '*.tahun.numeric' => 'Tahun harus berupa angka',
        ];
    }
}
