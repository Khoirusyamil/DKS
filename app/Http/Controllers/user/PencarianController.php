<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use Illuminate\Http\Request;

class PencarianController extends Controller
{
    public function index()
    {
        return view('user.pencarian.index');
    }

    public function view($id)
    {
        $dokumentasi = Dokumentasi::findOrFail($id);

        if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
            $path = \Storage::disk('private')->path('dokumentasi/'.$dokumentasi->file);
            $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            // Tentukan content type berdasarkan ekstensi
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
        $dokumentasi = Dokumentasi::findOrFail($id);

        if ($dokumentasi->file && \Storage::disk('private')->exists('dokumentasi/'.$dokumentasi->file)) {
            return response()->download(
                \Storage::disk('private')->path('dokumentasi/'.$dokumentasi->file)
            );
        }

        return abort(404, 'File tidak ditemukan');
    }
}
