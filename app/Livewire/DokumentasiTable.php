<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DokumentasiImport;
use App\Exports\DokumentasiExport;

class DokumentasiTable extends Component
{
    use WithPagination, WithFileUploads;

    public string $search = '';
    public ?string $monthFrom = null; // YYYY-MM
    public ?string $monthTo   = null;

    /** IMPORT */
    public $excelFile;
    public bool $isImporting = false;

    protected $paginationTheme = 'tailwind';
    protected $queryString = ['search'];

    /* =========================
        LIFECYCLE
    ========================== */

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /* =========================
        QUERY UTAMA (REUSABLE)
        👉 dipakai render & export
    ========================== */

    private function baseQuery()
    {
        $query = Dokumentasi::with([
            'unitKerja',
            'namaKegiatan',
            'jenisDokumen',
            'users',
        ]);

        /** SEARCH */
        if ($this->search) {
            $query->where(function ($q) {
                $q->whereHas('unitKerja', fn ($uq) =>
                        $uq->where('nama', 'like', "%{$this->search}%")
                    )
                    ->orWhereHas('namaKegiatan', fn ($nk) =>
                        $nk->where('nama', 'like', "%{$this->search}%")
                    )
                    ->orWhereHas('jenisDokumen', fn ($jd) =>
                        $jd->where('nama', 'like', "%{$this->search}%")
                    )
                    ->orWhereHas('users', fn ($u) =>
                        $u->where('name', 'like', "%{$this->search}%")
                    )
                    ->orWhere('judul_kegiatan', 'like', "%{$this->search}%")
                    ->orWhere('tahun_terbit', 'like', "%{$this->search}%");
            });
        }

        /** FILTER BULAN */
        if ($this->monthFrom && $this->monthTo) {
            [$fromYear, $fromMonth] = explode('-', $this->monthFrom);
            [$toYear, $toMonth]     = explode('-', $this->monthTo);

            $query->where(function ($q) use ($fromYear, $fromMonth, $toYear, $toMonth) {
                $q->where(function ($q) use ($fromYear, $fromMonth) {
                    $q->where('tahun', '>', $fromYear)
                      ->orWhere(fn ($q) =>
                          $q->where('tahun', $fromYear)
                            ->where('bulan', '>=', $fromMonth)
                      );
                })
                ->where(function ($q) use ($toYear, $toMonth) {
                    $q->where('tahun', '<', $toYear)
                      ->orWhere(fn ($q) =>
                          $q->where('tahun', $toYear)
                            ->where('bulan', '<=', $toMonth)
                      );
                });
            });
        }

        return $query;
    }

    /* =========================
        RENDER
    ========================== */

    public function render()
    {
        return view('livewire.dokumentasi-table', [
            'dokumentasi'   => $this->baseQuery()
                                    ->orderBy('tahun', 'desc')
                                    ->orderBy('bulan', 'desc')
                                    ->paginate(5),

            'unitKerja'     => UnitKerja::orderBy('nama')->get(),
            'namaKegiatan' => NamaKegiatan::orderBy('nama')->get(),
            'jenisDokumen' => JenisDokumen::orderBy('nama')->get(),
            'users'         => collect([auth()->user()]),
        ]);
    }

    /* =========================
        FILTER
    ========================== */

    public function resetFilter()
    {
        $this->reset(['search', 'monthFrom', 'monthTo']);
        $this->resetPage();
    }

    /* =========================
        IMPORT EXCEL
    ========================== */

    protected function rules()
    {
        return [
            'excelFile' => 'required|file|mimes:xlsx,xls,csv|max:10240',
        ];
    }

    public function updatedExcelFile()
    {
        if ($this->isImporting) return;

        $this->validateOnly('excelFile');
        $this->import(); // auto import
    }

    public function import()
    {
        if (!$this->excelFile || $this->isImporting) return;

        $this->isImporting = true;
        $this->validate();

        try {
            Excel::import(new DokumentasiImport(), $this->excelFile);

            $this->reset(['excelFile']);
            $this->resetPage();
            $this->resetErrorBag();

            session()->flash('messages', [[
                'type' => 'success',
                'text' => 'Import Excel berhasil'
            ]]);

        } catch (\Throwable $e) {
            \Log::error($e);

            session()->flash('messages', [[
                'type' => 'error',
                'text' => 'Import gagal, periksa format dan data Excel'
            ]]);
        } finally {
            $this->isImporting = false;
        }
    }

    /* =========================
        EXPORT EXCEL
    ========================== */

    public function export()
    {
        $data = $this->baseQuery()
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        return Excel::download(
            new DokumentasiExport($data),
            'dokumentasi.xlsx'
        );
    }
}
