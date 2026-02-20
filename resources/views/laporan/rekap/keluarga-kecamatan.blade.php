@extends('layouts.app')
@section('content')
<div class=" w-full bg-white border border-gray-200  shadow  p-2 border">
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold">
            REKAP KELUARGA BERDASARKAN KATAGORI DI KECAMATAN {{ $kecamatan->nama_kecamatan }}
        </div>
    </div>
    <div class="my-2 border p-2 border bg-gray-50">
        <span>
            Data rekapitulasi keluarga berdasarkan katagori
            di Kecamatan {{ $kecamatan->nama_kecamatan }} Kabupaten Tanah Bumbu.klik pada angka di kolom katagori untuk
            melihat rician data keluarga
        </span>
    </div>



    <div class="print-section">
        <div class="invisible print:visible text-center text-lg font-bold mt-4">
            REKAP KELUARGA BERDASARKAN KATAGORI DI KECAMATAN {{ $kecamatan->nama_kecamatan }}
        </div>
        <table class="w-full text-sm text-left  text-gray-500  border mt-2">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 ">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center">Desa</th>
                    @foreach ($classifications as $classification)
                    <th scope="col" class="px-6 py-3 text-center">{{ ucfirst(str_replace('_', ' ', $classification)) }}
                    </th>
                    @endforeach
                    <th scope="col" class="px-6 py-3 text-center">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                <tr>
                    <td class="px-6 py-4 border">{{ $row['desa'] }}</td>
                    @foreach ($classifications as $classification)
                    <td class="px-6 py-4 border text-center">
                        <!--link ke detail keluarga-->
                        <a
                            href="{{ route('laporan.DetailKeluargaByKatagoriDesa', ['desa_id'=>$row['desa_id'],'classification'=>$classification]) }}">
                            {{ $row[$classification] }}
                        </a>

                    </td>
                    @endforeach
                    <td class="px-6 py-4 border text-center">{{ $row['total'] }}</td>
                </tr>
                @endforeach
                <!-- Totals row -->
                <tr>
                    <td class="px-6 py-4 border text-center"><strong>Totals</strong></td>
                    @foreach ($classifications as $classification)
                    <td class="px-6 py-4 border text-center"><strong>{{ $totals[$classification] }}</strong></td>
                    @endforeach
                    <td class="px-6 py-4 border text-center"><strong>{{ array_sum($totals) }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="my-4 flex gap-2">
        <a href="{{ route('laporan.RekapKeluargaByKatagoriKabupaten') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
            Print
        </button </div>


    </div>
    <!-- Print Script -->
    <script>
        function printTable() {
        window.print();
    }
    </script>
    @endsection