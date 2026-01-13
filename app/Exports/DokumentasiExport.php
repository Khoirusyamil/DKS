<?php

namespace App\Exports;

use App\Models\Dokumentasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class DokumentasiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Unit Kerja',
            'Nama Kegiatan',
            'Bulan',
            'Tahun',
            'Judul Kegiatan',
            'Tahun Terbit',
            'Jenis Dokumen',
            'Pengguna',
            'File (Link)', // ✅ TAMBAH
            'Created At',
        ];
    }

    public function map($row): array
    {
        return [
            $row->unitKerja->nama ?? '-',
            $row->namaKegiatan->nama ?? '-',
            $row->bulan,
            $row->tahun,
            $row->judul_kegiatan,
            $row->tahun_terbit,
            $row->jenisDokumen->nama ?? '-',
            $row->users->name ?? '-',

            // 📄 LINK DOWNLOAD
            $row->file
                ? '=HYPERLINK("' . route('admin.dokumentasi.download', $row->id) . '","📄 Unduh")'
                : '-',

            $row->created_at?->format('Y-m-d'),
        ];
    }
}
