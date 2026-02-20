@extends('layouts.app')
@section('content')

<div class="bg-white border border-gray-200 shadow p-2 mt-2">
    <!-- judul laporan cetak tebal letakan ditengah halaman -->
    <div class="text-center font-bold uppercase">
        {{ $judul }}
    </div>

    <div class="p-2 w-full bg-blue-300 font-bold">
        HASIL LAPORAN
    </div>
    <table class="w-full border-collapse border border-gray-200 mt-2">
        <thead>
            <tr>
                @if(isset($desas) && $desas->isNotEmpty())
                <th class="border border-gray-200 p-2">Desa</th>
                @foreach($data->first() as $ref => $count)
                <th class="border border-gray-200 p-2">{{ $ref }}</th>
                @endforeach
                @else
                <th class="border border-gray-200 p-2">Kecamatan</th>
                @foreach($data->first() as $ref => $count)
                <th class="border border-gray-200 p-2">{{ $ref }}</th>
                @endforeach
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($data as $name => $row)
            <tr>
                <td class="border border-gray-200 p-2">{{ $name }}</td>
                @foreach($row as $count)
                <td class="border border-gray-200 p-2">{{ $count }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="p-2 mt-2">
        <a href="{{ route('laporan.keluarga.rekap') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
    </div>
</div>

@endsection