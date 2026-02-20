<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LaporanKematian;
use App\Models\Desa;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // 1. SETUP FILTER BULAN & TAHUN (Default ke Bulan Ini)
        $bulanIndo = [
            'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
            'April' => 'April', 'May' => 'Mei', 'June' => 'Juni',
            'July' => 'Juli', 'August' => 'Agustus', 'September' => 'September',
            'October' => 'Oktober', 'November' => 'November', 'December' => 'Desember'
        ];
        $defaultBulan = $bulanIndo[date('F')];
        
        $filterBulan = $request->bulan ?? $defaultBulan;
        $filterTahun = $request->tahun ?? date('Y');

        // --- DASHBOARD OPERATOR DESA ---
        if ($user->level == 'desa') {
            $total_meninggal = LaporanKematian::where('desa_id', $user->desa_id)
                ->where('bulan_lapor', $filterBulan)->where('tahun_lapor', $filterTahun)
                ->where('nama_warga', '!=', 'NIHIL (TIDAK ADA KEMATIAN)')->where('nama_warga', '!=', 'NIHIL')
                ->count();
                
            $proses_pengajuan = LaporanKematian::where('desa_id', $user->desa_id)
                ->where('bulan_lapor', $filterBulan)->where('tahun_lapor', $filterTahun)
                ->where('status', 'pending')->count();
                
            $desa_melapor = LaporanKematian::where('desa_id', $user->desa_id)
                ->where('bulan_lapor', $filterBulan)->where('tahun_lapor', $filterTahun)
                ->where('status', 'verified')->count();
                
            $total_desa = 1;

            // ========================================================
            // LOGIKA BARU: CEK TUNGGAKAN LAPORAN DARI JANUARI - BULAN INI
            // ========================================================
            $bulanIndoList = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            $bulanSekarangInt = date('n'); // Angka bulan saat ini (misal Februari = 2)
            $tahunSekarang = date('Y');
            
            $tunggakanBulan = []; // Array untuk menampung bulan yang belum lapor
            
            // Looping dari Januari (1) sampai bulan saat ini
            for ($i = 1; $i <= $bulanSekarangInt; $i++) {
                $namaBulanCek = $bulanIndoList[$i];
                
                $cekLapor = LaporanKematian::where('desa_id', $user->desa_id)
                    ->where('bulan_lapor', $namaBulanCek)
                    ->where('tahun_lapor', $tahunSekarang)
                    ->exists();
                    
                if (!$cekLapor) {
                    $tunggakanBulan[] = $namaBulanCek; // Jika belum lapor, masukkan ke daftar
                }
            }

            return view('home', compact(
                'total_meninggal', 'proses_pengajuan', 'desa_melapor', 'total_desa', 
                'filterBulan', 'filterTahun', 'tunggakanBulan'
            ));
        }
        // --- DASHBOARD ADMIN KECAMATAN ---
        
        // 1. Total Warga Meninggal (Berdasarkan filter, abaikan NIHIL)
        $total_meninggal = LaporanKematian::where('bulan_lapor', $filterBulan)
            ->where('tahun_lapor', $filterTahun)
            ->where('nama_warga', '!=', 'NIHIL (TIDAK ADA KEMATIAN)')
            ->where('nama_warga', '!=', 'NIHIL')
            ->count();

        // 2. Proses Pengajuan (Masih Pending di bulan tersebut)
        $proses_pengajuan = LaporanKematian::where('bulan_lapor', $filterBulan)
            ->where('tahun_lapor', $filterTahun)
            ->where('status', 'pending')
            ->count();
        
        // Cari ID desa yang sudah lapor di bulan tersebut
        $desaSudahLaporIds = LaporanKematian::where('bulan_lapor', $filterBulan)
            ->where('tahun_lapor', $filterTahun)
            ->pluck('desa_id')
            ->unique()
            ->toArray();

        // 3. Jumlah Desa Melapor
        $desa_melapor = count($desaSudahLaporIds);

        $semua_desa = Desa::orderBy('nama_desa', 'asc')->get();
        $total_desa = $semua_desa->count();

        $desaBelumLapor = Desa::whereNotIn('id', $desaSudahLaporIds)->orderBy('nama_desa', 'asc')->get();

        // LOGIKA GRAFIK
        $chartLabels = [];
        $chartData = [];

        foreach ($semua_desa as $desa) {
            $jumlahMeninggal = LaporanKematian::where('desa_id', $desa->id)
                ->where('bulan_lapor', $filterBulan)
                ->where('tahun_lapor', $filterTahun)
                ->where('nama_warga', '!=', 'NIHIL (TIDAK ADA KEMATIAN)')
                ->where('nama_warga', '!=', 'NIHIL')
                ->count();
                
            $chartLabels[] = $desa->nama_desa;
            $chartData[] = $jumlahMeninggal;
        }

        return view('home', compact(
            'total_meninggal', 'proses_pengajuan', 'desa_melapor', 'total_desa',
            'filterBulan', 'filterTahun', 'chartLabels', 'chartData', 'desaBelumLapor'
        ));
    }
}