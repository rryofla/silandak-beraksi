@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins">
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Arsip Kematian</h1>
            <p class="text-sm text-gray-500">Rekapitulasi data warga yang meninggal dunia.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <form action="{{ route('kematian.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-auto">
                <select name="bulan" class="border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Semua Bulan --</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $bln)
                        <option value="{{ $bln }}" {{ $filterBulan == $bln ? 'selected' : '' }}>{{ $bln }}</option>
                    @endforeach
                </select>
                
                <input type="number" name="tahun" value="{{ $filterTahun ?? date('Y') }}" placeholder="Tahun" class="w-24 border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500">
                
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-gray-900 transition shadow">
                    Filter
                </button>
                @if($filterBulan || $filterTahun)
                    <a href="{{ route('kematian.index') }}" class="text-xs text-red-500 hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('kematian.print', ['bulan' => $filterBulan, 'tahun' => $filterTahun]) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-green-700 transition shadow flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Dokumen
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
            <span class="font-medium">Berhasil!</span> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
            <span class="font-medium">Gagal!</span> {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full text-xs text-left text-gray-600 whitespace-nowrap">
            <thead class="bg-blue-50 text-blue-900 uppercase font-bold border-b border-blue-100">
                <tr>
                    <th class="px-4 py-3 text-center w-10">No</th>
                    <th class="px-4 py-3">Desa / Kelurahan</th>
                    <th class="px-4 py-3 text-center" title="Nomor per Desa">No.</th>
                    <th class="px-4 py-3">Nama Warga</th>
                    <th class="px-4 py-3 text-center">RT</th>
                    <th class="px-4 py-3 text-center">L/P</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">No. KK</th>
                    <th class="px-4 py-3">Hari/Tgl Meninggal</th>
                    <th class="px-4 py-3">Tempat Pemakaman</th>
                    <th class="px-4 py-3">Pelapor</th>
                    <th class="px-4 py-3">Keterangan</th>
                    <th class="px-4 py-3 text-center no-print">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @php
                    $noGlobal = 1;
                    $currentDesa = '';
                    $namaHari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                @endphp

                @forelse($laporan as $d)
                    @php
                        // Logic Deteksi Ganti Desa
                        $isFirstRowOfDesa = false;
                        if($currentDesa != $d->desa_id) {
                            $isFirstRowOfDesa = true;
                            $currentDesa = $d->desa_id;
                            $noDesa = 1; // Reset No Desa tiap ganti desa
                        }

                        // Cek apakah data ini NIHIL
                        $isNihil = ($d->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $d->nama_warga == 'NIHIL');

                        // Format Hari dan Tanggal
                        $hariTgl = '-';
                        if($d->tgl_meninggal) {
                            $hariInggris = date('l', strtotime($d->tgl_meninggal));
                            $hariIndo = $namaHari[$hariInggris];
                            $hariTgl = $hariIndo . ', ' . date('d-m-Y', strtotime($d->tgl_meninggal));
                        }
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors {{ $isFirstRowOfDesa ? 'border-t-2 border-gray-200' : '' }}">
                        
                        <td class="px-4 py-3 text-center font-semibold text-gray-900">
                            {{ $isFirstRowOfDesa ? $noGlobal++ : '' }}
                        </td>
                        
                        <td class="px-4 py-3 font-bold text-gray-800">
                            {{ $isFirstRowOfDesa ? ($d->desa->nama_desa ?? '-') : '' }}
                        </td>
                        
                        <td class="px-4 py-3 text-center font-mono bg-gray-50 text-gray-500">
                            {{ $isNihil ? '-' : $noDesa++ }}
                        </td>

                        <td class="px-4 py-3 font-bold {{ $isNihil ? 'text-red-500 text-center' : 'text-gray-900' }}">
                            {{ $isNihil ? '-' : ($d->nama_warga ?? '-') }}
                        </td>
                        <td class="px-4 py-3 text-center">{{ $d->no_rt ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">{{ $d->jenis_kelamin == 'Laki-laki' ? 'L' : ($d->jenis_kelamin == 'Perempuan' ? 'P' : '-') }}</td>
                        <td class="px-4 py-3 font-mono text-gray-500">{{ $d->nik ?? '-' }}</td>
                        <td class="px-4 py-3 font-mono text-gray-500">{{ $d->nok ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $hariTgl }}</td>
                        <td class="px-4 py-3">{{ $d->tempat_pemakaman ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $d->nama_pelapor ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $d->keterangan ?? '-' }}</td>

                        <td class="px-4 py-3 text-center no-print">
                            @if(auth()->user()->level == 'desa' && $d->status == 'pending')
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('kematian.edit', $d->id) }}" class="p-1.5 bg-yellow-100 text-yellow-600 rounded-lg hover:bg-yellow-200 transition shadow-sm" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    
                                    <form action="{{ route('kematian.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition shadow-sm" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            @elseif($d->status == 'verified')
                                <span class="text-[10px] font-bold text-green-600 bg-green-100 px-2 py-1 rounded-full border border-green-200">Disetujui</span>
                            @else
                                <span class="text-[10px] font-bold text-yellow-600 bg-yellow-100 px-2 py-1 rounded-full border border-yellow-200">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="13" class="px-4 py-12 text-center text-gray-500 bg-gray-50 font-medium">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Tidak ada data arsip untuk periode bulan/tahun ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection