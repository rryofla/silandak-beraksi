@extends('layouts.app')

@section('content')
{{-- tampilkan pesan error jika ada --}}
@if($errors->any())
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
    <strong class="font-bold">Terjadi kesalahan!</strong><br>
    <span class="block sm:inline">Silahkan periksa kembali form.</span>


</div>
@endif


<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Tambah Data Keluarga</h1>
    </div>

    <form action="{{ route('keluarga.store') }}" method="POST" class="space-y-8">
        @csrf

        <!-- Location Information -->
        <div class="space-y-3">
            <div class="bg-white rounded-lg border border-gray-200">

                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nomor KK</span>
                        <input type="text" name="kk" class="border w-1/2 text-left p-2" placeholder="16 digit nomor KK">
                    </div>
                    @error('kk')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kecamatan </span>
                        <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)"
                            class="border p-2  w-1/2 text-left">
                            <option value="">Pilih Kecamatan</option>
                            @foreach($kecamatan as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_kecamatan }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @error('kecamatan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Desa</span>
                        <select name="desa_id" id="desa_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Desa</option>
                        </select>
                    </div>
                    @error('desa_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Alamat:</span>
                        <textarea name="alamat" id="alamat" cols="30" rows="5" class="border w-1/2"></textarea>

                    </div>
                    @error('alamat')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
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
                        <select name="bangunan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Status</option>
                            @foreach($bangunan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('bangunan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Luas Bangunan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Luas Bangunan</span>
                        <select name="luas_bangunan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Luas</option>
                            @foreach($luasBangunan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('luas_bangunan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Bahan Atap -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan Atap</span>
                        <select name="atap_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Bahan Atap</option>
                            @foreach($atap as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('atap_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Bahan Dinding Rumah -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan Dinding Rumah</span>
                        <select name="dinding_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Bahan Dinding</option>
                            @foreach($dinding as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('dinding_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jenis Lantai -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Jenis Lantai</span>
                        <select name="lantai_id" class="border rounded p-2 w-1/2 text-left">
                            <option value="">Pilih Jenis Lantai</option>
                            @foreach($lantai as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('lantai_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sumber Air Minum -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sumber Air Minum</span>
                        <select name="sumber_air_id" class="border rounded p-2 w-1/2 text-left">
                            <option value="">Pilih Sumber Air</option>
                            @foreach($sumberAir as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('sumber_air_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Fasilitas Buang Air Besar -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Fasilitas Buang Air Besar</span>
                        <select name="sanitasi_bab_id" class="border rounded p-2 w-1/2 text-left">
                            <option value="">Pilih Fasilitas</option>
                            @foreach($SanitasiBab as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('sanitasi_bab_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sumber Penerangan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sumber Penerangan</span>
                        <select name="sumber_penerangan_id" class="border rounded p-2 w-1/2 text-left">
                            <option value="">Pilih Sumber Penerangan</option>
                            @foreach($SumberPenerangan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('sumber_penerangan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Bahan bakar untuk memasak -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Bahan bakar untuk memasak sehari-hari</span>
                        <select name="energi_memasak_id" class="border rounded p-2 w-1/2 text-left">
                            <option value="">Pilih Bahan Bakar</option>
                            @foreach($energiMemasak as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('energi_memasak_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Social Economic Conditions -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Kondisi Sosial Ekonomi</h3>
            <div class="bg-white rounded-lg border border-gray-200">
                <!-- Jumlah Anggota Keluarga -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Jumlah Anggota Keluarga Bekerja</span>
                        <select name="jumlah_anggota_id" class="border  p-2 w-1/2 text-left">
                            <option value="">Pilih Jumlah</option>
                            @foreach($jumlahAnggota as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('jumlah_anggota_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pendidikan Kepala Keluarga -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Pendidikan Kepala Keluarga</span>
                        <select name="pendidikan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Pendidikan</option>
                            @foreach($pendidikan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('pendidikan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Pekerjaan Kepala Keluarga -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Pekerjaan Kepala Keluarga</span>
                        <select name="pekerjaan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Pekerjaan</option>
                            @foreach($pekerjaan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('pekerjaan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Penghasilan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Penghasilan Keluarga per jiwa per bulan</span>
                        <select name="penghasilan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Penghasilan</option>
                            @foreach($penghasilan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('penghasilan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pakaian -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Membeli pakaian satu stel dalam setahun</span>
                        <select name="pakaian_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($pakaian as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('pakaian_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Makan Daging/Susu/Ayam -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Makan daging/susu/ayam dalam seminggu</span>
                        <select name="makan_daging_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($makanDaging as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('makan_daging_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Makan per Hari -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Hanya sanggup makan dalam satu hari sebanyak</span>
                        <select name="makan_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($makan as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('makan_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Aset -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Memiliki aset yang bisa dijual dengan nilai minimal Rp.
                            500.000</span>
                        <select name="aset_bisa_dijual_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($asetBisaDijual as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('aset_bisa_dijual_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Transportasi -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Transportasi yang digunakan</span>
                        <select name="transportasi_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Transportasi</option>
                            @foreach($transportasi as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('transportasi_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Biaya Sekolah -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sanggup membayar biaya pengobatan di
                            puskesmas/poliklinik</span>
                        <select name="biaya_sekolah_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($biayaSekolah as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('biaya_sekolah_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pengobatan -->
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex justify-between items-center space-x-4">
                        <span class="text-gray-600 w-1/2">Sanggup membayar biaya pengobatan di
                            puskesmas/poliklinik</span>
                        <select name="obat_id" class="border p-2 w-1/2 text-left">
                            <option value="">Pilih Opsi</option>
                            @foreach($obat as $item)
                            <option value="{{ $item->id }}">{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('obat_id')
                    <div class="text-red-500 text-sm mt-2 text-right">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Submit and Cancel Buttons -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('keluarga.index') }}"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Simpan</button>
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
                .catch(error => console.error('Error:', error));
        }
    
</script>
@endsection