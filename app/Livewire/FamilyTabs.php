<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Keluarga;

class FamilyTabs extends Component
{
    public $activeTab = 'detail-keluarga';
    public $keluargaId;
    public $familyDetail;
    public $familyMembers;
    public $assistance;
    public $documents;
    public $history;
    public $location;
    public $latitude;
    public $longitude;

    protected $listeners = [
        'dataUpdated' => '$refresh'
    ];

    public function setActiveTab($tabId)
    {
        $this->activeTab = $tabId;
        
        // Load data berdasarkan tab yang aktif
        $this->loadTabData();
    }

    public function loadTabData()
    {
        switch ($this->activeTab) {
            case 'detail-keluarga':
                $this->loadFamilyDetail();
                break;
            case 'anggota-keluarga':
                $this->loadFamilyMembers();
                break;
            case 'bantuan':
                $this->loadAssistance();
                break;
            case 'dokumen':
                $this->loadDocuments();
                break;
            case 'riwayat-perubahan':
                $this->loadHistory();
                break;
            case 'lokasi-keluarga':
                $this->loadLocation();
                break;
        }
    }

    private function loadFamilyDetail()
    {
        $data = Keluarga::with(['desa', 'kecamatan'])->find($this->keluargaId);
        //dd($data);
        $this->familyDetail = $data;
        
        //dd($data);
        
        
    }

    private function loadFamilyMembers()
    {
        // Load data anggota keluarga
        $data = Keluarga::with('anggota')->find($this->keluargaId);
        $this->familyMembers = $data;
    }

    private function loadAssistance()
    {
       
        $data  = Keluarga::find($this->keluargaId);
        $this->assistance = $data;

    }

    private function loadDocuments()
    {
        // Load data dokumen
        $data = Keluarga::with(['files'])->find($this->keluargaId);
        $this->documents = $data;
    }

    private function loadHistory()
    {
        // Load data riwayat perubahan
        $referenceModels = [
            'jumlah_anggota_id' => \App\Models\JumlahAnggota::class,
            'bangunan_id' => \App\Models\Bangunan::class,
            'luas_bangunan_id' => \App\Models\LuasBangunan::class,
            'atap_id' => \App\Models\Atap::class,
            'lantai_id' => \App\Models\Lantai::class,
            'dinding_id' => \App\Models\Dinding::class,
            'pakaian_id' => \App\Models\Pakaian::class,
            'makan_daging_id' => \App\Models\MakanDaging::class,
            'makan_id' => \App\Models\Makan::class,
            'transportasi_id' => \App\Models\Transportasi::class,
            'obat_id' => \App\Models\BiayaObat::class,
            'biaya_sekolah_id' => \App\Models\BiayaSekolah::class,
            'sumber_air_id' => \App\Models\SumberAir::class,
            'sanitasi_bab_id' => \App\Models\SanitasiBab::class,
            'sumber_penerangan_id' => \App\Models\SumberPenerangan::class,
            'energi_memasak_id' => \App\Models\EnergiMemasak::class,
            'pendidikan_id' => \App\Models\Pendidikan::class,
            'pekerjaan_id' => \App\Models\Pekerjaan::class,
            'penghasilan_id' => \App\Models\Penghasilan::class,
            'aset_bisa_dijual_id' => \App\Models\AsetBisaDijual::class,
        ];

         $friendlyNames = [
        'jumlah_anggota_id' => 'Jumlah Anggota Bekerja',
        'bangunan_id' => 'Bangunan',
        'luas_bangunan_id' => 'Luas Bangunan',
        'atap_id' => 'Atap',
        'lantai_id' => 'Lantai',
        'dinding_id' => 'Dinding',
        'pakaian_id' => 'Pakaian',
        'makan_daging_id' => 'Makan Daging',
        'makan_id' => 'Makan',
        'transportasi_id' => 'Transportasi',
        'obat_id' => 'Biaya Obat',
        'biaya_sekolah_id' => 'Biaya Sekolah',
        'sumber_air_id' => 'Sumber Air',
        'sanitasi_bab_id' => 'Sanitasi BAB',
        'sumber_penerangan_id' => 'Sumber Penerangan',
        'energi_memasak_id' => 'Energi Memasak',
        'pendidikan_id' => 'Pendidikan',
        'pekerjaan_id' => 'Pekerjaan',
        'penghasilan_id' => 'Penghasilan',
        'aset_bisa_dijual_id' => 'Aset Bisa Dijual',
        
    ];

    $friendlyNamesBantuan = [
        'p_pkh' => 'PKH',
        'p_pbnt' => 'PBNT',
        'p_pbi_apbn' => 'PBI APBN',
        'p_pbi_apbd' => 'PBI_APBD',
        'p_blt'=>'BLT',
        'p_disabilitas' => 'DISABILITAS',
        'p_alatbantudisabilitas' => 'ALAT BANTU DISABILTAS',
        'p_lansia' => 'BANTUAN LANSIA',
        'p_anakterlantar' =>' BANTUAN ANAK TERLANTAR',
        'p_gepeng' =>' BANTUANG GEPENG',
        'p_rtlh'=>'BANTUAN RTLH',
        'p_kemiskinan_ekstrim'=>'KEMISKINAN EKSTRIM',
        'p_inflansi'=>'BANTAUN INFLASI',
        'rt' => 'RT',
        'rw' => 'RW',
    ];
 

      $pendingChanges = [];
      $keluarga = Keluarga::with('pendingChanges')->find($this->keluargaId);
foreach ($keluarga->pendingChanges as $change) {
    $fieldName = $change->field_name;
    
    // Use friendlyNamesBantuan if available, otherwise use friendlyNames
    $friendlyName = isset($friendlyNamesBantuan[$fieldName]) 
        ? $friendlyNamesBantuan[$fieldName] 
        : ($friendlyNames[$fieldName] ?? $fieldName);
    
    // Get old and new values
    if($change->action == "update") {
        if (array_key_exists($fieldName, $friendlyNamesBantuan)) {
            // For bantuan fields, use raw values
            //jika bantuan field bukan rt rw 
            if($fieldName != 'rt' && $fieldName != 'rw') {
                $oldValue = $change->old_value == 1 ? 'Ya' : 'Tidak';
               $newValue = $change->new_value == 1 ? 'Ya' : 'Tidak';
            } else {
                $oldValue = $change->old_value;
                $newValue = $change->new_value;
            }
            //$oldValue = $change->old_value == 1 ? 'Ya' : 'Tidak';
            //$newValue = $change->new_value == 1 ? 'Ya' : 'Tidak';
        } else {
            // For reference fields, look up model values untuk kolom bukan rt rw 
            $modelClass = $referenceModels[$fieldName];
            $oldModel = $modelClass::find($change->old_value);
            $newModel = $modelClass::find($change->new_value);
            $oldValue = $oldModel ? $oldModel->value : $change->old_value;
            $newValue = $newModel ? $newModel->value : $change->new_value;
        }
    } else {
        $oldValue = $change->old_value;
        $newValue = $change->new_value;
    }
    
    $pendingChanges[] = [
        'action' => $change->action,
        'field' => $friendlyName,
        'old_value' => $oldValue,
        'new_value' => $newValue,
        'status' => $change->status,
        'created_at' => $change->created_at,
        'updated_at' => $change->updated_at,
    ];

    $this->history = $pendingChanges;
    }
}

    protected function loadLocation()
{
    $keluarga = Keluarga::find($this->keluargaId);
    
    if ($keluarga && $keluarga->latitude && $keluarga->longitude) {
        $this->latitude = $keluarga->latitude;
        $this->longitude = $keluarga->longitude;
    } else {
        $this->latitude = -3.4514;  // Default Tanah Bumbu coordinates
        $this->longitude = 115.6666;
    }

    $this->dispatch('reinitializeMap');
}

    // Fungsi load data lainnya...

    public function mount($keluargaId)
    {
        $this->keluargaId = $keluargaId;
        // Load data awal saat komponen dimuat
        $this->loadTabData();
    }

    public function render()
    {
        return view('livewire.family-tabs');
    }
}