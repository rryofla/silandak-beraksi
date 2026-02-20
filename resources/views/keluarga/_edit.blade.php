@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Data Keluarga</h1>
    </div>

    <form action="{{ route('keluarga.update', $keluarga->id) }}" method="POST" class="space-y-8">
        @csrf
        @method('PUT')

        <!-- Location Information -->
        <div class="space-y-3">
        <div class="bg-white rounded-lg border border-gray-200">

        <div class="px-6 py-4 border-b border-gray-200">
             
            <div class="flex justify-between">
                <span class="text-gray-600">Nomor KK</span>
                <input type="text" name="kk" value="{{ $keluarga->kk }}" class="border rounded px-3 py-1 w-1/2 text-left">
            </div>

        </div>


        <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between">
                <span class="text-gray-600">Kecamatan </span>
                <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)" class="border rounded px-3 py-1 w-1/2 text-left">
                    <option value="">Pilih Kecamatan</option>
                    @foreach($kecamatan as $item)
                        <option value="{{ $item->id }}" {{ $keluarga->kecamatan_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kecamatan }}
                        </option>
                    @endforeach
                </select>
            </div>
</div>
<div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between">
                <span class="text-gray-600">Desa</span>
                <select name="desa_id" id="desa_id" class="border rounded px-3 py-1 w-1/2 text-left">
                    <option value="">Pilih Desa</option>
                    @foreach($desa as $item)
                        <option value="{{ $item->id }}" {{ $keluarga->desa_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_desa }}
                        </option>
                    @endforeach
                </select>
            </div>
</div>
            
           
<div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between">
                <span class="text-gray-600">Alamat:</span>
                <input type="text" name="alamat" value="{{ $keluarga->alamat }}" class="border rounded px-3 py-1 w-1/2 text-left">
            </div>
            </div>
</div>
        </div>

        <!-- Housing Conditions -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Kondisi Tempat Tinggal</h3>
            <div class="bg-white rounded-lg border border-gray-200">
                <!-- Status Kepemilikan Rumah -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Status Kepemilikan Rumah</span>
                        <select name="bangunan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($bangunan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->sta_bangunan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Luas Bangunan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Luas Bangunan</span>
                        <select name="luas_bangunan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($luasBangunan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->luas_bangunan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bahan Atap -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan Atap</span>
                        <select name="atap_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($atap as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->atap_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bahan Dinding Rumah -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan Dinding Rumah</span>
                        <select name="dinding_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($dinding as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->dinding_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Jenis Lantai -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Jenis Lantai</span>
                        <select name="lantai_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($lantai as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->lantai_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Sumber Air Minum -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sumber Air Minum</span>
                        <select name="sumber_air_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($sumberAir as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->sumber_air_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Fasilitas Buang Air Besar -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Fasilitas Buang Air Besar</span>
                        <select name="sanitasi_bab_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($SanitasiBab as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->sanitasi_bab_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Sumber Penerangan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sumber Penerangan</span>
                        <select name="sumber_penerangan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($SumberPenerangan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->sumber_penerangan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bahan bakar untuk memasak -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan bakar untuk memasak sehari-hari</span>
                        <select name="energi_memasak_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($energiMemasak as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->energi_memasak_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Economic Conditions -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Kondisi Sosial Ekonomi</h3>
            <div class="bg-white rounded-lg border border-gray-200">
                <!-- Jumlah Anggota Bekerja -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Jumlah Anggota Bekerja</span>
                        <select name="jumlah_anggota_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($jumlahAnggota as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->jumlah_anggota_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Pendidikan Kepala Keluarga -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Pendidikan Kepala Keluarga</span>
                        <select name="pendidikan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($pendidikan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->pendidikan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Pekerjaan Kepala Keluarga -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Pekerjaan Kepala Keluarga</span>
                        <select name="pekerjaan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($pekerjaan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->pekerjaan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Penghasilan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Penghasilan Keluarga per jiwa per bulan</span>
                        <select name="penghasilan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($penghasilan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->penghasilan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kondisi Pakaian -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Hanya Mampu Membeli 1 Stel Pakaian Baru Dalam Setahun</span>
                        <select name="pakaian_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($pakaian as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->pakaian_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Makan Daging -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Hanya mampu mengkonsumsi daging/ayam/susu</span>
                        <select name="makan_daging_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($makanDaging as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->makan_daging_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Makan Per Hari -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Hanya sanggup makan dalam satu hari sebanyak</span>
                        <select name="makan_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($makan as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->makan_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Aset Bisa Dijual -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Kepemilikan aset yang mudah/cepat dijual seperti sepeda motor kredit/ non kredit, emas, ternak, kapal motor, atau barang modal lainnya.</span>
                        <select name="aset_bisa_dijual_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($asetBisaDijual as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->aset_bisa_dijual_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Transportasi -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Transportasi</span>
                        <select name="transportasi_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($transportasi as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->transportasi_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Kemampuan Menyekolahkan Anak -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Mempunyai kemampuan hanya menyekolahkan anaknya sampai jenjang pendidikan</span>
                        <select name="biaya_sekolah_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($biayaSekolah as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->biaya_sekolah_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Biaya Pengobatan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Kemampuan Membayar biaya pengobatan di puskesmas/ poliklinik</span>
                        <select name="obat_id" class="border rounded px-3 py-1 w-1/2 text-left">
                            @foreach($obat as $item)
                                <option value="{{ $item->id }}" {{ $keluarga->obat_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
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
                    let currentDesaId = '{{ $keluarga->desa_id }}';
                    desaSelect.innerHTML = '<option value="">Pilih Desa</option>';
                    
                    data.forEach(desa => {
                        let option = document.createElement('option');
                        option.value = desa.id;
                        option.textContent = desa.nama_desa;
                        if (desa.id == currentDesaId) {
                            option.selected = true;
                        }
                        desaSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        }

        // Set initial desa options if kecamatan is selected
        document.addEventListener('DOMContentLoaded', function() {
            let kecamatanId = document.getElementById('kecamatan_id').value;
            if (kecamatanId) {
                updateDesa(kecamatanId);
            }
        });
        </script>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('keluarga.show', $keluarga->id) }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
