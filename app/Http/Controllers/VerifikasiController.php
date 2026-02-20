<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\KeluargaHistory;
use App\Models\Keluarga;
use App\Models\Anggota;
use App\Models\PendingChange;


class VerifikasiController extends Controller
{
    //index verifikasi
    public function index($modelType)
    {

        if($modelType == 'keluarga'){
            $data = Keluarga::whereHas('pendingChanges', function($query) {
            $query->where('status', 'pending');
            })->paginate(25);
        } else {
            $data = Anggota::with('keluarga')->whereHas('pendingChanges', function($query) {
            $query->where('status', 'pending');
            })->paginate(25);
        }

        //dd($data);

        //dd($data[0]->keluarga);

        return view('verifikasi.index', compact('data','modelType'));
    }

    //show verifikasi
    public function showKeluarga($id)
    {
        $data = Keluarga::with('pendingChanges')->find($id);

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

    //dd($data->pendingChanges);
        if ($data->pendingChanges && $data->pendingChanges->count() > 0) {
            //jika pending change ada di frendly name
            $data->pendingChanges = $data->pendingChanges->map(function($item) use ($referenceModels, $friendlyNames, $friendlyNamesBantuan) {
                if (isset($referenceModels[$item->field_name])) {
                    $model = $referenceModels[$item->field_name];
                    $item->old_value = $model::find($item->old_value)?->value ?? $item->old_value;
                    $item->new_value = $model::find($item->new_value)?->value ?? $item->new_value;
                }
                //jika pending change ada di frendly name bantuan
                if (isset($friendlyNamesBantuan[$item->field_name])) {
                    $item->friendly_column_name = $friendlyNamesBantuan[$item->field_name];
                } else {
                    $item->friendly_column_name = $friendlyNames[$item->field_name] ?? $item->field_name;
                }
                return $item;
            });
            
    }
       
        

        return view('verifikasi.show_keluarga', compact('data'));
    }
    //show verifikasi anggota
    public function showAnggota($id) {
        $data = Anggota::with('pendingChanges')->find($id);
        $referenceModels = [
            /*
            'status_perkawinan_id',
        'hubungan_keluarga_id',
        'keluarga_id',
        'kepemilikan_identitas_id',
        'jamkes_id',
        'disabilitas_id',
        'partisipasi_sekolah_id',
        'pendidikan_terakhir_id',
        'gepeng',
        'user_id',
        */
        'status_perkawinan_id' => \App\Models\StatusPerkawinan::class,
        'hubungan_keluarga_id' => \App\Models\HubunganKeluarga::class,
        'keluarga_id' => \App\Models\Keluarga::class,
        'kepemilikan_identitas_id' => \App\Models\KepemilikanIdentitas::class,
        'jamkes_id' => \App\Models\Jamkes::class,
        'disabilitas_id' => \App\Models\Disabilitas::class,
        'partisipasi_sekolah_id' => \App\Models\PartisipasiSekolah::class,
        'pendidikan_terakhir_id' => \App\Models\Pendidikan::class,
      
            
        ];

        $friendlyNames = [
            'status_perkawinan_id' => 'Status Perkawinan',
            'hubungan_keluarga_id' => 'Hubungan Keluarga',
            'keluarga_id' => 'Keluarga',
            'kepemilikan_identitas_id' => 'Kepemilikan Identitas',
            'jamkes_id' => 'Jamkes',
            'disabilitas_id' => 'Disabilitas',
            'partisipasi_sekolah_id' => 'Partisipasi Sekolah',
            'pendidikan_terakhir_id' => 'Pendidikan Terakhir',
        ];

        if ($data->pendingChanges && $data->pendingChanges->count() > 0) {
            $data->pendingChanges = $data->pendingChanges->map(function($item) use ($referenceModels, $friendlyNames) {
                if (isset($referenceModels[$item->field_name])) {
                    $model = $referenceModels[$item->field_name];
                    $item->old_value = $model::find($item->old_value)?->value ?? $item->old_value;
                    $item->new_value = $model::find($item->new_value)?->value ?? $item->new_value;
                }
                $item->friendly_column_name = $friendlyNames[$item->field_name] ?? $item->field_name;
                return $item;
            });
        }

        
        


        return view('verifikasi.show_anggota',compact('data'));
    }

   
//fungsi approve terapkan perubahan ke model
public function approve($id)
{
    try {
        // Get pending change
        $pendingChange = PendingChange::find($id);
        
        // Simpan jenis model untuk redirect nanti (keluarga/anggota)
        $modelRedirect = ($pendingChange->model_type == 'App\Models\Keluarga') ? 'keluarga' : 'anggota';

        if($pendingChange->model_type == 'App\Models\Keluarga'){
            $tableName = 'keluarga';
        } else {
            $tableName = 'anggota';
        }

        //jika action create maka set model approve == 1
        if($pendingChange->action == 'create'){
            \DB::table($tableName)
            ->where('id', $pendingChange->model_id)
            ->update([
                'approve' => 1,
                'updated_at' => now()
            ]);
        } 
        //jika action delete set model deteted_at
        else if($pendingChange->action == 'delete'){
            \DB::table($tableName)
            ->where('id', $pendingChange->model_id)
            ->update([
                'deleted_at' => now(),
                'updated_at' => now()
            ]);
        }
        //jika action update maka update model dengan nilai baru dari perubahan pending dengan raw query        
        else {
            // Update model with new value from pending change with raw query
            \DB::table($tableName)
            ->where('id', $pendingChange->model_id)
            ->update([
                $pendingChange->field_name => $pendingChange->new_value,
                'updated_at' => now()
            ]);
        }

        
        // Update pending change status directly using raw query
        \DB::table('pending_changes')
            ->where('id', $id)
            ->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'updated_at' => now()
            ]);

        // ---------------------------------------------------------
        // PERBAIKAN REDIRECT (PENTING!)
        // ---------------------------------------------------------
        
        // Jika yang disetujui adalah PENGHAPUSAN (Delete), jangan kembali ke halaman detail (karena datanya hilang).
        // Kembalilah ke Halaman INDEX (Daftar Verifikasi).
        if ($pendingChange->action == 'delete') {
            return redirect()
                ->route('verifikasi.index', ['model_type' => $modelRedirect])
                ->with('success', 'Data berhasil dihapus dan disetujui.');
        }

        // Jika update/create biasa, boleh kembali ke halaman detail (back)
        return redirect()
            ->back()
            ->with('success', 'Perubahan berhasil disetujui');
            
    } catch (\Exception $e) {
        //dd($e);
        return redirect()
            ->back()
            ->with('error', 'Gagal menyetujui perubahan: ' . $e->getMessage());
    }
}



public function reject($id)
{
    try {
        // 1. Ambil data pending change dulu (PENTING: supaya tahu harus balik ke tab Keluarga atau Anggota)
        $pendingChange = PendingChange::find($id);
        
        // Tentukan target redirect: apakah ke tab 'keluarga' atau 'anggota'
        $modelRedirect = ($pendingChange->model_type == 'App\Models\Keluarga') ? 'keluarga' : 'anggota';

        // 2. Update status menjadi 'rejected' (Ditolak)
        \DB::table('pending_changes')
            ->where('id', $id)
            ->update([
                'status' => 'rejected',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'updated_at' => now()
            ]);

        // 3. REDIRECT KE DAFTAR UTAMA (Index)
        return redirect()
            ->route('verifikasi.index', ['model_type' => $modelRedirect])
            ->with('success', 'Perubahan berhasil ditolak');
            
    } catch (\Exception $e) {
        return redirect()
            ->back()
            ->with('error', 'Gagal menolak perubahan: ' . $e->getMessage());
    }
}
}