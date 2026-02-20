<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class DataTable extends Component
{
    use WithPagination;

    public $search = '';
    public $filter = 'nama'; // Default filter
    public $kecamatanId = '';
    public $desaId = '';
    public $perPage = 25;
    public $searchTerm = ''; // New property to store the actual search term
    public $model;
    
    public function mount($model)
    {
        $this->model = $model;
    }

    public function doSearch()
    {
        $this->searchTerm = $this->search;
        $this->resetPage();
    }

    public function render()
    {
        $modelClass = app($this->model);
        $query = $modelClass::query()
            ->with(['kepalaKeluarga', 'kecamatan', 'desa', 'anggota']);

        // Apply user level restrictions
        if (auth()->user()->level != 'admin') {
            $query->where('desa_id', auth()->user()->desa_id);
        }

        // Apply filters using searchTerm instead of search
        if ($this->searchTerm) {
            if ($this->filter === 'nama') {
                $query->whereHas('kepalaKeluarga', function($q) {
                    $q->where('nama', 'like', '%' . $this->searchTerm . '%');
                });
            } elseif ($this->filter === 'alamat') {
                $query->where('alamat', 'like', '%' . $this->searchTerm . '%');
            } elseif ($this->filter === 'kk') {
                $query->where('kk', 'like', '%' . $this->searchTerm . '%');
            }
        }

        // Apply kecamatan filter
        if ($this->kecamatanId) {
            $query->where('kecamatan_id', $this->kecamatanId);
        }

        // Apply desa filter
        if ($this->desaId) {
            $query->where('desa_id', $this->desaId);
        }

        $records = $query->paginate($this->perPage);

        return view('livewire.data-table', [
            'keluargas' => $records
        ]);
    }
}