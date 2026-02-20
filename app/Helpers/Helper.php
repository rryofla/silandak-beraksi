<?php 
//fungsi untuk menhitung jumlah keluarga berdasarkan kriteria
//yang menerima parameter kecamatan dan desa serta skore keluarga

function hitungSkoreKecamatan($kecamatanId,$klasifikasi)
    {
        // $klasifikasi = [
        //     'sangat miskin' => 0,
        //     'miskin' => 0,
        //     'rentan' => 0,
        //     'menengah' => 0
        // ];

        if (Auth::user()->level == 'admin') {
            $keluargas = \App\Models\Keluarga::where('approve',1)
                        ->where('kecamatan_id',$kecamatanId)
                        ->get();
            
        } 

        $count = 0;
        foreach ($keluargas as $keluarga) {
            $classification = $keluarga->classification;
            if ($classification == $klasifikasi) { 
                $count++;
            }
        }
    

        return $count;
    }

