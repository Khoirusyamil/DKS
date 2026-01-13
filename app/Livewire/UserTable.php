<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\UnitKerja;

class UserTable extends Component
{
    use WithPagination;

    public string $search = '';

    protected $updatesQueryString = ['search'];
    protected $paginationTheme = 'tailwind';
    protected $refresh = 5;

    /**
     * Reset halaman ketika search berubah
     */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    /**
     * Render data users
     */
    public function render()
    {
        $query = User::with('unitKerja'); // eager load relasi UnitKerja

        // 🔍 Filter pencarian berdasarkan fullname, email, atau role
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%')
                  ->orWhere('role', 'like', '%' . $this->search . '%')
                  ->orWhereHas('unitKerja', function ($uq) {
                      $uq->where('nama', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $users = $query->orderBy('name', 'asc')->paginate(5);

        $unitKerja = UnitKerja::orderBy('nama')->get();

        return view('livewire.user-table', compact('users', 'unitKerja'));
    }

    /**
     * Reset pencarian
     */
    public function resetFilter()
    {
        $this->search = '';
    }
}
