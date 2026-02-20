@extends('layouts.app')

@section('content')

@if (session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
    <strong class="font-bold">Sukses!</strong>
    <span class="block sm:inline">{{ session('success') }}</span>
    <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
        <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20">
            <title>Close</title>
            <path
                d="M14.348 5.652a.5.5 0 0 1 0 .707l-8 8a.5.5 0 0 1-.707 0l-8-8a.5.5 0 0 1 .707-.707L10 13.293l7.646-7.647a.5.5 0 0 1 .707 0z" />
        </svg>
    </span>
</div>
@endif


<div class="border p-2">


    <div class="mb-4 w-full bg-white border border-gray-200  shadow">
        <div class="p-2 bg-blue-100 font-bold">
            DETAIL ANGGOTA KELUARGA
        </div>
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">NIK</span>
                <span class="font-medium">{{ $anggota->nik }}</span>
            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Nama</span>
                <span class="font-medium">{{ $anggota->nama }}</span>
            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Tempat Lahir</span>
                <span class="font-medium">{{ $anggota->tmp_lahir }}</span>
            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Tanggal Lahir</span>
                <span class="font-medium">{{ \Carbon\Carbon::parse($anggota->tgl_lahir)->format('d-m-Y') }} ({{
                    \Carbon\Carbon::parse($anggota->tgl_lahir)->age }} tahun)
                </span>
            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Jenis Kelamin</span>
                <span class="font-medium">
                    @if($anggota->sex == 1)
                    Laki-laki
                    @else
                    Perempuan
                    @endif
                </span>
            </div>
        </div>

    </div>
    <div class="mb-4 w-full bg-white border border-gray-200  shadow">
        <div class="p-2 bg-blue-100 font-bold">
            INFORMASI STATUS
        </div>
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Status Perkawinan</span>
                <span class="font-medium">
                    {{ $anggota->statusPerkawinan->value }}
                </span>

            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Hubungan Keluarga</span>
                <span class="font-medium">
                    {{ $anggota->hubunganKeluarga->value }}
                </span>

            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Kepemilikan Identitas</span>
                <span class="font-medium">
                    {{ $anggota->kepemilikan_identitas->value }}
                </span>

            </div>

        </div>
    </div>
    <div class="mb-4 w-full bg-white border border-gray-200  shadow">
        <div class="p-2 bg-blue-100 font-bold">
            INFORMASI KESEHATAN DAN PENDIDIKAN
        </div>
        <div class="bg-white rounded-lg border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Jaminan Kesehatan</span>
                    <span class="font-medium">
                        {{ $anggota->jamkses->value }}
                    </span>

                </div>

            </div>

            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Disabilitas</span>
                    <span class="font-medium">
                        {{ $anggota->disabilitas->value }}
                    </span>

                </div>

            </div>

            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Partisipasi Sekolah</span>
                    <span class="font-medium">
                        {{ $anggota->partisipasi_sekolah->value }}
                    </span>
                </div>

            </div>

            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Pendidikan Terakhir</span>
                    <span class="font-medium">
                        {{ $anggota->pendidikan->value }}
                    </span>

                </div>

            </div>
        </div>
    </div>

    <div class="mb-4 w-full bg-white border border-gray-200  shadow">
        <div class="p-2 bg-blue-100 font-bold">
            INFORMASI TAMBAHAN
        </div>
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Lanjut Usia Terlantar</span>
                <span class="font-medium">
                    {{ $anggota->status_lansia }}
                </span>

            </div>

        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Anak Terlantar</span>
                <span class="font-medium">
                    {{ $anggota->status_anak_terlantar }}
                </span>

            </div>



        </div>

        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <span class="text-gray-600">Gelandangan/Pengemis</span>
                <span class="font-medium">
                    {{ $anggota->gepeng }}
                </span>

            </div>
        </div>


    </div>

    <div class="mb-4 w-full bg-white border border-gray-200  shadow">
        <div class="p-2 bg-blue-100 font-bold">
            RIWAYAT PERUBAHAN DATA
        </div>
        {{ $pendingChanges }}



    </div>
    <div class="flex justify-end space-x-2">
        <a href="{{ route('keluarga.show', $anggota->keluarga_id) }}"
            class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Kembali</a>
        <a href="{{ route('anggota.edit', $anggota->id) }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Edit</a>

        <form action="{{ route('anggota.destroy', $anggota->id) }}" method="post">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Hapus</button>
        </form>

    </div>
</div>





@endsection