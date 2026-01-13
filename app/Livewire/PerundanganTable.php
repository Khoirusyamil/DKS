<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Perundangan;

class PerundanganTable extends Component
{
    use WithPagination;

    public string $search = '';
    public ?string $monthFrom = null; // format: YYYY-MM
    public ?string $monthTo = null;

    protected $updatesQueryString = ['search'];
    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Perundangan::query();

        // filter teks
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('judul_kegiatan', 'like', '%'.$this->search.'%')
                ->orWhere('nama_kegiatan', 'like', '%'.$this->search.'%')
                ->orWhere('pjk_satuan_kerja', 'like', '%'.$this->search.'%')
                ->orWhere('terbit', 'like', '%'.$this->search.'%');
            });
        }

        // filter bulan-tahun
        if ($this->monthFrom && $this->monthTo) {
            $from = explode('-', $this->monthFrom); // [tahun, bulan]
            $to   = explode('-', $this->monthTo);

            $query->where(function ($q) use ($from, $to) {
                $q->where(function ($q) use ($from) {
                    $q->where('tahun', '>', $from[0])
                      ->orWhere(function ($q) use ($from) {
                          $q->where('tahun', $from[0])
                            ->where('bulan', '>=', $from[1]);
                      });
                })->where(function ($q) use ($to) {
                    $q->where('tahun', '<', $to[0])
                      ->orWhere(function ($q) use ($to) {
                          $q->where('tahun', $to[0])
                            ->where('bulan', '<=', $to[1]);
                      });
                });
            });
        } elseif ($this->monthFrom) {
            $from = explode('-', $this->monthFrom);
            $query->where(function ($q) use ($from) {
                $q->where('tahun', '>', $from[0])
                  ->orWhere(function ($q) use ($from) {
                      $q->where('tahun', $from[0])
                        ->where('bulan', '>=', $from[1]);
                  });
            });
        } elseif ($this->monthTo) {
            $to = explode('-', $this->monthTo);
            $query->where(function ($q) use ($to) {
                $q->where('tahun', '<', $to[0])
                  ->orWhere(function ($q) use ($to) {
                      $q->where('tahun', $to[0])
                        ->where('bulan', '<=', $to[1]);
                  });
            });
        }

        $perundangan = $query->orderBy('tahun', 'desc')
                         ->orderBy('bulan', 'desc')
                         ->paginate(5);

        return view('livewire.perundangan-table', compact('perundangan'));
    }

    public function resetFilter()
    {
        $this->monthFrom = '';
        $this->monthTo = '';
        $this->search = '';
    }
}
