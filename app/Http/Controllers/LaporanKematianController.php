<?php

namespace App\Http\Controllers;

use App\Models\LaporanKematian;
use Illuminate\Http\Request;

class LaporanKematianController extends Controller
{
    // ========================================================
    // 1. HALAMAN UTAMA (DATA KEMATIAN / ARSIP)
    // ========================================================
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = LaporanKematian::with(['desa', 'kecamatan']);

        if ($user->level == 'desa') {
            $query->where('desa_id', $user->desa_id);
        } else {
            $query->where('status', 'verified');
        }

        $filterBulan = $request->bulan;
        $filterTahun = $request->tahun;

        if ($filterBulan) {
            $query->where('bulan_lapor', $filterBulan);
        }
        if ($filterTahun) {
            $query->where('tahun_lapor', $filterTahun);
        }

        $laporan = $query->orderBy('desa_id', 'asc')
                         ->orderBy('tgl_meninggal', 'desc')
                         ->get();
        
        return view('laporan_kematian.index', compact('laporan', 'filterBulan', 'filterTahun'));
    }

    // ========================================================
    // 2. FITUR CETAK DATA
    // ========================================================
    public function print(Request $request)
    {
        $user = auth()->user();
        $query = LaporanKematian::with(['desa', 'kecamatan']);

        if ($user->level == 'desa') {
            $query->where('desa_id', $user->desa_id);
        } else {
            $query->where('status', 'verified');
        }

        if ($request->bulan) {
            $query->where('bulan_lapor', $request->bulan);
        }
        if ($request->tahun) {
            $query->where('tahun_lapor', $request->tahun);
        }

        $laporan = $query->orderBy('desa_id', 'asc')
                         ->orderBy('tgl_meninggal', 'desc')
                         ->get();
        
        $filterBulan = $request->bulan;
        $filterTahun = $request->tahun;

        return view('laporan_kematian.print', compact('laporan', 'filterBulan', 'filterTahun'));
    }

    // ========================================================
    // 3. FITUR VERIFIKASI (KHUSUS ADMIN)
    // ========================================================
    public function verifikasiPage()
    {
        if (auth()->user()->level == 'desa') {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        $laporan = LaporanKematian::with('desa')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('laporan_kematian.verifikasi', compact('laporan'));
    }

    public function verify($id)
    {
        $laporan = LaporanKematian::findOrFail($id);
        $laporan->update(['status' => 'verified']);

        return redirect()->back()->with('success', 'Data a.n ' . $laporan->nama_warga . ' berhasil disetujui!');
    }

    public function verifyAll()
    {
        $jumlah = LaporanKematian::where('status', 'pending')->count();
        LaporanKematian::where('status', 'pending')->update(['status' => 'verified']);

        return redirect()->back()->with('success', $jumlah . ' Data laporan berhasil diverifikasi sekaligus!');
    }

    // ========================================================
    // 4. FITUR INPUT, EDIT & HAPUS (KHUSUS DESA)
    // ========================================================
    public function create()
    {
        if (auth()->user()->level != 'desa') {
            return redirect()->route('dashboard')->with('error', 'Hanya Operator Desa yang boleh input.');
        }
        return view('laporan_kematian.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($request->has('laporan_nihil')) {
            LaporanKematian::create([
                'user_id' => $user->id,
                'desa_id' => $user->desa_id,
                'kecamatan_id' => $user->kecamatan_id,
                'bulan_lapor' => $request->bulan_lapor,
                'tahun_lapor' => $request->tahun_lapor,
                'nama_warga' => 'NIHIL (TIDAK ADA KEMATIAN)', 
                'status' => 'verified', 
                'keterangan' => 'Laporan Nihil Bulan ini',
            ]);

            return redirect()->route('kematian.index')->with('success', 'Laporan Nihil berhasil dikirim.');
        }

        $request->validate([
            'bulan_lapor' => 'required',
            'tahun_lapor' => 'required',
            'nama_warga.*' => 'required',
            'nik.*' => 'required|numeric|digits:16',
            'tgl_meninggal.*' => 'required|date',
        ]);

        $jumlah_data = count($request->nama_warga);

        for ($i = 0; $i < $jumlah_data; $i++) {
            LaporanKematian::create([
                'user_id' => $user->id,
                'desa_id' => $user->desa_id,
                'kecamatan_id' => $user->kecamatan_id,
                'bulan_lapor' => $request->bulan_lapor,
                'tahun_lapor' => $request->tahun_lapor,
                'nama_warga' => $request->nama_warga[$i],
                'nik' => $request->nik[$i],
                'nok' => $request->nok[$i],
                'no_rt' => $request->no_rt[$i],
                'jenis_kelamin' => $request->jenis_kelamin[$i],
                'tgl_meninggal' => $request->tgl_meninggal[$i],
                'tempat_pemakaman' => $request->tempat_pemakaman[$i],
                'nama_pelapor' => $request->nama_pelapor[$i],
                'keterangan' => $request->keterangan[$i] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('kematian.index')->with('success', $jumlah_data . ' Data kematian berhasil dikirim.');
    }

    public function edit($id)
    {
        $laporan = LaporanKematian::findOrFail($id);
        
        if (auth()->user()->level != 'desa' || $laporan->status != 'pending') {
            return redirect()->route('kematian.index')->with('error', 'Data tidak dapat diedit karena sudah diverifikasi Admin.');
        }

        return view('laporan_kematian.edit', compact('laporan'));
    }

    public function update(Request $request, $id)
    {
        $laporan = LaporanKematian::findOrFail($id);

        if ($laporan->status != 'pending') {
            return redirect()->route('kematian.index')->with('error', 'Gagal! Data sudah diverifikasi.');
        }

        $isNihil = ($laporan->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $laporan->nama_warga == 'NIHIL');

        if ($isNihil) {
            $laporan->update(['keterangan' => $request->keterangan]);
        } else {
            $request->validate([
                'nama_warga' => 'required',
                'nik' => 'required|numeric|digits:16',
                'tgl_meninggal' => 'required|date',
            ]);

            $laporan->update([
                'nama_warga' => $request->nama_warga,
                'nik' => $request->nik,
                'nok' => $request->nok,
                'no_rt' => $request->no_rt,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tgl_meninggal' => $request->tgl_meninggal,
                'tempat_pemakaman' => $request->tempat_pemakaman,
                'nama_pelapor' => $request->nama_pelapor,
                'keterangan' => $request->keterangan,
            ]);
        }

        return redirect()->route('kematian.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $laporan = LaporanKematian::findOrFail($id);
        $laporan->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }
}