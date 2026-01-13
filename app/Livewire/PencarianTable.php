<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Dokumentasi;
use App\Models\UnitKerja;
use App\Models\NamaKegiatan;
use App\Models\JenisDokumen;
use App\Models\User;

class PencarianTable extends Component
{
    use WithPagination;

    public string $search = '';
    public ?string $monthFrom = null; // format: YYYY-MM
    public ?string $monthTo = null;

    protected $updatesQueryString = ['search'];
    protected $paginationTheme = 'tailwind';
    protected $refresh = 5;

    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function render()
    {
        $query = Dokumentasi::with('unitKerja', 'namaKegiatan', 'jenisDokumen', 'users');

        // filter teks
        if ($this->search) {
            $query->where(function ($q) {
                $q->WhereHas('unitKerja', function ($uq) {
                    $uq->where('nama', 'like', '%' . $this->search . '%');
                })

                ->orWhereHas('namaKegiatan', function ($nk) {
                    $nk->where('nama', 'like', '%' . $this->search . '%');
                })

                ->orwhere('judul_kegiatan', 'like', '%'.$this->search.'%')
                ->orWhere('tahun_terbit', 'like', '%'.$this->search.'%')

                ->orWhereHas('jenisDokumen', function ($jd) {
                    $jd->where('nama', 'like', '%' . $this->search . '%');
                })

                ->orWhereHas('users', function ($u) {
                    $u->where('name', 'like', '%' . $this->search . '%');
                        // ->orWhere('email', 'like', '%' . $this->search . '%');
                });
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

        $dokumentasi = $query->orderBy('tahun', 'desc')
                         ->orderBy('bulan', 'desc')
                         ->paginate(10);

        $unitKerja = UnitKerja::orderBy('nama')->get();
        $namaKegiatan = NamaKegiatan::orderBy('nama')->get();
        $jenisDokumen = JenisDokumen::orderBy('nama')->get();
        $users = User::orderBy('name')->get();

        return view('livewire.pencarian-table', compact(
            'dokumentasi',
            'unitKerja',
            'namaKegiatan',
            'jenisDokumen',
            'users'
        ));
    }

    public function resetFilter()
    {
        $this->reset([
            'search',
            'monthFrom',
            'monthTo',
        ]);
    }
}
