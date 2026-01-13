<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DokumentasiExport;
use App\Imports\DokumentasiImport;

class DokumentasiImportExport extends Component
{
    use WithFileUploads;

    public $file;

    public function import()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        Excel::import(new DokumentasiImport, $this->file);

        session()->flash('success', 'Berhasil mengimport data!');
    }

    public function export()
    {
        return Excel::download(new DokumentasiExport, 'dokumentasi.xlsx');
    }

    public function render()
    {
        return view('livewire.dokumentasi-import-export');
    }
}
