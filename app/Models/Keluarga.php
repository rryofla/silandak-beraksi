<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasPendingChanges;
use DB;

class Keluarga extends Model
{
    use HasFactory, SoftDeletes, HasPendingChanges;

    protected $table = 'keluarga';
    //protected $dates = ['deleted_at'];

    protected $fillable = [
        'kk',
        'kecamatan_id',
        'desa_id',
        'alamat',        
        'rt',
        'rw',
        'bangunan_id',
        'luas_bangunan_id',
        'atap_id',
        'lantai_id',
        'dinding_id',                
        'jumlah_anggota_id',
        'pakaian_id',
        'makan_daging_id',
        'makan_id',        
        'transportasi_id',
        'obat_id',
        'biaya_sekolah_id',
        'sumber_air_id',
        'sanitasi_bab_id',
        'sumber_penerangan_id',
        'energi_memasak_id',
        'pendidikan_id',
        'pekerjaan_id',
        'penghasilan_id',
        'aset_bisa_dijual_id',
        'p_pkh',
        'p_pbnt',
        'p_pbi_apbn',
        'p_pbi_apbd',
        'p_blt',
        'p_lansia',
        'p_anakterlantar',
        'p_gepeng',
        'p_rtlh',
        'p_kemiskinan_ekstrim',
        'p_inflansi',
        'p_disabilitas',
        'p_alatbantudisabilitas',
        'lat',
        'long',
        'user_id',       
        'approve',
        'created_at',
        'updated_at',
        'deleted_at',
        
    ];

    protected $columnsToSum = [
        'jumlah_anggota_id',
        'bangunan_id',
        'luas_bangunan_id',
        'atap_id',
        'lantai_id',
        'transportasi_id',
        'dinding_id',
        'pakaian_id',
        'makan_daging_id',
        'makan_id',
        'obat_id',
        'biaya_sekolah_id',
        'sumber_air_id',
        'sanitasi_bab_id',
        'sumber_penerangan_id',
        'energi_memasak_id',
        'pendidikan_id',
        'pekerjaan_id',
        'penghasilan_id',
        'aset_bisa_dijual_id'
    ];


   

    // //property yang menjukan bahwa keluarga mempunyai perubahan dengan kolom status 0
    // public function keluargaHistory()
    // {
    //     return $this->hasMany(KeluargaHistory::class);
    // }

    public function pendingChanges()
    {
        return $this->morphMany(PendingChange::class, 'model');
    }
    
    public function getSkoreAttribute()
    {
        $skore = 0;
        foreach ($this->columnsToSum as $column) {
            $skore += $this->$column ?? 0;
        }
        return $skore;
    }



    public function kepalaKeluarga()
    {
        //ambil data anggota kelurga dengan staus kepala keluarga sama dengan null
        return $this->hasOne(Anggota::class, 'keluarga_id')->where('hubungan_keluarga_id', 1);

    }

    public function getClassificationAttribute()
    {
        $skore = $this->skore;

        if ($skore >= 20 && $skore <= 29) {
            return 'sangat miskin';
        } elseif ($skore >= 30 && $skore <= 46) {
            return 'miskin';
        } elseif ($skore >= 47 && $skore <= 63) {
            return 'rentan';
        } elseif ($skore >= 64 && $skore <= 80) {
            return 'menengah';
        }

        return 'undefined';
    }

   

    //cari jenis bantuan 

    //hubungan keluarga
    public function hubunganKeluarga()
    {
        return $this->belongsTo(HubunganKeluarga::class, 'hubungan_keluarga_id');
    }

    public function anggota()
    {
        return $this->hasMany(Anggota::class, 'keluarga_id');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function desa()
    {
        return $this->belongsTo(Desa::class, 'desa_id');
    }

    public function jumlahAnggota()
    {
        return $this->belongsTo(JumlahAnggota::class, 'jumlah_anggota_id');
    }

    public function staBangunan()
    {
        return $this->belongsTo(Bangunan::class, 'bangunan_id');
    }

    public function luasBangunan()
    {
        return $this->belongsTo(LuasBangunan::class, 'luas_bangunan_id');
    }

    public function atap()
    {
        return $this->belongsTo(Atap::class, 'atap_id');
    }

    public function lantai()
    {
        return $this->belongsTo(Lantai::class, 'lantai_id');
    }

    public function transportasi()
    {
        return $this->belongsTo(Transportasi::class, 'transportasi_id');
    }

    public function dinding()
    {
        return $this->belongsTo(Dinding::class, 'dinding_id');
    }

    public function pakaian()
    {
        return $this->belongsTo(Pakaian::class, 'pakaian_id');
    }

    public function makanDaging()
    {
        return $this->belongsTo(MakanDaging::class, 'makan_daging_id');
    }

    public function makan()
    {
        return $this->belongsTo(Makan::class, 'makan_id');
    }

    public function obat()
    {
        return $this->belongsTo(BiayaObat::class, 'obat_id');
    }

    public function biayaSekolah()
    {
        return $this->belongsTo(BiayaSekolah::class, 'biaya_sekolah_id');
    }

    public function sumberAir()
    {
        return $this->belongsTo(SumberAir::class, 'sumber_air_id');
    }

    public function sanitasiBab()
    {
        return $this->belongsTo(SanitasiBab::class, 'sanitasi_bab_id');
    }

    public function sumberPenerangan()
    {
        return $this->belongsTo(SumberPenerangan::class, 'sumber_penerangan_id');
    }

    public function energiMemasak()
    {
        return $this->belongsTo(EnergiMemasak::class, 'energi_memasak_id');
    }

    public function pendidikan()
    {
        return $this->belongsTo(Pendidikan::class, 'pendidikan_id');
    }

    public function pekerjaan()
    {
        return $this->belongsTo(Pekerjaan::class, 'pekerjaan_id');
    }

    public function penghasilan()
    {
        return $this->belongsTo(Penghasilan::class, 'penghasilan_id');
    }

    public function asetBisaDijual()
    {
        return $this->belongsTo(AsetBisaDijual::class, 'aset_bisa_dijual_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    //file 
    public function files()
    {
        return $this->hasMany(KeluargaFile::class);
    }

    
    
    public function getRekapDataByReferenceWithKecamatan($referenceModel, $referenceColumn)
    {
        // Get all kecamatan names
        $kecamatanNames = Kecamatan::pluck('nama_kecamatan')->toArray();
    

        // Get all reference values (e.g., atap types)
        $referenceValues = $referenceModel::pluck('value')->toArray();

        // Perform the query to get counts by kecamatan and reference value
        // PERBAIKAN: Hapus join pending_changes, gunakan approve=1 dan deleted_at=null
        $results = DB::table('keluarga')
            ->join('kecamatan', 'keluarga.kecamatan_id', '=', 'kecamatan.id')
            ->join($referenceModel->getTable(), 'keluarga.'.$referenceColumn, '=', $referenceModel->getTable().'.id')
            ->select('kecamatan.nama_kecamatan as kecamatan_name', 
                    $referenceModel->getTable().'.value as reference_value', 
                    DB::raw('count(*) as count'))
            ->where('keluarga.approve', 1) // FIX: Hanya yang disetujui
            ->whereNull('keluarga.deleted_at') // FIX: Abaikan yang dihapus
            ->groupBy('kecamatan.nama_kecamatan', $referenceModel->getTable().'.value')
            ->get();

        // Initialize rekap data array
        $rekapData = array_fill_keys($kecamatanNames, array_fill_keys($referenceValues, 0));

        // Populate the counts
        foreach ($results as $result) {
            $rekapData[$result->kecamatan_name][$result->reference_value] = $result->count;
        }

        return $rekapData;
    }

    public function getRekapDataByReferenceWithDesa($referenceModel, $referenceColumn, $kecamatanId)
    {
        // Instantiate the reference model
        $referenceModel = new $referenceModel();

        // Get all desa names within the kecamatan
        $desaNames = Desa::where('kecamatan_id', $kecamatanId)->pluck('nama_desa')->toArray();
        //dd($desaNames);

        // Get all reference values
        $referenceValues = $referenceModel->newQuery()->pluck('value')->toArray();
        //dd($referenceValues);

        // Perform the query to get counts by desa and reference value
        // PERBAIKAN: Hapus join pending_changes, gunakan approve=1 dan deleted_at=null
        $results = DB::table('keluarga')
            ->join('desa', 'keluarga.desa_id', '=', 'desa.id')
            ->join($referenceModel->getTable(), 'keluarga.'.$referenceColumn, '=', $referenceModel->getTable().'.id')
            ->select('desa.nama_desa as desa_name', 
                    $referenceModel->getTable().'.value as reference_value', 
                    DB::raw('count(*) as count'))
            ->where('keluarga.kecamatan_id', $kecamatanId)
            ->where('keluarga.approve', 1) // FIX: Hanya yang disetujui
            ->whereNull('keluarga.deleted_at') // FIX: Abaikan yang dihapus
            ->groupBy('desa.nama_desa', $referenceModel->getTable().'.value')
            ->get();

        // Initialize rekap data array
        $rekapData = array_fill_keys($desaNames, array_fill_keys($referenceValues, 0));
        //dd($rekapData);

        // Populate the counts
        foreach ($results as $result) {
            $rekapData[$result->desa_name][$result->reference_value] = $result->count;
        }

        return $rekapData;
    }
    

}