<?php

namespace App\Imports;

use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class DokumentasiImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $unitKerja = UnitKerja::where('nama', $row['unit_kerja'])->first();
        $kegiatan  = NamaKegiatan::where('nama', $row['nama_kegiatan'])->first();
        $jenis     = JenisDokumen::where('nama', $row['jenis_dokumen'])->first();
        $user      = User::where('name', $row['pengguna'])->first();

        // jika foreign key tidak ditemukan → skip baris
        if (!$unitKerja || !$kegiatan || !$jenis || !$user) {
            return null;
        }

        return new Dokumentasi([
            'unit_kerja_id'     => $unitKerja->id,
            'nama_kegiatan_id'  => $kegiatan->id,
            'jenis_dokumen_id'  => $jenis->id,
            'user_id'           => $user->id,
            'judul_kegiatan'    => $row['judul_kegiatan'],
            'bulan'             => $row['bulan'],
            'tahun'             => $row['tahun'],
            'tahun_terbit'      => $row['tahun_terbit'],
        ]);
    }

    // 👇 INI LETAK RULE VALIDASI
    public function rules(): array
    {
        return [
            '*.unit_kerja'       => 'required',
            '*.judul_kegiatan'  => 'required',
            '*.tahun'           => 'required|numeric',
        ];
    }

    // (opsional) pesan error custom
    public function customValidationMessages()
    {
        return [
            '*.unit_kerja.required' => 'Unit kerja wajib diisi',
            '*.judul_kegiatan.required' => 'Judul kegiatan wajib diisi',
            '*.tahun.required' => 'Tahun wajib diisi',
            '*.tahun.numeric' => 'Tahun harus berupa angka',
        ];
    }
}
