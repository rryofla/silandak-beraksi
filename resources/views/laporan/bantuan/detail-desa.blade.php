@extends('layouts.app')
@section('content')
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold uppercase">
        DAFTAR KELUARGA PENERIMA {{ $bantuanLabels[$bantuan] }}
        DESA {{ strtoupper($desa->nama_desa) }} KECAMATAN {{ strtoupper($desa->kecamatan->nama_kecamatan) }}
    </div>

    <div class="overflow-x-auto">
        <div class="print-section">
            <table class="w-full text-sm text-left text-gray-500 border mt-2">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 border">No</th>
                        <th class="px-4 py-2 border">No. KK</th>
                        <th class="px-4 py-2 border">NIK</th>
                        <th class="px-4 py-2 border">Nama Kepala Keluarga</th>
                        <th class="px-4 py-2 border">Alamat</th>
                        <th class="px-4 py-2 border">Kecamatan</th>
                        <th class="px-4 py-2 border">Desa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($keluargas as $index => $keluarga)
                    <tr>
                        <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->kk }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->kepalaKeluarga->nik ?? "-" }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->kepalaKeluarga->nama ?? "-" }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->alamat }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->kecamatan->nama_kecamatan }}</td>
                        <td class="px-4 py-2 border">{{ $keluarga->desa->nama_desa }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- kemudian tambahkan tombol kembali ke halaman sebelumnya -->
        <div class="my-4 flex gap-2">
            <a href="{{ route('laporan.bantuan.kecamatan', $desa->kecamatan_id) }}"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Kembali
            </a>
            <button onclick="printTable()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4">
                Print
            </button>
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