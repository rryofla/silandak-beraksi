@extends('layouts.app')

@section('content')
@php
    $isNihil = ($laporan->nama_warga == 'NIHIL (TIDAK ADA KEMATIAN)' || $laporan->nama_warga == 'NIHIL');
@endphp
<div class="max-w-4xl mx-auto font-poppins mt-8">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Edit Laporan (Sebelum Diverifikasi)</h2>
        
        <form action="{{ route('kematian.update', $laporan->id) }}" method="POST">
            @csrf @method('PUT')
            
            @if($isNihil)
                <div class="bg-yellow-50 text-yellow-800 p-4 rounded-xl mb-6">
                    <strong>Peringatan:</strong> Ini adalah Laporan NIHIL. Anda hanya bisa mengubah Keterangan. Jika ada warga yang meninggal, hapus laporan ini dan buat input baru.
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold mb-1">Keterangan</label>
                    <input type="text" name="keterangan" value="{{ $laporan->keterangan }}" class="w-full border-gray-300 rounded-lg">
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_warga" value="{{ $laporan->nama_warga }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">NIK</label>
                        <input type="number" name="nik" value="{{ $laporan->nik }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">No. KK (NOK)</label>
                        <input type="number" name="nok" value="{{ $laporan->nok }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1">No. RT</label>
                            <input type="text" name="no_rt" value="{{ $laporan->no_rt }}" required class="w-full border-gray-300 rounded-lg">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="w-full border-gray-300 rounded-lg">
                                <option value="Laki-laki" {{ $laporan->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $laporan->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tgl Meninggal</label>
                        <input type="date" name="tgl_meninggal" value="{{ $laporan->tgl_meninggal }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Tempat Pemakaman</label>
                        <input type="text" name="tempat_pemakaman" value="{{ $laporan->tempat_pemakaman }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor" value="{{ $laporan->nama_pelapor }}" required class="w-full border-gray-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1">Keterangan</label>
                        <input type="text" name="keterangan" value="{{ $laporan->keterangan }}" class="w-full border-gray-300 rounded-lg">
                    </div>
                </div>
            @endif

            <div class="mt-8 flex justify-end gap-3 border-t pt-6">
                <a href="{{ route('kematian.index') }}" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-xl hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection