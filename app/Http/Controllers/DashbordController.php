<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class DashbordController extends Controller
{
    public function index()
    {
        if (Auth::user()->level == 'admin') {
            $jumlahKeluarga = \App\Models\Keluarga::where('approve',1)->count();
            $jumlahAnggotaKeluarga = \App\Models\Anggota::where('approve',1)->count();
            $jumlahAnggotaKeluargaLaki = \App\Models\Anggota::where(['approve'=>1,'sex'=>1])->count();
            $jumlahAnggotaKeluargaPerempuan = \App\Models\Anggota::where('sex', 2)->count();
        } else {
            $jumlahKeluarga = \App\Models\Keluarga::where(['approve'=>1,'desa_id'=> Auth::user()->desa_id])->count();
            $jumlahAnggotaKeluarga = \App\Models\Anggota::where(['approve'=>1])->whereHas('keluarga', function ($query) {
                $query->where('desa_id', Auth::user()->desa_id);
            })->count();
            $jumlahAnggotaKeluargaLaki = \App\Models\Anggota::where(['approve'=>1])->whereHas('keluarga', function ($query) {
                $query->where('desa_id', Auth::user()->desa_id)
                    ->where('sex', 1);
            })->count();
            $jumlahAnggotaKeluargaPerempuan = \App\Models\Anggota::where(['approve'=>1])->whereHas('keluarga', function ($query) {
                $query->where('desa_id', Auth::user()->desa_id)
                    ->where('sex', 2);
            })->count();
        }

        $klasifikasi = $this->hitungKeluargaBerdasarkanKlasifikasi();

        return view('dashboard', compact('jumlahKeluarga', 'jumlahAnggotaKeluarga', 'jumlahAnggotaKeluargaLaki', 'jumlahAnggotaKeluargaPerempuan', 'klasifikasi'));
    }

    public function hitungKeluargaBerdasarkanKlasifikasi()
    {
        $klasifikasi = [
            'sangat miskin' => 0,
            'miskin' => 0,
            'rentan miskin' => 0,
            'menuju kelas menengah' => 0
        ];

        if (Auth::user()->level == 'admin') {
            $keluargas = \App\Models\Keluarga::where('approve',1)->get();
        } else {
            $desaId = Auth::user()->desa_id;
            $keluargas = \App\Models\Keluarga::where(['approve'=>1,'desa_id'=>$desaId])->get();
        }

        foreach ($keluargas as $keluarga) {
            $classification = $keluarga->classification;
            if (isset($klasifikasi[$classification])) {
                $klasifikasi[$classification]++;
            }
        }

        return $klasifikasi;
    }
}
