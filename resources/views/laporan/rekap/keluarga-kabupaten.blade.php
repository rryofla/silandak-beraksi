@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins">

    <div class="flex flex-col md:flex-row justify-between items-end gap-4 print:hidden">
        <div class="flex items-center gap-3">
            <div class="p-3 bg-white rounded-xl shadow-sm border border-gray-100 text-blue-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Rekapitulasi Kategori Keluarga</h1>
                <p class="text-sm text-gray-500">Data rekapitulasi keluarga berdasarkan kategori di Kabupaten Tanah Bumbu.</p>
            </div>
        </div>

        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium text-sm transition-colors shadow-md shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2-2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2-2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2-2v4h10z"></path></svg>
            Cetak Laporan
        </button>
    </div>

    <div id="screen-view" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden print:hidden">
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th scope="col" class="px-6 py-4 font-bold text-left min-w-[200px]">Kecamatan</th>
                        @foreach ($classifications as $classification)
                        <th scope="col" class="px-6 py-4 font-bold text-center bg-gray-50">
                            {{ ucfirst(str_replace('_', ' ', $classification)) }}
                        </th>
                        @endforeach
                        <th scope="col" class="px-6 py-4 font-bold text-center bg-gray-100/50 text-blue-800">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($data as $row)
                    <tr class="bg-white hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 border-r border-gray-50">
                            <a href="{{ route('laporan.RekapKeluargaByKatagoriKecamatan', $row['kecamatan_id']) }}" class="flex items-center gap-2 group text-blue-600 hover:text-blue-800 transition-colors">
                                <span class="group-hover:underline font-bold uppercase">{{ $row['kecamatan'] }}</span>
                            </a>
                        </td>
                        @foreach ($classifications as $classification)
                        <td class="px-6 py-4 text-center">
                            @if($row[$classification] > 0)
                                <span class="font-bold text-gray-700">{{ $row[$classification] }}</span>
                            @else
                                <span class="text-gray-300">-</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="px-6 py-4 text-center font-bold text-blue-600 bg-gray-50/50">
                            {{ $row['total'] }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100 border-t border-gray-200">
                    <tr>
                        <td class="px-6 py-4 font-bold text-gray-800 uppercase text-right border-r border-gray-200">
                            Total Keseluruhan
                        </td>
                        @foreach ($classifications as $classification)
                        <td class="px-6 py-4 text-center font-bold text-gray-800">
                            {{ $totals[$classification] }}
                        </td>
                        @endforeach
                        <td class="px-6 py-4 text-center font-bold text-white bg-blue-600">
                            {{ array_sum($totals) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div id="print-view" class="hidden print:block font-sans">
        
        <div class="text-center mb-4 mt-2">
            <h2 class="text-lg font-bold text-black uppercase mb-1">REKAP BERDASARKAN KLASIFIKASI KELUARGA KABUPATEN TANAH BUMBU</h2>
        </div>

        <table class="w-full text-xs text-left text-black border-collapse border border-black">
            <thead>
                <tr>
                    <th class="px-2 py-2 border border-black text-center font-bold bg-white uppercase">KECAMATAN</th>
                    @foreach ($classifications as $classification)
                    <th class="px-2 py-2 border border-black text-center font-bold bg-white uppercase">
                        {{ str_replace('_', ' ', $classification) }}
                    </th>
                    @endforeach
                    <th class="px-2 py-2 border border-black text-center font-bold bg-white uppercase">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $row)
                <tr>
                    <td class="px-2 py-2 border border-black font-bold text-blue-600 uppercase">
                        {{ $row['kecamatan'] }}
                    </td>
                    @foreach ($classifications as $classification)
                    <td class="px-2 py-2 border border-black text-center">
                        {{ $row[$classification] }}
                    </td>
                    @endforeach
                    <td class="px-2 py-2 border border-black text-center font-bold">
                        {{ $row['total'] }}
                    </td>
                </tr>
                @endforeach
                <tr>
                    <td class="px-2 py-2 border border-black text-center font-bold bg-white">Totals</td>
                    @foreach ($classifications as $classification)
                    <td class="px-2 py-2 border border-black text-center font-bold bg-white">
                        {{ $totals[$classification] }}
                    </td>
                    @endforeach
                    <td class="px-2 py-2 border border-black text-center font-bold bg-white">
                        {{ array_sum($totals) }}
                    </td>
                </tr>
            </tbody>
        </table>
        
        <div class="mt-4 text-[10px] text-gray-500">
            Dicetak pada: {{ date('d/m/Y H:i') }}
        </div>
    </div>

</div>

<style>
    @media print {
        /* Reset Margin & Layout */
        @page { size: landscape; margin: 1cm; }
        
        /* Sembunyikan elemen body utama */
        body * { visibility: hidden; }
        
        /* Tampilkan wrapper print dan isinya */
        #print-view, #print-view * {
            visibility: visible;
        }
        
        /* Posisikan wrapper print di pojok kiri atas */
        #print-view {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        /* Pastikan link tidak berwarna biru/garis bawah saat print */
        a { text-decoration: none !important; color: black !important; }
        
        /* Pastikan background putih bersih */
        .bg-gray-50, .bg-blue-600, .bg-gray-100 {
            background-color: transparent !important;
            color: black !important;
        }

        /* Border Tabel Tegas Hitam */
        table, th, td {
            border: 1px solid #000 !important;
        }
    }
</style>
@endsection