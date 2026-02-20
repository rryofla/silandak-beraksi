@extends('layouts.app')
@section('content')
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        DATA ANGGOTA KELUARGA DESA {{ $desa->nama_desa }} KECAMATAN {{ $desa->kecamatan->nama_kecamatan }}
    </div>
    <div class="print-section">
        <table class="w-full text-sm text-left  text-gray-500  border mt-2">
            <thead class="text-xs text-gray-700 font-bold uppercase bg-gray-50 ">
                <tr class="text-center">
                    <th class="p-4 border border-gray-200">NO</th>
                    <th class="p-4 border border-gray-200">NIK</th>
                    <th class="p-4 border border-gray-200">KK</th>
                    <th class="p-4 border border-gray-200">Nama</th>
                    <th class="p-4 border border-gray-200">Tempat Lahir</th>
                    <th class="p-4 border border-gray-200">Tanggal Lahir</th>
                    <th class="p-4 border border-gray-200">Jenis Kelamin</th>
                    <th class="p-4 border border-gray-200">Hubungan keluarga</th>
                    <th class="p-4 border border-gray-200">Alamat</th>
                    <th class="p-4 border border-gray-200">Desa</th>
                    <th class="p-4 border border-gray-200">Kecamatan</th>

                </tr>
            </thead>
            @foreach($data as $index => $d)
            <tbody>
                <tr>
                    <td class="p-2 border">{{ $index + 1 }}</td>
                    <td class="p-4 border border-gray-200">{{$d->nik}}</td>
                    <td class="p-4 border border-gray-200">{{$d->keluarga->kk}}</td>
                    <td class="p-4 border border-gray-200">{{$d->nama}}</td>
                    <td class="p-4 border border-gray-200">{{$d->tmp_lahir}}</td>
                    <td class="p-4 border border-gray-200">{{date('d-m-Y', strtotime($d->tgl_lahir))}}</td>
                    <td class="p-4 border border-gray-200">
                        @if($d->sex == 1)
                        Laki-laki
                        @else
                        Perempuan
                        @endif
                    </td>
                    <td class="p-4 border border-gray-200">{{$d->hubunganKeluarga->value}}</td>
                    <td class="p-4 border border-gray-200">{{$d->keluarga->alamat}}</td>
                    <td class="p-4 border border-gray-200">{{$d->keluarga->desa->nama_desa}}</td>
                    <td class="p-4 border border-gray-200">{{$d->keluarga->kecamatan->nama_kecamatan}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- link kembali -->
    <div class="mt-2 py-2 flex gap-2">
        <a href="{{ route('laporan.anggota.kecamatan',$d->keluarga->kecamatan_id) }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Kembali</a>
        <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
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