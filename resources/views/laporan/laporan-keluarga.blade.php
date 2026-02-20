@extends('layouts.app')
@section('content')
<div class="bg-white border border-gray-200 shadow p-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        FILTER WILAYAH
    </div>

    <form action="{{ route('laporan.keluargaview') }}" method="POST">
        @csrf

        <div class="flex gap-2">
            <div class="bg-white border border-gray-200 shadow p-4 flex-1">
                <h1 class="text-lg font-bold">Kecamatan</h1>
                <select class="w-full border border-gray-200 p-2" name="kecamatan_id" onchange="updateDesa(this.value)">
                    <option value="">Pilih Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->id }}">{{ $kecamatan->nama_kecamatan }}</option>
                    @endforeach
                </select>

            </div>
            <div class="bg-white border border-gray-200 shadow p-4 flex-1">
                <h1 class="text-lg font-bold">Desa</h1>
                <select class="w-full border border-gray-200 p-2" name="desa_id" id="desa_id">
                    <option value="">Pilih Desa</option>
                </select>
            </div>

        </div>
</div>

<div class="bg-white border border-gray-200 shadow p-2 my-2">
    <div class="p-2 w-full bg-blue-300 font-bold">
        FILTER STATUS
    </div>

    <table class="w-full">
        <tr class="">
            <td class="py-2 px-2 border">Bangunan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="bangunan_id">
                    <option value="">Pilih Bangunan</option>
                    @foreach ($bangunan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Atap</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="atap_id">
                    <option value="">Pilih Atap</option>
                    @foreach ($atap as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Dinding</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="dinding_id">
                    <option value="">Pilih Dinding</option>
                    @foreach ($dinding as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Lantai</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="lantai_id">
                    <option value="">Pilih Lantai</option>
                    @foreach ($lantai as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Jumlah Anggota</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="jumlah_anggota_id">
                    <option value="">Pilih Jumlah Anggota</option>
                    @foreach ($jumlahAnggota as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Pakaian</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="pakaian_id">
                    <option value="">Pilih Pakaian</option>
                    @foreach ($pakaian as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Makan Daging</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="makan_daging_id">
                    <option value="">Pilih Makan Daging</option>
                    @foreach ($makanDaging as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Makan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="makan_id">
                    <option value="">Pilih Makan</option>
                    @foreach ($makan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Transportasi</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="transportasi_id">
                    <option value="">Pilih Transportasi</option>
                    @foreach ($transportasi as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Obat</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="obat_id">
                    <option value="">Pilih Obat</option>
                    @foreach ($obat as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Biaya Sekolah</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="biaya_sekolah_id">
                    <option value="">Pilih Biaya Sekolah</option>
                    @foreach ($biayaSekolah as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Sumber Air</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="sumber_air_id">
                    <option value="">Pilih Sumber Air</option>
                    @foreach ($sumberAir as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Sanitasi Bab</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="sanitasi_bab_id">
                    <option value="">Pilih Sanitasi Bab</option>
                    @foreach ($SanitasiBab as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Sumber Penerangan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="sumber_penerangan_id">
                    <option value="">Pilih Sumber Penerangan</option>
                    @foreach ($SumberPenerangan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Energi Memasak</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="energi_memasak_id">
                    <option value="">Pilih Energi Memasak</option>
                    @foreach ($energiMemasak as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Pendidikan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="pendidikan_id">
                    <option value="">Pilih Pendidikan</option>
                    @foreach ($pendidikan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Pekerjaan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="pekerjaan_id">
                    <option value="">Pilih Pekerjaan</option>
                    @foreach ($pekerjaan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Penghasilan</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="penghasilan_id">
                    <option value="">Pilih Penghasilan</option>
                    @foreach ($penghasilan as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr class="">
            <td class="py-2 px-2 border">Aset Bisa Dijual</td>
            <td class="py-2 px-2 border">
                <select class="w-full border border-gray-200" name="aset_bisa_dijual_id">
                    <option value="">Pilih Aset Bisa Dijual</option>
                    @foreach ($asetBisaDijual as $b)
                    <option value="{{ $b->id }}">{{ $b->value }}</option>
                    @endforeach
                </select>
            </td>
        </tr>




    </table>



    <div class="mt-2">
        <button type="submit" class="bg-blue-500 text-white p-2 w-32">Buat Laporan</button>
    </div>
    </form>

</div>

<script>
    function updateDesa(kecamatanId) {
        if (!kecamatanId) {
            document.getElementById('desa_id').innerHTML = '<option value="">Pilih Desa</option>';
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