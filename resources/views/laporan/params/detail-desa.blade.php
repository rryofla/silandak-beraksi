@extends('layouts.app')
@section('content')
<div class=" w-full bg-white border border-gray-200  shadow  p-2 border">
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold uppercase">
            DAFTAR KELUARGA DENGAN VARIABEL {{ $model_title }} DESA {{ $desa->nama_desa }} KECAMATAN {{
            $desa->kecamatan->nama_kecamatan }}

        </div>
    </div>
    <div class="print-section">
        <div class="invisible print:visible text-center text-lg font-bold mt-4">
            DAFTAR KELUARGA DENGAN VARIABEL {{ $model_title }} DESA {{ $desa->nama_desa }} KECAMATAN {{
            $desa->kecamatan->nama_kecamatan }}
        </div>

        <table class="w-full text-sm text-left  text-gray-500  border mt-2">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center uppercase">KK</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">NIK</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Nama</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Alamat</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Desa</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Kecamatan</th>
                    <th scope="col" class="px-6 py-3 text-center uppercase">{{ $param }}</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($filteredKeluargas as $keluarga)
                <tr>
                    <td class="px-2 py-4 border">{{ $keluarga->kk }}</td>
                    <td class="px-2 py-4 border">{{ $keluarga->kepalaKeluarga->nik ?? "-" }}</td>
                    <td class="px-2 py-4 border">{{ $keluarga->kepalaKeluarga->nama ?? "-" }}</td>
                    <td class="px-2 py-4 border">{{ $keluarga->alamat }}</td>
                    <td class="px-2 py-4 border">{{ $keluarga->desa->nama_desa }}</td>
                    <td class="px-2 py-4 border">{{ $keluarga->kecamatan->nama_kecamatan }}</td>
                    <td class="px-2 py-4 border text-center uppercase">{{ $keluarga->{ $param }->value }}</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="my-4 gap-2">
        <a href="{{ route('laporan.RekapKeluargaByKatagoriKecamatan',$desa->kecamatan->id) }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white py-2 px-4">
            Print
        </button>

    </div>
</div>

<!-- Print Script -->
<script>
    function printTable() {
        window.print();
    }
</script>


@endsection