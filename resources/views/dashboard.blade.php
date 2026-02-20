@extends('layouts.app')

@section('content')
<div class="font-poppins">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard {{ auth()->user()->level == 'kecamatan' ? 'Kecamatan' : 'Desa' }}</h1>
            <p class="text-gray-500 mt-1">
                Selamat datang, <span class="font-bold text-blue-600">{{ auth()->user()->nama }}</span>!
            </p>
        </div>
        <div class="hidden md:block">
            <span class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg font-bold text-sm">
                {{ date('d F Y') }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-6 rounded-2xl text-white shadow-lg shadow-blue-200">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-blue-100 font-medium mb-1">Total Laporan Masuk</p>
                    <h3 class="text-4xl font-bold">{{ $total_laporan }}</h3>
                </div>
                <div class="p-2 bg-white/20 rounded-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-sm text-blue-100">
                Data kematian tercatat sistem
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 font-medium mb-1">Perlu Verifikasi</p>
                    <h3 class="text-4xl font-bold text-yellow-500">{{ $menunggu_verifikasi }}</h3>
                </div>
                <div class="p-2 bg-yellow-50 rounded-lg">
                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-4">
                @if(auth()->user()->level == 'kecamatan' && $menunggu_verifikasi > 0)
                    <a href="{{ route('kematian.verifikasi_page') }}" class="text-sm font-bold text-blue-600 hover:underline">
                        Proses Sekarang &rarr;
                    </a>
                @else
                    <span class="text-sm text-gray-400">Status Pending</span>
                @endif
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-gray-500 font-medium mb-1">Sudah Diverifikasi</p>
                    <h3 class="text-4xl font-bold text-green-500">{{ $sudah_verifikasi }}</h3>
                </div>
                <div class="p-2 bg-green-50 rounded-lg">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-400">
                Data valid dan sah
            </div>
        </div>

    </div>

    <div class="bg-white rounded-2xl border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Akses Cepat</h3>
        <div class="flex gap-4">
            @if(auth()->user()->level == 'desa')
                <a href="{{ route('kematian.create') }}" class="flex items-center gap-3 px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span class="font-bold">Input Laporan Baru</span>
                </a>
                <a href="{{ route('kematian.index') }}" class="flex items-center gap-3 px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Riwayat Laporan</span>
                </a>
            @else
                <a href="{{ route('kematian.verifikasi_page') }}" class="flex items-center gap-3 px-5 py-3 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition shadow-lg shadow-yellow-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    <span class="font-bold">Verifikasi Data Masuk</span>
                </a>
                <a href="{{ route('kematian.index') }}" class="flex items-center gap-3 px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>Data Arsip</span>
                </a>
            @endif
        </div>
    </div>
</div>
@endsection