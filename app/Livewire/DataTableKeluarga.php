<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Keluarga;
use Illuminate\Database\Eloquent\Builder;

class DataTableKeluarga extends Component
{
    use WithPagination;

    // PENTING: Agar pagination sesuai tampilan Tailwind
    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $filter = 'nama'; // Default filter

    // Hook: Reset halaman ke 1 setiap kali search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Hook: Reset halaman ke 1 setiap kali filter berubah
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
        $query = Keluarga::query()
            ->with(['kepalaKeluarga', 'desa', 'kecamatan']); // Eager load biar cepat

        // 2. Terapkan Filter Pencarian
        if (!empty($this->search)) {
            $term = '%' . $this->search . '%';

            if ($this->filter == 'nama') {
                // Cari berdasarkan Nama Kepala Keluarga
                $query->whereHas('kepalaKeluarga', function (Builder $q) use ($term) {
                    $q->where('nama', 'like', $term);
                });
            } elseif ($this->filter == 'alamat') {
                // Cari berdasarkan Alamat
                $query->where('alamat', 'like', $term);
            } elseif ($this->filter == 'kk') {
                // Cari berdasarkan Nomor KK
                $query->where('kk', 'like', $term);
            } else {
                // Opsional: Jika filter tidak dipilih, cari di semua (All in one search)
                $query->where('kk', 'like', $term)
                      ->orWhere('alamat', 'like', $term)
                      ->orWhereHas('kepalaKeluarga', function ($q) use ($term) {
                          $q->where('nama', 'like', $term);
                      });
            }
        }

        // 3. Return View
        return view('livewire.data-table-keluarga', [
            'keluargas' => $query->latest()->paginate(10)
        ]);
    }
}