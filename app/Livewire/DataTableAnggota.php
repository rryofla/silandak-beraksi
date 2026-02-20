<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Anggota;
use Illuminate\Database\Eloquent\Builder;

class DataTableAnggota extends Component
{
    use WithPagination;

    // PENTING: Agar pagination sesuai tampilan Tailwind
    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $filter = 'nama';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilter()
    {
        $this->resetPage();
    }

    public function doSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        // 1. Ambil Query Dasar
        $query = Anggota::query()
            ->with(['keluarga.desa', 'keluarga.kecamatan']); // Eager load

        // 2. Terapkan Filter
        if (!empty($this->search)) {
            $term = '%' . $this->search . '%';

            if ($this->filter == 'nama') {
                // Cari Nama Anggota langsung
                $query->where('nama', 'like', $term);
            } elseif ($this->filter == 'alamat') {
                // Cari Alamat lewat relasi Keluarga
                $query->whereHas('keluarga', function (Builder $q) use ($term) {
                    $q->where('alamat', 'like', $term);
                });
            } elseif ($this->filter == 'kk') {
                // Cari No KK lewat relasi Keluarga
                $query->whereHas('keluarga', function (Builder $q) use ($term) {
                    $q->where('kk', 'like', $term);
                });
            }
        }

        // 3. Return View
        return view('livewire.data-table-anggota', [
            'anggota' => $query->latest()->paginate(10)
        ]);
    }
}