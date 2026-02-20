@extends('layouts.app')
@section('content')
<div class="w-full bg-white border border-gray-200 shadow p-2 border">
    <div class="bg-white border border-gray-200 shadow p-2">
        <div class="p-2 w-full bg-blue-300 font-bold uppercase">
            REKAP DATA KELUARGA BERDASARKAN VARIABEL {{ $model_title }} KECAMATAN {{ $kecamatanName }}
        </div>
    </div>

    <div class="print-section">
        <div class="invisible print:visible text-center text-lg font-bold mt-4">
            REKAP DATA KELUARGA BERDASARKAN VARIABEL {{ $model_title }} KECAMATAN {{ $kecamatanName }}
        </div>
        <table class="w-full text-sm text-left text-gray-500 border mt-2">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-center uppercase">Desa</th>
                    @foreach($referenceValues as $value)
                    <th scope="col" class="px-6 py-3 text-center uppercase">{{ $value }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
            <tbody>
                @foreach($desaNames as $id => $nama)
                @php $data = $rekapData[$nama] ?? [] @endphp
                <tr>
                    <td class="px-2 py-4 border">
                        {{ $nama }}
                    </td>
                    @foreach($referenceValues as $key => $value)
                    <td class="px-2 py-4 border text-center" style="width:20%">
                        <a href="{{ route('laporan.param.desa', [
                                'desa_id' => $id, 
                                'param' => $modelName, 
                                'value' => $loop->iteration,
                            ]) }}" class="text-blue-600 hover:text-blue-800">
                            {{ $data[$value] ?? 0 }}
                        </a>
                    </td>
                    @endforeach
                </tr>
                @endforeach

            </tbody>
            <tr>
                <td class="px-2 py-4 border"><strong>Total</strong></td>
                @foreach($overallTotals as $value)
                <td class="px-2 py-4 border text-center"><strong>{{ $value ?? 0 }}</strong></td>
                @endforeach
            </tr>
            </tbody>
        </table>
    </div>



    <!-- Kembali -->
    <div class="flex mt-2 gap-2">
        <a href="{{ route('laporan.param.kabupaten',['modelName'=>$modelName]) }}"
            class="bg-blue-500 hover:bg-blue-700 text-white text-center py-2 px-4">Kembali</a>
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