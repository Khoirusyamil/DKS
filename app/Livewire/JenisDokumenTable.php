<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\JenisDokumen;

class JenisDokumenTable extends Component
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
        $query = JenisDokumen::query();

        // Filter pencarian berdasarkan nama
        if ($this->search) {
            $query->where('nama', 'like', '%' . $this->search . '%');
        }

        $jenis_dokumen = $query->orderBy('nama', 'asc')->paginate(5);

        return view('livewire.jenis-dokumen-table', compact('jenis_dokumen'));
    }

    /**
     * Reset filter pencarian
     */
    public function resetFilter()
    {
        $this->search = '';
    }
}
