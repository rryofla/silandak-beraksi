@extends('layouts.app')
@section('content')

<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        Data Hasil Filter Anggota

    </div>
    <div class="p-2">

        @if(isset($filters) && count($filters) > 0)
        <div class="p-2 bg-gray-50 print-section mb-4 border">
            <h3 class="font-bold text-gray-700 mb-2 uppercase">Filter yang digunakan</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                @foreach($filters as $label => $value)
                <div class="text-sm">
                    <span class="font-semibold uppercase">{{ $label }} : </span>
                    <span class="text-gray-600 uppercase">{{ $value }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif



        <div class="print-section">
            <div class="invisible print:visible text-center text-lg font-bold mt-4 uppercase">
                Data Hasil Filter Anggota
            </div>
            @if(isset($filters) && count($filters) > 0)
            <div class="p-2 bg-gray-50 print-section mb-4 border">
                <h3 class="font-bold text-gray-700 mb-2 uppercase">Filter yang digunakan</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                    @foreach($filters as $label => $value)
                    <div class="text-sm">
                        <span class="font-semibold uppercase">{{ $label }} : </span>
                        <span class="text-gray-600 uppercase">{{ $value }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif



            <table class="w-full text-sm text-left  text-gray-500  border mt-2">
                <thead class="text-xs text-gray-700 font-bold uppercase bg-gray-50 ">
                    <tr class="text-center">
                        <th class="p-4 border border-gray-200">NO</th>
                        <th class="p-4 border border-gray-200">NIK</th>
                        <th class="p-4 border border-gray-200">KK</th>
                        <th class="p-4 border border-gray-200">Nama</th>
                        <th class="p-4 border border-gray-200">Tempat Lahir</th>
                        <th class="p-4 border border-gray-200">Tanggal Lahir</th>

                        <th class="p-4 border border-gray-200">Hubungan keluarga</th>
                        <th class="p-4 border border-gray-200">Alamat</th>
                        <th class="p-4 border border-gray-200">Desa</th>
                        <th class="p-4 border border-gray-200">Kecamatan</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                    <tr>
                        <td class="p-2 border">{{ $index + 1 }}</td>
                        <td class="p-2 border">{{ $item['nik'] }}</td>
                        <td class="p-2 border">{{ $item['no_kk'] }}</td>

                        <td class="p-2 border">{{ $item['nama'] }}</td>
                        <td class="p-2 border">{{ $item['tmp_lahir'] }}</td>
                        <td class="p-2 border">{{ \Carbon\Carbon::parse($item['tgl_lahir'])->format('d-m-Y') }}</td>
                        <td class="p-2 border">{{ $item['hubungan_keluarga'] }}</td>
                        <td class="p-2 border">{{ $item['alamat'] }}</td>
                        <td class="p-2 border">{{ $item['desa'] }}</td>
                        <td class="p-2 border">{{ $item['kecamatan'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="p-4 text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- link kembali -->
        <div class="mt-2 py-2 flex gap-2">
            <a href="{{ route('laporan.anggota.filter') }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
            <button onclick="printTable()"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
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