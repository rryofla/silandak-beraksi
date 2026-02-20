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
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Buat Data Keluarga</h1>
                <p class="text-sm text-gray-500 font-medium">Pendaftaran kartu keluarga baru dalam sistem.</p>
            </div>
        </div>
        
        <a href="{{ route('keluarga.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    @if($errors->any() || session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-bold text-red-800">Terjadi Kesalahan!</h3>
                <p class="text-sm text-red-700 font-medium">{{ session('error') ?? 'Silakan periksa kembali form Anda.' }}</p>
                @if($errors->any())
                <ul class="mt-1 list-disc list-inside text-xs text-red-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
    @endif

    <form action="{{ route('keluarga.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider">Informasi Pokok</h3>
                </div>
                
                <div class="p-6 space-y-5">
                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Nomor KK</label>
                        <input type="text" name="kk" placeholder="Input 16 digit nomor KK" value="{{ old('kk') }}"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        @error('kk') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Alamat Lengkap</label>
                        <textarea name="alamat" rows="3" placeholder="Jl. Contoh No. 123..."
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">{{ old('alamat') }}</textarea>
                        @error('alamat') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase">RT</label>
                            <input type="text" name="rt" placeholder="001" value="{{ old('rt') }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        </div>
                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-gray-700 uppercase">RW</label>
                            <input type="text" name="rw" placeholder="002" value="{{ old('rw') }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Kecamatan</label>
                        <select name="kecamatan_id" id="kecamatan_id" onchange="updateDesa(this.value)"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                            {{ auth()->user()->level != 'admin' ? 'disabled' : '' }}>
                            @if(auth()->user()->level == 'admin')
                                <option value="">Pilih Kecamatan</option>
                                @foreach($kecamatan as $item)
                                    <option value="{{ $item->id }}" {{ old('kecamatan_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_kecamatan }}</option>
                                @endforeach
                            @else
                                <option value="{{ auth()->user()->kecamatan_id }}" selected>
                                    {{ $kecamatan->where('id', auth()->user()->kecamatan_id)->first()->nama_kecamatan }}
                                </option>
                            @endif
                        </select>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase">Desa</label>
                        <select name="desa_id" id="desa_id"
                            class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none"
                            {{ auth()->user()->level != 'admin' ? 'disabled' : '' }}>
                            @if(auth()->user()->level == 'admin')
                                <option value="">Pilih Desa</option>
                                @foreach($desa as $item)
                                    <option value="{{ $item->id }}" {{ old('desa_id') == $item->id ? 'selected' : '' }}>{{ $item->nama_desa }}</option>
                                @endforeach
                            @else
                                <option value="{{ auth()->user()->desa_id }}" selected>
                                    {{ \App\Models\Desa::find(auth()->user()->desa_id)->nama_desa }}
                                </option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100">
                    <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider">Detail Penilaian Kesejahteraan</h3>
                </div>
                
                <div class="p-6 space-y-4 max-h-[600px] overflow-y-auto sidebar-scroll">
                    @php
                        $penilaianFields = [
                            ['name' => 'jumlah_anggota_id', 'label' => 'Jumlah Anggota Keluarga Bekerja', 'data' => $jumlahAnggota],
                            ['name' => 'bangunan_id', 'label' => 'Status Kepemilikan Rumah', 'data' => $bangunan],
                            ['name' => 'luas_bangunan_id', 'label' => 'Luas Bangunan', 'data' => $luasBangunan],
                            ['name' => 'atap_id', 'label' => 'Bahan Atap', 'data' => $atap],
                            ['name' => 'lantai_id', 'label' => 'Jenis Lantai Tempat Tinggal', 'data' => $lantai],
                            ['name' => 'dinding_id', 'label' => 'Dinding Rumah', 'data' => $dinding],
                            ['name' => 'pakaian_id', 'label' => 'Mampu Membeli 1 Stel Pakaian Baru Dalam Setahun', 'data' => $pakaian],
                            ['name' => 'makan_daging_id', 'label' => 'Mampu Mengkonsumsi Daging/Ayam/Susu', 'data' => $makanDaging],
                            ['name' => 'makan_id', 'label' => 'Sanggup makan dalam satu hari sebanyak', 'data' => $makan],
                            ['name' => 'obat_id', 'label' => 'Kemampuan Membayar biaya pengobatan di puskesmas/ poliklinik', 'data' => $obat],
                            ['name' => 'biaya_sekolah_id', 'label' => 'Kemampuan menyekolahkan anaknya sampai jenjang pendidikan', 'data' => $biayaSekolah],
                            ['name' => 'sumber_air_id', 'label' => 'Sumber Air Minum', 'data' => $sumberAir],
                            ['name' => 'sanitasi_bab_id', 'label' => 'Fasilitas Buang Air Besar', 'data' => $SanitasiBab],
                            ['name' => 'sumber_penerangan_id', 'label' => 'Sumber Penerangan', 'data' => $SumberPenerangan],
                            ['name' => 'energi_memasak_id', 'label' => 'Bahan Bakar Memasak', 'data' => $energiMemasak],
                            ['name' => 'transportasi_id', 'label' => 'Kepemilikan Transportasi', 'data' => $transportasi],
                            ['name' => 'pendidikan_id', 'label' => 'Pendidikan Kepala Keluarga', 'data' => $pendidikan],
                            ['name' => 'pekerjaan_id', 'label' => 'Pekerjaan Kepala Keluarga', 'data' => $pekerjaan],
                            ['name' => 'penghasilan_id', 'label' => 'Penghasilan Kepala Keluarga', 'data' => $penghasilan],
                            ['name' => 'aset_bisa_dijual_id', 'label' => 'Kepemilikan Aset Cepat Jual', 'data' => $asetBisaDijual],
                        ];
                    @endphp

                    @foreach($penilaianFields as $field)
                    <div class="space-y-1 border-b border-gray-50 pb-3">
                        <label class="block text-[11px] font-bold text-gray-700 uppercase leading-tight">{{ $field['label'] }}</label>
                        <select name="{{ $field['name'] }}" 
                            class="block w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                            <option value="">-- Pilih --</option>
                            @foreach($field['data'] as $item)
                                <option value="{{ $item->id }}" {{ old($field['name']) == $item->id ? 'selected' : '' }}>{{ $item->value }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endforeach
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
                        <span>Pilih foto rumah untuk mengekstrak koordinat otomatis dari data EXIF foto, atau masukkan manual di bawah.</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                        <div class="md:col-span-1">
                            <input type="file" name="foto" id="foto" accept="image/*"
                                class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                        </div>
                        <div class="md:col-span-2 flex gap-3">
                            <input type="text" name="long" placeholder="Longitude" value="{{ old('long') }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 focus:bg-white focus:border-blue-500 outline-none">
                            <input type="text" name="lat" placeholder="Latitude" value="{{ old('lat') }}"
                                class="block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 focus:bg-white focus:border-blue-500 outline-none">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-center">
            <button type="submit" class="inline-flex items-center px-12 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                SIMPAN DATA KELUARGA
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

    document.getElementById('foto').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.src = e.target.result;
                img.onload = function() {
                    EXIF.getData(img, function() {
                        const exifData = EXIF.getAllTags(this);
                        if (exifData.GPSLatitude && exifData.GPSLongitude) {
                            const lat = convertDMSToDD(exifData.GPSLatitude, exifData.GPSLatitudeRef);
                            const long = convertDMSToDD(exifData.GPSLongitude, exifData.GPSLongitudeRef);
                            document.querySelector('input[name="lat"]').value = lat.toFixed(6);
                            document.querySelector('input[name="long"]').value = long.toFixed(6);
                        } else {
                            alert('Tidak ada data GPS pada foto yang dipilih');
                        }
                    });
                };
            };
            reader.readAsDataURL(file);
        }
    });

    function convertDMSToDD(dms, ref) {
        const degrees = dms[0];
        const minutes = dms[1];
        const seconds = dms[2];
        let dd = degrees + minutes/60 + seconds/3600;
        if (ref === 'S' || ref === 'W') { dd = dd * -1; }
        return dd;
    }
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/exif-js/2.3.0/exif.min.js"></script>
@endsection