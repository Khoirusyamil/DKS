<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use App\Services\AktivitasService;
use App\Models\Aktivitas;
use Illuminate\Http\Request;

class KelolaDokumentasiController extends Controller
{
    public function index()
    {
        return view('user.dokumentasi.index');
    }

    public function store(Request $request)
    {
        try{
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
        return redirect()->back();

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $dokumentasi = Dokumentasi::where('id', $id)
                                    ->where('user_id', auth()->id()) 
                                    ->firstOrFail();

        $unitKerja    = UnitKerja::all();
        $namaKegiatan = NamaKegiatan::all();
        $jenisDokumen = JenisDokumen::all();

        return view('user.dokumentasi.edit', compact('dokumentasi', 'unitKerja', 'namaKegiatan', 'jenisDokumen'));
    }

    public function update(Request $request, $id)
    {
        try{
        $request->validate([
            'unit_kerja_id'    => 'nullable|exists:unit_kerja,id',
            'nama_kegiatan_id' => 'required|exists:nama_kegiatan,id',
            'periode_kegiatan' => 'required|date_format:Y-m',
            'judul_kegiatan'   => 'required',
            'tahun_terbit'     => 'required|date_format:Y',
            'file'             => 'nullable|file|mimes:pdf,doc,docx',
            'jenis_dokumen_id' => 'required|exists:jenis_dokumen,id',
        ]);

        $dokumentasi = Dokumentasi::where('id', $id)
                                    ->where('user_id', auth()->id()) 
                                    ->firstOrFail();

        [$tahun, $bulan] = explode('-', $request->periode_kegiatan);

        $dokumentasi->unit_kerja_id    = $request->unit_kerja_id;
        $dokumentasi->nama_kegiatan_id = $request->nama_kegiatan_id;
        $dokumentasi->judul_kegiatan   = $request->judul_kegiatan;
        $dokumentasi->bulan            = $bulan;
        $dokumentasi->tahun            = $tahun;
        $dokumentasi->tahun_terbit     = $request->tahun_terbit;
        $dokumentasi->jenis_dokumen_id = $request->jenis_dokumen_id;

        if ($request->hasFile('file')) {
            $fileName = time() . '-' . $request->file->getClientOriginalName();
            $request->file('file')->storeAs('dokumentasi', $fileName, 'private');

            if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
                \Storage::disk('private')->delete('dokumentasi/'.$dokumentasi->file);
            }

            $dokumentasi->file = $fileName;
        }

        $dokumentasi->save();

    AktivitasService::create(
        "Mengupdate Data Dokumentasi Berjudul {$dokumentasi->judul_kegiatan}"
    );

        toast_info('Dokumentasi berhasil diperbarui');
        return redirect()->route('user.dokumentasi');

        } catch (\Throwable $e) {
            report($e);
            toast_error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        $dokumentasi = Dokumentasi::where('id', $id)
                                    ->where('user_id', auth()->id()) 
                                    ->firstOrFail();

        if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
            \Storage::disk('private')->delete('dokumentasi/'.$dokumentasi->file);
        }

        $judul = $dokumentasi->judul_kegiatan;
        $dokumentasi->delete();

        // ✅ Catat aktivitas
        AktivitasService::create(
            "Menghapus Data Dokumentasi Berjudul {$judul}"
        );

        toast_error('Dokumentasi berhasil dihapus');
        return redirect()->route('user.dokumentasi');
    }

    public function view($id)
    {
        $dokumentasi = Dokumentasi::where('id', $id)
                                ->where('user_id', auth()->id())
                                ->firstOrFail();

        if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
            $path = \Storage::disk('private')->path('dokumentasi/'.$dokumentasi->file);
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            $mimeTypes = [
                'pdf'  => 'application/pdf',
                'doc'  => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ];

            $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';

            return response()->file($path, [
                'Content-Type' => $contentType
            ]);
        }

        return abort(404, 'File tidak ditemukan');
    }

    public function download($id)
    {
        $dokumentasi = Dokumentasi::where('id', $id)
                                ->where('user_id', auth()->id())
                                ->firstOrFail();

        if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
            return response()->download(
                \Storage::disk('private')->path('dokumentasi/'.$dokumentasi->file)
            );
        }

        return abort(404, 'File tidak ditemukan');
    }
}
