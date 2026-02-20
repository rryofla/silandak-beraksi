@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">
                    Verifikasi Data {{ $modelType == 'keluarga' ? 'Keluarga' : 'Anggota' }}
                </h1>
                <p class="text-sm text-gray-500">Daftar pengajuan data yang menunggu persetujuan.</p>
            </div>
        </div>
    </div>

    @if (session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-center">
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        
        @if($modelType == "keluarga")
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold text-center w-24">KK</th>
                        <th scope="col" class="px-6 py-4 font-bold">Nama KK</th>
                        <th scope="col" class="px-6 py-4 font-bold">NIK KK</th>
                        <th scope="col" class="px-6 py-4 font-bold">Alamat</th>
                        <th scope="col" class="px-6 py-4 font-bold">Desa</th>
                        <th scope="col" class="px-6 py-4 font-bold">Kecamatan</th>
                        
                        <th scope="col" class="px-6 py-4 font-bold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $d)
                    <tr class="bg-white hover:bg-blue-50/40 transition-colors group">
                        <td class="px-6 py-4 font-bold text-gray-900 text-center whitespace-nowrap">
                            {{ $d->kk }}
                        </td>
                        
                        <td class="px-6 py-4 font-bold text-gray-800 uppercase">
                            {{ $d->kepalaKeluarga->nama ?? "-" }}
                        </td>

                        <td class="px-6 py-4 font-mono text-xs text-gray-600">
                            {{ $d->kepalaKeluarga->nik ?? "-" }}
                        </td>

                        <td class="px-6 py-4 truncate max-w-xs">
                             {{ $d->alamat }} <span class="font-bold text-xs text-gray-400">RT {{ $d->rt ?? '-' }}/RW {{ $d->rw ?? '-' }}</span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-gray-800 uppercase">{{ $d->desa->nama_desa ?? "-" }}</span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-500 uppercase">{{ $d->kecamatan->nama_kecamatan ?? "-" }}</span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('verifikasi.showKeluarga', $d) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all">
                                Verifikasi
                                <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                            Tidak ada data keluarga yang perlu diverifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @else
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold">NIK</th>
                        <th scope="col" class="px-6 py-4 font-bold">Nama</th>
                        <th scope="col" class="px-6 py-4 font-bold">Alamat</th>
                        <th scope="col" class="px-6 py-4 font-bold">Desa</th>
                        <th scope="col" class="px-6 py-4 font-bold">Kecamatan</th>
                        <th scope="col" class="px-6 py-4 font-bold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $d)
                    <tr class="bg-white hover:bg-blue-50/40 transition-colors group">
                        
                        <td class="px-6 py-4 font-mono text-xs text-gray-600 font-semibold">
                            {{ $d->nik }}
                        </td>

                        <td class="px-6 py-4 font-bold text-gray-800 uppercase text-sm">
                            {{ $d->nama }}
                        </td>

                        <td class="px-6 py-4 truncate max-w-xs">
                            {{ $d->keluarga->alamat ?? "-" }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs font-bold text-gray-800 uppercase">{{ $d->keluarga->desa->nama_desa ?? "-" }}</span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="text-xs text-gray-500 uppercase">{{ $d->keluarga->kecamatan->nama_kecamatan ?? "-" }}</span>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('verifikasi.showAnggota', $d) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-md shadow-blue-500/20 transition-all">
                                Verifikasi
                                <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-400">
                            Tidak ada data anggota yang perlu diverifikasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif

        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $data->links() }}
        </div>

    </div>
</div>
@endsection