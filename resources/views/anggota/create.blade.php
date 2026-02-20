@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins pb-10">

    <div class="mb-8 flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Tambah Anggota Keluarga</h1>
                <p class="text-sm text-gray-500">Menambahkan personil baru ke dalam Kartu Keluarga.</p>
            </div>
        </div>

        <a href="{{ route('keluarga.show', ['keluarga' => $keluarga->id, 'tab' => 'anggota']) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition-colors">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali
</a>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-bold text-red-800">Terjadi Kesalahan!</h3>
                <p class="text-sm text-red-700 font-medium">Mohon periksa inputan Anda.</p>
            </div>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <p class="text-sm text-red-700 font-bold">{{ session('error') }}</p>
    </div>
    @endif

    @php
        $inputClass = "block w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 focus:bg-white focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none";
        $labelClass = "block text-xs font-bold text-gray-500 uppercase mb-1";
        $cardClass  = "bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6";
        $headerClass = "bg-blue-50/50 px-6 py-4 border-b border-gray-100 text-sm font-bold text-blue-700 uppercase tracking-wider";
        $bodyClass   = "p-6 grid gap-6";
    @endphp

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <input type="hidden" name="keluarga_id" value="{{ $keluarga->id }}">

        <div class="{{ $cardClass }}">
            <div class="{{ $headerClass }}">Informasi Pribadi</div>
            <div class="{{ $bodyClass }} md:grid-cols-2">
                
                <div>
                    <label for="nik" class="{{ $labelClass }}">NIK</label>
                    <input type="text" name="nik" id="nik" class="{{ $inputClass }}" placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}" />
                    @error('nik') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama" class="{{ $labelClass }}">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="{{ $inputClass }}" placeholder="Nama sesuai KTP" value="{{ old('nama') }}" />
                    @error('nama') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tmp_lahir" class="{{ $labelClass }}">Tempat Lahir</label>
                    <input type="text" name="tmp_lahir" id="tmp_lahir" class="{{ $inputClass }}" placeholder="Kota Kelahiran" value="{{ old('tmp_lahir') }}" />
                    @error('tmp_lahir') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tgl_lahir" class="{{ $labelClass }}">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" id="tgl_lahir" class="{{ $inputClass }}" value="{{ old('tgl_lahir') }}" />
                    @error('tgl_lahir') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="sex" class="{{ $labelClass }}">Jenis Kelamin</label>
                    <select name="sex" id="sex" class="{{ $inputClass }}">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="1" {{ old('sex') == '1' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="2" {{ old('sex') == '2' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('sex') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="{{ $cardClass }}">
            <div class="{{ $headerClass }}">Status Sipil & Hubungan</div>
            <div class="{{ $bodyClass }} md:grid-cols-3">
                
                <div>
                    <label for="status_perkawinan_id" class="{{ $labelClass }}">Status Perkawinan</label>
                    <select name="status_perkawinan_id" id="status_perkawinan_id" class="{{ $inputClass }}">
                        <option value="">Pilih Status</option>
                        @foreach($statusPerkawinan as $status)
                        <option value="{{ $status->id }}" {{ old('status_perkawinan_id')==$status->id ? 'selected' : '' }}>{{ $status->value }}</option>
                        @endforeach
                    </select>
                    @error('status_perkawinan_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="hubungan_keluarga_id" class="{{ $labelClass }}">Hubungan Keluarga</label>
                    <select name="hubungan_keluarga_id" id="hubungan_keluarga_id" class="{{ $inputClass }}">
                        <option value="">Pilih Hubungan</option>
                        @foreach($hubunganKeluarga as $hubungan)
                        <option value="{{ $hubungan->id }}" {{ old('hubungan_keluarga_id')==$hubungan->id ? 'selected' : '' }}>{{ $hubungan->value }}</option>
                        @endforeach
                    </select>
                    @error('hubungan_keluarga_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kepemilikan_identitas_id" class="{{ $labelClass }}">Kepemilikan Identitas</label>
                    <select name="kepemilikan_identitas_id" id="kepemilikan_identitas_id" class="{{ $inputClass }}">
                        <option value="">Pilih Identitas</option>
                        @foreach($kepemilikanIdentitas as $identitas)
                        <option value="{{ $identitas->id }}" {{ old('kepemilikan_identitas_id')==$identitas->id ? 'selected' : '' }}>{{ $identitas->value }}</option>
                        @endforeach
                    </select>
                    @error('kepemilikan_identitas_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="{{ $cardClass }}">
            <div class="{{ $headerClass }}">Kesehatan & Pendidikan</div>
            <div class="{{ $bodyClass }} md:grid-cols-2">
                
                <div>
                    <label for="jamkes_id" class="{{ $labelClass }}">Jaminan Kesehatan</label>
                    <select name="jamkes_id" id="jamkes_id" class="{{ $inputClass }}">
                        <option value="">Pilih Jaminan</option>
                        @foreach($jamkes as $jaminan)
                        <option value="{{ $jaminan->id }}" {{ old('jamkes_id')==$jaminan->id ? 'selected' : '' }}>{{ $jaminan->value }}</option>
                        @endforeach
                    </select>
                    @error('jamkes_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="disabilitas_id" class="{{ $labelClass }}">Disabilitas</label>
                    <select name="disabilitas_id" id="disabilitas_id" class="{{ $inputClass }}">
                        <option value="">Pilih Disabilitas</option>
                        @foreach($disabilitas as $dis)
                        <option value="{{ $dis->id }}" {{ old('disabilitas_id')==$dis->id ? 'selected' : '' }}>{{ $dis->value }}</option>
                        @endforeach
                    </select>
                    @error('disabilitas_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="partisipasi_sekolah_id" class="{{ $labelClass }}">Partisipasi Sekolah (Usia Sekolah)</label>
                    <select name="partisipasi_sekolah_id" id="partisipasi_sekolah_id" class="{{ $inputClass }}">
                        <option value="">Pilih Partisipasi</option>
                        @foreach($partisipasiSekolah as $partisipasi)
                        <option value="{{ $partisipasi->id }}" {{ old('partisipasi_sekolah_id')==$partisipasi->id ? 'selected' : '' }}>{{ $partisipasi->value }}</option>
                        @endforeach
                    </select>
                    @error('partisipasi_sekolah_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pendidikan_terakhir_id" class="{{ $labelClass }}">Pendidikan Terakhir</label>
                    <select name="pendidikan_terakhir_id" id="pendidikan_terakhir_id" class="{{ $inputClass }}">
                        <option value="">Pilih Pendidikan</option>
                        @foreach($pendidikanAkhir as $pendidikan)
                        <option value="{{ $pendidikan->id }}" {{ old('pendidikan_terakhir_id')==$pendidikan->id ? 'selected' : '' }}>{{ $pendidikan->value }}</option>
                        @endforeach
                    </select>
                    @error('pendidikan_terakhir_id') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="{{ $cardClass }}">
            <div class="{{ $headerClass }}">Status Sosial Tambahan</div>
            <div class="{{ $bodyClass }} md:grid-cols-3">
                
                <div>
                    <label for="gepeng" class="{{ $labelClass }}">Gelandangan / Pengemis</label>
                    <select name="gepeng" id="gepeng" class="{{ $inputClass }}">
                        <option value="">Pilih Status</option>
                        <option value="tidak" {{ old('gepeng') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                        <option value="pengemis" {{ old('gepeng') == 'pengemis' ? 'selected' : '' }}>Pengemis</option>
                        <option value="gelandangan" {{ old('gepeng') == 'gelandangan' ? 'selected' : '' }}>Gelandangan</option>
                    </select>
                    @error('gepeng') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status_lansia" class="{{ $labelClass }}">Lansia</label>
                    <select name="status_lansia" id="status_lansia" class="{{ $inputClass }}">
                        <option value="">Pilih Status</option>
                        <option value="tidak" {{ old('status_lansia') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                        <option value="lansia" {{ old('status_lansia') == 'lansia' ? 'selected' : '' }}>Lansia</option>
                        <option value="lansia tunggal" {{ old('status_lansia') == 'lansia tunggal' ? 'selected' : '' }}>Lansia Tunggal</option>
                    </select>
                    @error('status_lansia') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status_anak_terlantar" class="{{ $labelClass }}">Anak Terlantar</label>
                    <select name="status_anak_terlantar" id="status_anak_terlantar" class="{{ $inputClass }}">
                        <option value="">Pilih Status</option>
                        <option value="tidak" {{ old('status_anak_terlantar') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                        <option value="ya" {{ old('status_anak_terlantar') == 'ya' ? 'selected' : '' }}>Ya</option>
                    </select>
                    @error('status_anak_terlantar') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('keluarga.show', ['keluarga' => $keluarga->id, 'tab' => 'anggota']) }}" class="px-8 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold rounded-2xl transition-all">
            Batal
            </a>
            <button type="submit" class="inline-flex items-center px-12 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/30 transition-all transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                SIMPAN DATA
            </button>
        </div>

    </form>
</div>
@endsection