<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Services\AktivitasService;
use App\Models\Aktivitas;
use App\Models\JenisDokumen;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use Illuminate\Http\Request;

class FileController extends Controller
{
    /**
     * (OPSIONAL)
     * Jika ingin halaman upload terpisah
     */
    public function index()
    {
        return view('file', [
            'jenisDokumen' => JenisDokumen::all(),
            'unitKerja'    => UnitKerja::all(),
            'namaKegiatan' => NamaKegiatan::all(),
        ]);
    }

    /**
     * Upload file dokumentasi (dipakai oleh MODAL)
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_kerja_id'    => 'nullable|exists:unit_kerja,id',
            'nama_kegiatan_id' => 'required|exists:nama_kegiatan,id',
            'periode_kegiatan' => 'required|date_format:Y-m',
            'judul_kegiatan'   => 'required',
            'tahun_terbit'     => 'required|date_format:Y',
            'file'             => 'nullable|file|mimes:pdf,doc,docx',
            'jenis_dokumen_id' => 'required|exists:jenis_dokumen,id',
        ]);

        [$tahun, $bulan] = explode('-', $request->periode_kegiatan);

        if ($request->hasFile('file')) {
            $fileName = time() . '-' . $request->file->getClientOriginalName();
            $request->file('file')->storeAs('dokumentasi', $fileName, 'private');
        } else {
            $fileName = null;
        }

        $dokumentasi = Dokumentasi::create([
            'unit_kerja_id'    => $request->unit_kerja_id,
            'nama_kegiatan_id' => $request->nama_kegiatan_id,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'judul_kegiatan'   => $request->judul_kegiatan,
            'tahun_terbit'     => $request->tahun_terbit,
            'file'             => $fileName,
            'jenis_dokumen_id' => $request->jenis_dokumen_id,
            'user_id'          => auth()->id(), 
        ]);

    AktivitasService::create(
        "Menambahkan Data Dokumentasi Berjudul {$dokumentasi->judul_kegiatan}"
    );

        toast_success('Dokumentasi berhasil ditambahkan');
        return redirect()->back()->with('success', 'File dokumentasi berhasil diunggah.');
    }
}
