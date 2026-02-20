@extends('layouts.app')
@section('content')

<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        FILTER LAPORAN KELUARGA (REKAP)
    </div>
    <form action="{{ route('laporan.keluarga.byref') }}" method="POST">
        @csrf


        <table class="w-full">
            <tr>
                <td class="py-2 px-2 border">Kecamatan</td>
                <td class="py-2 px-2 border">
                    <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)"
                        class="w-full border border-gray-200 p-2">
                        <option value="">Pilih Kecamatan</option>
                        @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->id }}">{{ $kecamatan->nama_kecamatan }}</option>
                        @endforeach
                    </select>

                </td>
            </tr>
            <tr>
                <td class="py-2 px-2 border">Desa</td>
                <td class="py-2 px-2 border">
                    <select name="desa_id" id="desa_id" class="w-full border border-gray-200 p-2">
                        <option value="">Pilih Desa</option>
                        @foreach ($desas as $desa)
                        <option value="{{ $desa->id }}">{{ $desa->nama_desa }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td class="py-2 px-2 border">Tabel</td>
                <td class="py-2 px-2 border">
                    <select name="tableName" class="w-full border border-gray-200 p-2">
                        @php
                        $columns = [
                        'bangunan_id',
                        'luas_bangunan_id',
                        'atap_id',
                        'lantai_id',
                        'dinding_id',
                        'jumlah_anggota_id',
                        'pakaian_id',
                        'makan_daging_id',
                        'makan_id',
                        'transportasi_id',
                        'obat_id',
                        'biaya_sekolah_id',
                        'sumber_air_id',
                        'sanitasi_bab_id',
                        'sumber_penerangan_id',
                        'energi_memasak_id',
                        'pendidikan_id',
                        'pekerjaan_id',
                        'penghasilan_id',
                        'aset_bisa_dijual_id',
                        ];
                        @endphp
                        @foreach ($columns as $column)
                        <option value="{{ str_replace('_id', '', $column) }}">{{ str_replace('_id', '', $column) }}
                        </option>
                        @endforeach
                    </select>
                </td>
            </tr>
        </table>
        <div class="p-2">
            <button type="submit" class="bg-blue-500 text-white p-2 w-32">Buat Laporan</button>
        </div>
    </form>
</div>

<script>
    function updateDesa(kecamatanId) {
        if (!kecamatanId) {
            document.getElementById('desa_id').innerHTML = '<option value="">Pilih Desa</option>';
            @foreach ($desas as $desa)
            document.getElementById('desa_id').innerHTML += '<option value="{{ $desa->id }}">{{ $desa->nama_desa }}</option>';
            @endforeach
            return;
        }

        fetch(`/get-desa/${kecamatanId}`)
            .then(response => response.json())
            .then(data => {
                let desaSelect = document.getElementById('desa_id');
                desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                
                data.forEach(desa => {
                    let option = document.createElement('option');
                    option.value = desa.id;
                    option.textContent = desa.nama_desa;
                    desaSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error', error));
    }
</script>
@endsection