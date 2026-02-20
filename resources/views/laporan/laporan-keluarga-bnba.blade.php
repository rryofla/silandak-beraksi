@extends('layouts.app')
@section('content')
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold">
            DATA KELUARAGA BNBA
        </div>
    </div>
    

    

    <!-- tabel kk,nik,nama,alamat,desa,kecamatan-->

    <div class="bg-white border border-gray-200 shadow p-2">
        <table class="w-full text-sm text-left  text-gray-500  border">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center border">No</th>
                    <th scope="col" class="px-6 py-3 text-center border">No KK</th>
                    <th scope="col" class="px-6 py-3 text-center border">NIK</th>
                    <th scope="col" class="px-6 py-3 text-center border">Nama</th>
                    <th scope="col" class="px-6 py-3 text-center border">Alamat</th>
                    <th scope="col" class="px-6 py-3 text-center border">Desa</th>
                    <th scope="col" class="px-6 py-3 text-center border">Kecamatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($keluargaData as $key => $item)
                    <tr>
                        <td class="px-6 py-4 font-medium border">{{ $key + 1 }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->kk }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->kepalaKeluarga->nik }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->kepalaKeluarga->nama }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->alamat }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->desa->nama_desa }}</td>
                        <td class="px-6 py-4 font-medium border">{{ $item->kecamatan->nama_kecamatan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
