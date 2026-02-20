<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluarga;
use App\Models\Kecamatan;
use App\Models\Desa;
use DB;

class LaporanController extends Controller
{

    protected $modelMapping = [
    'jumlahanggota' => ['model' => \App\Models\JumlahAnggota::class, 'column' => 'jumlah_anggota_id','title'=>'JUMLAH ANGGOTA KELUARGA BEKERJA'],
    'stabangunan' => ['model' => \App\Models\Bangunan::class, 'column' => 'bangunan_id','title'=>'STATUS KEPEMILIKAN RUMAH'],
    'luasbangunan' => ['model' => \App\Models\Bangunan::class, 'column' => 'luas_bangunan_id','title'=>'LUAS BANGUNAN'],
    'lantai' => ['model' => \App\Models\Lantai::class, 'column' => 'lantai_id','title'=>'JENIS LANTAI TEMPAT TINGGAL'],
    'dinding'=> ['model' => \App\Models\Dinding::class, 'column' => 'dinding_id','DINDING RUMAH'],
    'atap'=> ['model' => \App\Models\Atap::class, 'column' => 'atap_id','title'=>'BAHAN ATAP'],
    'pakaian'=> ['model' => \App\Models\Pakaian::class, 'column' => 'pakaian_id','title'=>'Hanya Mampu Membeli 1 Stel Pakaian Baru Dalam Setahun'],
    'makandaging'=> ['model' => \App\Models\MakanDaging::class, 'column' => 'makan_daging_id','title'=>'Hanya mampu mengkonsumsi daging/ayam/susu'],
    'makan'=> ['model' => \App\Models\Makan::class, 'column' => 'makan_id','title'=>'Hanya sanggup makan dalam satu hari sebanyak'],
    'obat'=> ['model' => \App\Models\BiayaObat::class, 'column' => 'obat_id','title'=>'Kemampuan Membayar biaya pengobatan di puskesmas/ poliklinik'],
    'biayasekolah'=> ['model' => \App\Models\BiayaSekolah::class, 'column' => 'biaya_sekolah_id','title'=>'Mempunyai kemampuan hanya menyekolahkan anaknya sampai jenjang pendidikan'],
    'sumberair'=> ['model' => \App\Models\SumberAir::class, 'column' => 'sumber_air_id','title'=>'Sumber Air Minum'],
    'sanitasibab'=> ['model' => \App\Models\SanitasiBab::class, 'column' => 'sanitasi_bab_id','title'=>'Fasilitas Buang Air Besar'],
    'sumberpenerangan'=> ['model' => \App\Models\SumberPenerangan::class, 'column' => 'sumber_penerangan_id','title'=>'Sumber penerangan rumah tangga'],
    'enegimemasak'=> ['model' => \App\Models\EnergiMemasak::class, 'column' => 'energi_memasak_id','title'=>'Bahan bakar untuk memasak sehari-hari'],
    'pendidikan'=> ['model' => \App\Models\Pendidikan::class, 'column' => 'pendidikan_id','title'=>'pendidikan Kepala Keluarga'],
    'pekerjaan'=> ['model' => \App\Models\Pekerjaan::class, 'column' => 'pekerjaan_id','title'=>'Pekerjaan Kepala Keluarga'],
    'penghasilan'=> ['model' => \App\Models\Penghasilan::class, 'column' => 'penghasilan_id','title'=>'Penghasilan Kepala Keluarga per bulan'],
    'asetbisadijual'=>['model' => \App\Models\AsetBisaDijual::class, 'column' => 'aset_bisa_dijual_id','title'=>'Aset Bisa Dijual dengan Cepat'],
    'transportasi'=>['model' => \App\Models\Transportasi::class, 'column' => 'transportasi_id','title'=>'transportasi'],
];


public function RekapKeluargaByKatagoriKabupaten() {
    //jika bukan admin kabupaten maka hanya bisa melihat data kecamatan yang bersangkutan
    if (auth()->user()->level != 'admin') {
        $kecamatans = Kecamatan::with(['keluarga' => function ($query) {
        $query->where('kecamatan_id', auth()->user()->kecamatan_id)
        ->where('desa_id', auth()->user()->desa_id)
        ->whereNull('deleted_at'); // Assuming soft deletes are handled
    }])->where('id',auth()->user()->kecamatan_id)->get();
        
    } else {
        $kecamatans = Kecamatan::with(['keluarga' => function ($query) {
        $query->whereNull('deleted_at'); // Assuming soft deletes are handled
    }])->get();
    }

    // Define classification labels
    $classifications = [
        'sangat miskin',
        'miskin',
        'rentan miskin',
        'menuju kelas menengah',
    ];

    // Initialize totals
    $totals = array_fill_keys($classifications, 0);

    // Prepare data for the table
    $data = [];
    foreach ($kecamatans as $kecamatan) {
        $row = [
            'kecamatan' => $kecamatan->nama_kecamatan,
            'kecamatan_id' => $kecamatan->id,   
        ];
        foreach ($classifications as $classification) {
            $count = $kecamatan->keluarga->where('classification', $classification)
            //haspending tidak ada 
            ->where('approve',1)
            ->count();
            $row[$classification] = $count;
            // Accumulate totals
            $totals[$classification] += $count;
        }
        $row['total'] = $kecamatan->keluarga->where('approve',1)->count();
        $data[] = $row;
    }

    // Pass data and totals to the view
    return view('laporan.rekap.keluarga-kabupaten', compact('data', 'classifications', 'totals'));
    }


public function RekapKeluargaByKatagoriKecamatan($kecamatan_id) {
    // Get current user
    $user = auth()->user();
    
    // Retrieve the kecamatan by id
    $kecamatan = Kecamatan::with(['desa.keluarga'])->findOrFail($kecamatan_id);

    // Define classification labels
   $classifications = [
        'sangat miskin',
        'miskin',
        'rentan miskin',
        'menuju kelas menengah',
    ];

    // Initialize totals
    $totals = array_fill_keys($classifications, 0);

    // Prepare data for the table
    $data = [];
    
    // Filter desa based on user role
    if($user->level == 'admin') {
        $desas = $kecamatan->desa;
    } else {
        $desas = $kecamatan->desa->where('id', $user->desa_id);
    }
   

    foreach ($desas as $desa) {
        $row = [
            'desa' => $desa->nama_desa,
            'desa_id' => $desa->id,
        ];
        
        foreach ($classifications as $classification) {
            $count = $desa->keluarga->where('classification', $classification)
            ->where('approve',1)
            ->count();
            $row[$classification] = $count;
            $totals[$classification] += $count;
        }
        
        $row['total'] = $desa->keluarga->where('approve',1)->count();
        $data[] = $row;
    }

    return view('laporan.rekap.keluarga-kecamatan', compact('data', 'classifications', 'totals', 'kecamatan'));
}

public function DetailKeluargaByDesaKatagori($desa_id, $classification)
{
    // Retrieve all Keluarga records for the given desa_id
    $keluargas = Keluarga::with('kepalaKeluarga')
    ->where('approve',1)
    ->where('desa_id', $desa_id)->get();

    // Filter the collection based on the classification
    $filteredKeluargas = $keluargas->filter(function ($keluarga) use ($classification) {
        return $keluarga->classification == $classification;
    });

    //get desa dan kecamatan dari keluarga
    $desa = \App\Models\Desa::find($desa_id);
    
    // Return the filtered collection
    return view('laporan.rekap.keluarga-detail-desa', compact('filteredKeluargas', 'classification','desa'));

}


public function RekapKeluargaParameterIndex() {

    return view('laporan.params.rekap-index');

}

public function RekapKeluargaParameterKabupaten($modelName)
{
    if (!isset($this->modelMapping[$modelName])) {
        abort(404, 'Model tidak ditemukan.');
    }

    // Ambil informasi model dari mapping
    $modelInfo = $this->modelMapping[$modelName];
    $modelClass = $modelInfo['model'];
    $referenceColumn = $modelInfo['column']; // Ambil kolom ID secara otomatis

    // Panggil fungsi untuk mendapatkan rekap data
    // NOTE: Jika angka rekap salah, cek function getRekapDataByReferenceWithKecamatan di Model Keluarga
    // Pastikan di Model Keluarga querynya sudah ->where('approve', 1)
    $keluarga = new Keluarga();
    $rekapData = [];
    $rawData = $keluarga->getRekapDataByReferenceWithKecamatan(new $modelClass(), $referenceColumn);
    
    // Ambil data kecamatan
    $kecamatans = \App\Models\Kecamatan::pluck('nama_kecamatan', 'id')->toArray();
    
    foreach ($rawData as $kecamatanName => $data) {
        // Cari ID kecamatan berdasarkan nama
        $kecamatanId = array_search($kecamatanName, $kecamatans);
        $rekapData[$kecamatanName] = array_merge(['id' => $kecamatanId], $data);
    }

    // Ambil nilai referensi, nama kecamatan, dan ID kecamatan
    $referenceValues = $modelClass::pluck('value')->toArray();
    
    // Hitung total untuk setiap kolom referensi
    $totals = [];
    foreach ($referenceValues as $value) {
        $totals[$value] = 0; // Inisialisasi total untuk setiap nilai referensi
    }

    foreach ($rekapData as $kecamatanData) {
        foreach ($referenceValues as $value) {
            $totals[$value] += $kecamatanData[$value] ?? 0; // Akumulasi total
        }
    }
    
    // Kirim data ke view
    return view('laporan.params.rekap-kabupaten', [
        'rekapData' => $rekapData,
        'referenceValues' => $referenceValues,
        'modelName' => $modelName,
        'totals' => $totals,
        'model_title'=>$this->modelMapping[$modelName]['title']
    ]);
}


public function RekapKeluargaParameterKecamatan($modelName, $kecamatanId)
{
   // Validate modelName
    if (!isset($this->modelMapping[$modelName])) {
        abort(404, 'Model tidak ditemukan.');
    }

    // Get model info
    $modelInfo = $this->modelMapping[$modelName];
    $modelClass = $modelInfo['model'];
    $referenceColumn = $modelInfo['column'];

    // Retrieve kecamatan data
    if (!$kecamatan = \App\Models\Kecamatan::find($kecamatanId)) {
        abort(404, 'Kecamatan tidak ditemukan.');
    }
    $kecamatanName = $kecamatan->nama_kecamatan;

    // Retrieve desa data within the selected kecamatan
    // NOTE: Jika angka rekap salah, cek function getRekapDataByReferenceWithDesa di Model Keluarga
    $keluarga = new Keluarga();
    $rekapData = $keluarga->getRekapDataByReferenceWithDesa($modelClass, $referenceColumn, $kecamatanId);

    // Get reference values
    $referenceValues = (new $modelClass())->newQuery()->pluck('value')->toArray();

    // Get desa names within the kecamatan
    $desaNames = \App\Models\Desa::where('kecamatan_id', $kecamatanId)->pluck('nama_desa','id')->toArray();

    // Calculate totals per desa and overall totals
    $desaTotals = [];
    foreach ($desaNames as $desaName) {
        $desaTotals[$desaName] = 0;
    }

    foreach ($rekapData as $desaName => $data) {
        foreach ($referenceValues as $value) {
            $desaTotals[$desaName] += $data[$value] ?? 0;
        }
    }

    // Calculate overall totals for each reference value
    $overallTotals = [];
    foreach ($referenceValues as $value) {
        $overallTotals[$value] = 0;
    }

    foreach ($rekapData as $desaData) {
        foreach ($referenceValues as $value) {
            $overallTotals[$value] += $desaData[$value] ?? 0;
        }
    }

    // Pass data to the view
    return view('laporan.params.rekap-kecamatan', [
        'rekapData' => $rekapData,
        'referenceValues' => $referenceValues,
        'desaNames' => $desaNames,
        'modelName' => $modelName,
        'kecamatanId' => $kecamatanId,
        'desaTotals' => $desaTotals,
        'overallTotals' => $overallTotals,
        'kecamatanName' => $kecamatanName,
        'model_title'=>$this->modelMapping[$modelName]['title']
    ]);
}

public function DetailKeluargaByDesaParam($desa_id, $param, $value)
{
    // Validate desa exists
    $desa = \App\Models\Desa::findOrFail($desa_id);
    
    // PERBAIKAN: Tambahkan filter approve=1 dan check soft delete pada keluarga
    $filteredKeluargas = Keluarga::with(['kepalaKeluarga', $param])
        ->join('pending_changes', function($join) {
            $join->on('keluarga.id', '=', 'pending_changes.model_id')
                ->where('pending_changes.model_type', '=', 'App\Models\Keluarga')
                ->where('pending_changes.status', '=', 'approved');
        })
        ->where('desa_id', $desa_id)
        ->where('keluarga.approve', 1) // FIX: Filter yang sudah disetujui
        ->whereNull('keluarga.deleted_at') // FIX: Filter yang tidak dihapus (SoftDelete)
        ->where($this->modelMapping[$param]['column'], $value)
        ->select('keluarga.*')
        ->get();

    return view('laporan.params.detail-desa', [
        'filteredKeluargas' => $filteredKeluargas,
        'desa' => $desa,
        'param' => $param,
        'value' => $value,
        'total' => $filteredKeluargas->count(),
        'model_title'=>$this->modelMapping[$param]['title']
    ]);
}

//lapoan bantuan kelauarga

public function BantuanKeluargaIndex()
{
    $user = auth()->user();
    $results = [];

    if ($user->level == 'admin') {
        // Admin can see all kecamatan data
        $kecamatans = Kecamatan::all();
    } else {
        // Non-admin users can only see their assigned kecamatan
        $kecamatans = Kecamatan::where('id', $user->kecamatan_id)->get();
    }

    foreach ($kecamatans as $kecamatan) {
        // PERBAIKAN: Tambahkan filter approve pada query dasar
        $query = Keluarga::where('kecamatan_id', $kecamatan->id)->where('approve', 1);
        
        // If user is not admin, also filter by desa_id
        if ($user->level != 'admin') {
            $query->where('desa_id', $user->desa_id);
        }

        $counts = [
            'kecamatan_id' => $kecamatan->id,
            'p_pkh' => (clone $query)->where('p_pkh', 1)->count(),
            'p_pbnt' => (clone $query)->where('p_pbnt', 1)->count(),
            'p_pbi_apbn' => (clone $query)->where('p_pbi_apbn', 1)->count(),
            'p_pbi_apbd' => (clone $query)->where('p_pbi_apbd', 1)->count(),
            'p_blt' => (clone $query)->where('p_blt', 1)->count(),
            'p_lansia' => (clone $query)->where('p_lansia', 1)->count(),
            'p_anakterlantar' => (clone $query)->where('p_anakterlantar', 1)->count(),
            'p_gepeng' => (clone $query)->where('p_gepeng', 1)->count(),
            'p_rtlh' => (clone $query)->where('p_rtlh', 1)->count(),
            'p_kemiskinan_ekstrim' => (clone $query)->where('p_kemiskinan_ekstrim', 1)->count(),
            'p_inflansi' => (clone $query)->where('p_inflansi', 1)->count(),
            'p_disabilitas' => (clone $query)->where('p_disabilitas', 1)->count(),
            'p_alatbantudisabilitas' => (clone $query)->where('p_alatbantudisabilitas', 1)->count(),
        ];

        $results[$kecamatan->nama_kecamatan] = $counts;
    }

    return view('laporan.bantuan.index', [
        'results' => $results,
        'bantuanLabels' => [
            'p_pkh' => 'PKH',
            'p_pbnt' => 'PBNT', 
            'p_pbi_apbn' => 'PBI APBN',
            'p_pbi_apbd' => 'PBI APBD',
            'p_blt' => 'BLT',
            'p_lansia' => 'Lansia',
            'p_anakterlantar' => 'Anak Terlantar', 
            'p_gepeng' => 'Gepeng',
            'p_rtlh' => 'RTLH',
            'p_kemiskinan_ekstrim' => 'Kemiskinan Ekstrim',
            'p_inflansi' => 'Inflansi',
            'p_disabilitas' => 'Disabilitas',
            'p_alatbantudisabilitas' => 'Alat Bantu Disabilitas'
        ]
    ]);
}

public function BantuanKecamatanIndex($kecamatan_id)
{
    $user = auth()->user();
    $kecamatan = Kecamatan::findOrFail($kecamatan_id);
    
    // Filter desas based on user level
    if ($user->level == 'admin') {
        $desas = Desa::where('kecamatan_id', $kecamatan_id)->get();
    } else {
        // Non-admin users can only see their assigned desa
        $desas = Desa::where('kecamatan_id', $kecamatan_id)
                     ->where('id', $user->desa_id)
                     ->get();
    }
    
    $results = [];
    foreach ($desas as $desa) {
        // PERBAIKAN: Tambahkan where('approve', 1) di semua query count
        $counts = [
            'desa_id' => $desa->id,
            'p_pkh' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_pkh', 1)->count(),
            'p_pbnt' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_pbnt', 1)->count(),
            'p_pbi_apbn' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_pbi_apbn', 1)->count(),
            'p_pbi_apbd' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_pbi_apbd', 1)->count(),
            'p_blt' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_blt', 1)->count(),
            'p_lansia' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_lansia', 1)->count(),
            'p_anakterlantar' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_anakterlantar', 1)->count(), 
            'p_gepeng' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_gepeng', 1)->count(),
            'p_rtlh' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_rtlh', 1)->count(),
            'p_kemiskinan_ekstrim' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_kemiskinan_ekstrim', 1)->count(),
            'p_inflansi' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_inflansi', 1)->count(),
            'p_disabilitas' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_disabilitas', 1)->count(),
            'p_alatbantudisabilitas' => Keluarga::where('desa_id', $desa->id)->where('approve', 1)->where('p_alatbantudisabilitas', 1)->count(),
        ];

        $results[$desa->nama_desa] = $counts;
    }

    return view('laporan.bantuan.kecamatan', [
        'kecamatan' => $kecamatan,
        'results' => $results,
        'bantuanLabels' => [
            'p_pkh' => 'PKH',
            'p_pbnt' => 'PBNT',
            'p_pbi_apbn' => 'PBI APBN',
            'p_pbi_apbd' => 'PBI APBD', 
            'p_blt' => 'BLT',
            'p_lansia' => 'Lansia',
            'p_anakterlantar' => 'Anak Terlantar',
            'p_gepeng' => 'Gepeng',
            'p_rtlh' => 'RTLH', 
            'p_kemiskinan_ekstrim' => 'Kemiskinan Ekstrim',
            'p_inflansi' => 'Inflansi',
            'p_disabilitas' => 'Disabilitas',
            'p_alatbantudisabilitas' => 'Alat Bantu Disabilitas'
        ]
    ]);
}

public function BantuanDesa($desa_id, $jenis_bantuan) 
{
    $desa = Desa::findOrFail($desa_id);
    // PERBAIKAN: Tambahkan where('approve', 1)
    $keluargas = Keluarga::where('desa_id', $desa_id)
        ->where('approve', 1)
        ->where($jenis_bantuan, 1)
        ->get();
    

    return view('laporan.bantuan.detail-desa', [
        'desa' => $desa,
        'keluargas' => $keluargas,
        'bantuan' => $jenis_bantuan,
        'bantuanLabels' => [
            'p_pkh' => 'PKH',
            'p_pbnt' => 'PBNT',
            'p_pbi_apbn' => 'PBI APBN', 
            'p_pbi_apbd' => 'PBI APBD',
            'p_blt' => 'BLT',
            'p_lansia' => 'Lansia',
            'p_anakterlantar' => 'Anak Terlantar',
            'p_gepeng' => 'Gepeng',
            'p_rtlh' => 'RTLH',
            'p_kemiskinan_ekstrim' => 'Kemiskinan Ekstrim',
            'p_inflansi' => 'Inflansi',
            'p_disabilitas' => 'Disabilitas',
            'p_alatbantudisabilitas' => 'Alat Bantu Disabilitas'
        ]
    ]);
}
   
}