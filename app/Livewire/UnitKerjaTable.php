<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\UnitKerja;

class UnitKerjaTable extends Component
{
    use WithPagination;

    public string $search = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'page'   => ['except' => 1],
    ];
    protected $paginationTheme = 'tailwind';

    /**
     * Reset halaman saat search berubah
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Render data Unit Kerja
     */
    public function render()
    {
        $unit_kerja = UnitKerja::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('nama', 'like', '%' . $this->search . '%')
                      ->orWhere('kode_org', 'like', '%' . $this->search . '%')
                      ->orWhere('id_org', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('kode_org', 'asc')
            ->paginate(5);

        return view('livewire.unit-kerja-table', compact('unit_kerja'));
    }

    /**
     * Reset filter pencarian
     */
    public function resetFilter()
    {
        $this->reset('search');
        $this->resetPage();
    }
}
