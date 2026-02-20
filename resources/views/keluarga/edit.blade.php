@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins pb-10">

    <div class="mb-8 flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd" />
                </svg>
            </div>
            
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Data Keluarga</h1>
                <p class="text-sm text-gray-500">Perbarui informasi data keluarga dan detail penilaian.</p>
            </div>
        </div>

        <a href="{{ route('keluarga.show', $keluarga->id) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-bold text-red-800">Terjadi Kesalahan!</h3>
                <p class="text-sm text-red-700 font-medium">Silakan periksa kembali form.</p>
                <ul class="mt-1 list-disc list-inside text-xs text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('keluarga.update',$keluarga) }}" method="POST">
        @method('PUT')
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden h-fit">
                <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider">Informasi Pokok</h3>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase">NOMOR KK</label>
                        <input type="text" name="kk" value="{{ $keluarga->kk }}"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        @error('kk') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase">ALAMAT</label>
                        <textarea name="alamat" rows="4"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">{{ $keluarga->alamat }}</textarea>
                        @error('alamat') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-500 uppercase">RT</label>
                            <input type="text" name="rt" value="{{ $keluarga->rt }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            @error('rt') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-500 uppercase">RW</label>
                            <input type="text" name="rw" value="{{ $keluarga->rw }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            @error('rw') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase">KECAMATAN</label>
                        <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="">Pilih Kecamatan</option>
                            @foreach($kecamatan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->kecamatan_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kecamatan }}
                            </option>
                            @endforeach
                        </select>
                        @error('kecamatan_id') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase">DESA</label>
                        <select name="desa_id" id="desa_id"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="">Pilih Desa</option>
                            @foreach($desa as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->desa_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_desa }}
                            </option>
                            @endforeach
                        </select>
                        @error('desa_id') <div class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider">Detail Penilaian</h3>
                </div>
                
                <div class="p-6 space-y-4 max-h-[600px] overflow-y-auto sidebar-scroll">
                    
                    @php
                        $inputClass = "block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none";
                        $labelClass = "block text-xs font-bold text-gray-700 uppercase leading-tight";
                        $wrapperClass = "space-y-1 border-b border-gray-50 pb-3";
                    @endphp

                    <div class="{{ $wrapperClass }}">
                        <label for="jumlah_anggota_id" class="{{ $labelClass }}">Jumlah Anggota</label>
                        <select name="jumlah_anggota_id" id="jumlah_anggota_id" class="{{ $inputClass }}">
                            <option value="">Pilih Jumlah Anggota</option>
                            @foreach($jumlahAnggota as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->jumlah_anggota_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="bangunan_id" class="{{ $labelClass }}">Bangunan</label>
                        <select name="bangunan_id" id="bangunan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Bangunan</option>
                            @foreach($bangunan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->luas_bangunan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="luas_bangunan_id" class="{{ $labelClass }}">Luas Bangunan</label>
                        <select name="luas_bangunan_id" id="luas_bangunan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Luas Bangunan</option>
                            @foreach($luasBangunan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->luas_bangunan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="atap_id" class="{{ $labelClass }}">Atap</label>
                        <select name="atap_id" id="atap_id" class="{{ $inputClass }}">
                            <option value="">Pilih Atap</option>
                            @foreach($atap as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->atap_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="lantai_id" class="{{ $labelClass }}">Lantai</label>
                        <select name="lantai_id" id="lantai_id" class="{{ $inputClass }}">
                            <option value="">Pilih Lantai</option>
                            @foreach($lantai as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->lantai_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="transportasi_id" class="{{ $labelClass }}">Transportasi</label>
                        <select name="transportasi_id" id="transportasi_id" class="{{ $inputClass }}">
                            <option value="">Pilih Transportasi</option>
                            @foreach($transportasi as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->transportasi_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="dinding_id" class="{{ $labelClass }}">Dinding</label>
                        <select name="dinding_id" id="dinding_id" class="{{ $inputClass }}">
                            <option value="">Pilih Dinding</option>
                            @foreach($dinding as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->dinding_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="pakaian_id" class="{{ $labelClass }}">Pakaian</label>
                        <select name="pakaian_id" id="pakaian_id" class="{{ $inputClass }}">
                            <option value="">Pilih Pakaian</option>
                            @foreach($pakaian as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->pakaian_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="makan_daging_id" class="{{ $labelClass }}">Makan Daging</label>
                        <select name="makan_daging_id" id="makan_daging_id" class="{{ $inputClass }}">
                            <option value="">Pilih Makan Daging</option>
                            @foreach($makanDaging as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->makan_daging_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="makan_id" class="{{ $labelClass }}">Makan</label>
                        <select name="makan_id" id="makan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Makan</option>
                            @foreach($makan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->makan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="obat_id" class="{{ $labelClass }}">Obat</label>
                        <select name="obat_id" id="obat_id" class="{{ $inputClass }}">
                            <option value="">Pilih Obat</option>
                            @foreach($obat as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->obat_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="biaya_sekolah_id" class="{{ $labelClass }}">Biaya Sekolah</label>
                        <select name="biaya_sekolah_id" id="biaya_sekolah_id" class="{{ $inputClass }}">
                            <option value="">Pilih Biaya Sekolah</option>
                            @foreach($biayaSekolah as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->biaya_sekolah_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="sumber_air_id" class="{{ $labelClass }}">Sumber Air</label>
                        <select name="sumber_air_id" id="sumber_air_id" class="{{ $inputClass }}">
                            <option value="">Pilih Sumber Air</option>
                            @foreach($sumberAir as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->sumber_air_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="sanitasi_bab_id" class="{{ $labelClass }}">Sanitasi Bab</label>
                        <select name="sanitasi_bab_id" id="sanitasi_bab_id" class="{{ $inputClass }}">
                            <option value="">Pilih Sanitasi Bab</option>
                            @foreach($SanitasiBab as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->sanitasi_bab_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="sumber_penerangan_id" class="{{ $labelClass }}">Sumber Penerangan</label>
                        <select name="sumber_penerangan_id" id="sumber_penerangan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Sumber Penerangan</option>
                            @foreach($SumberPenerangan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->sumber_penerangan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="energi_memasak_id" class="{{ $labelClass }}">Energi Memasak</label>
                        <select name="energi_memasak_id" id="energi_memasak_id" class="{{ $inputClass }}">
                            <option value="">Pilih Energi Memasak</option>
                            @foreach($energiMemasak as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->energi_memasak_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="pendidikan_id" class="{{ $labelClass }}">Pendidikan</label>
                        <select name="pendidikan_id" id="pendidikan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Pendidikan</option>
                            @foreach($pendidikan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->pendidikan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="pekerjaan_id" class="{{ $labelClass }}">Pekerjaan</label>
                        <select name="pekerjaan_id" id="pekerjaan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Pekerjaan</option>
                            @foreach($pekerjaan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->pekerjaan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="penghasilan_id" class="{{ $labelClass }}">Penghasilan</label>
                        <select name="penghasilan_id" id="penghasilan_id" class="{{ $inputClass }}">
                            <option value="">Pilih Penghasilan</option>
                            @foreach($penghasilan as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->penghasilan_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="{{ $wrapperClass }}">
                        <label for="aset_bisa_dijual_id" class="{{ $labelClass }}">Aset Bisa Dijual</label>
                        <select name="aset_bisa_dijual_id" id="aset_bisa_dijual_id" class="{{ $inputClass }}">
                            <option value="">Pilih Aset Bisa Dijual</option>
                            @foreach($asetBisaDijual as $item)
                            <option value="{{ $item->id }}" {{ $keluarga->aset_bisa_dijual_id == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider text-left">Lokasi & GPS</h3>
                    <span class="text-[10px] font-bold bg-yellow-400 text-white px-2 py-1 rounded">OPSIONAL</span>
                </div>
                <div class="p-6">
                    <div class="mb-4 p-4 bg-blue-50 rounded-xl text-blue-800 text-xs flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zm-1 9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span>Foto tidak ikut diupload saat update, hanya digunakan untuk mengambil titik koordinat baru.</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                        <div class="md:col-span-1">
                            <input type="file" name="foto" id="foto" accept="image/*"
                                class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                        </div>
                        <div class="md:col-span-2 flex gap-3">
                            <input type="text" name="long" value="{{ $keluarga->long }}" placeholder="Longitude"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 focus:bg-white focus:border-blue-500 outline-none">
                            <input type="text" name="lat" value="{{ $keluarga->lat }}" placeholder="Latitude"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 focus:bg-white focus:border-blue-500 outline-none">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-8 flex justify-center gap-4">
            <button type="submit" class="inline-flex items-center px-12 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                SIMPAN PERUBAHAN
            </button>
        </div>

    </form>
</div>

<style>
    .sidebar-scroll::-webkit-scrollbar { width: 4px; }
    .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>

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