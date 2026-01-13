<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\NamaKegiatan;

class NamaKegiatanTable extends Component
{
    use WithPagination;

    public string $search = '';

    protected $updatesQueryString = ['search'];
    protected $paginationTheme = 'tailwind';
    protected $refresh = 5;

    /**
     * Reset halaman saat search berubah
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Render data 
     */
    public function render()
    {
        $query = NamaKegiatan::query();

        // Filter pencarian berdasarkan nama
        if ($this->search) {
            $query->where('nama', 'like', '%' . $this->search . '%');
        }

        $nama_kegiatan = $query->orderBy('nama', 'asc')->paginate(5);

        return view('livewire.nama-kegiatan-table', compact('nama_kegiatan'));
    }

    /**
     * Reset filter pencarian
     */
    public function resetFilter()
    {
        $this->search = '';
    }
}
