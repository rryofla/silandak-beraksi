@extends('layouts.app')
@section('content')
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        REKAP DATA BANTUAN KELUARGA KECAMATAN {{ strtoupper($kecamatan->nama_kecamatan) }}
    </div>

    <div class="overflow-x-auto">
        <div class="print-section">
            <table class="w-full text-sm text-left text-gray-500 border mt-2">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 border">Desa/Kelurahan</th>
                        @foreach($bantuanLabels as $key => $label)
                        <th class="px-4 py-2 border text-center w-1/{{ count($bantuanLabels) + 1 }}">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $desa => $counts)
                    <tr>
                        <td class="px-4 py-2 border">{{ $desa }}</td>
                        @foreach($bantuanLabels as $key => $label)
                        <td class="px-4 py-2 border text-center">
                            <a href="{{ route('laporan.bantuan.desa', ['desa_id' => $counts['desa_id'], 'jenis_bantuan' => $key]) }}"
                                class="text-blue-600 hover:text-blue-800">
                                {{ $counts[$key] }}
                            </a>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                    <tr class="font-bold bg-gray-100">
                        <td class="px-4 py-2 border">Total</td>
                        @foreach($bantuanLabels as $key => $label)
                        <td class="px-4 py-2 border text-center">
                            {{ collect($results)->sum($key) }}
                        </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
        <!-- kemudian tambahkan tombol kembali ke halaman sebelumnya -->
        <div class="my-4 flex gap-2">
            <a href="{{ route('laporan.bantuan.keluarga') }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">
                Kembali
            </a>
            <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
                Print
            </button>
        </div>

    </div>
</div>
</div>
<!-- Print Script -->
<script>
    function printTable() {
        window.print();
    }
</script>
@endsection