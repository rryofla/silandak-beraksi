@extends('layouts.app')

@section('content')
<!-- pesan error dengan list -->
@if ($errors->any())
<div class="px-4 py-6">
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
        <strong class="font-bold">Terjadi kesalahan!</strong><br>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
</div>
@endif

<div class="bg-white dark:bg-gray-900 m-2 border p-2">
    <h2 class="mb-4 text-xl font-bold  text-white bg-blue-300 p-3">Edit Data Pribadi</h2>
    <div class="border px-4 p-2">

        <form action="{{ route('anggota.update',$anggota) }}" method="POST">
            @method('PUT')
            @csrf
            <div class="grid gap-4 sm:grid-cols-2 sm:gap-6">
                <input type="hidden" name="keluarga_id" value="{{ $keluarga->id }}">

                <div class="w-full">
                    <label for="nik" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">NIK</label>
                    <input type="text" name="nik" id="nik"
                        class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Masukan 16 digit nik"="" value="{{ old('nik', $anggota->nik) }}" />
                    @error('nik')
                    <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <label for="price" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">NAMA
                        LENGKAP</label>
                    <input type="text" name="nama" id="price"
                        class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="nama lengkap" value="{{ old('nama', $anggota->nama) }}" />
                    @error('nama')
                    <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <label for="tmp_lahir" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">TEMPAT
                        LAHIR</label>
                    <input type="text" name="tmp_lahir" id="tmp_lahir"
                        class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        placeholder="Tempat Lahir" value="{{ old('tmp_lahir', $anggota->tmp_lahir) }}" />
                    @error('tmp_lahir')
                    <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <label for="tgl_lahir"
                        class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">TANGGAL</label>
                    <input type="date" name="tgl_lahir" id="price"
                        class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 block w-full  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400"
                        value="{{ old('tgl_lahir', $anggota->tgl_lahir) }}" />
                    @error('tgl_lahir')
                    <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                    @enderror
                </div>

            </div>
            <div class="w-full my-2">
                <label for="sex" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">JENIS
                    KELAMIN</label>
                <select name="sex" id="sex"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 w-full border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 text-left">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="1" {{ old('sex', $anggota->sex) == 1 ? 'selected' : '' }}>Laki-laki</option>
                    <option value="2" {{ old('sex', $anggota->sex) == 2 ? 'selected' : '' }}>Perempuan</option>
                </select>
                </select>
                @error('sex')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>

    </div>
</div>


<div class="bg-white dark:bg-gray-900 m-2 border p-2">
    <h2 class="mb-4 text-xl font-bold  text-white bg-blue-300 p-3">Data Pribadi</h2>
    <div class="border px-4 p-2">

        <div class="flex gap-4 sm:gap-6">
            <div class="w-full">
                <label for="item-weight" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">STATUS
                    PERKAWINAN</label>
                <select name="status_perkawinan_id" id="status_perkawinan_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full">
                    <option value="">Pilih Status Perkawinan</option>
                    @foreach($statusPerkawinan as $status)
                    <option value="{{ $status->id }}" {{ old('status_perkawinan_id', $anggota->status_perkawinan_id) ==
                        $status->id ? 'selected' : ''
                        }}>
                        {{ $status->value }}
                    </option>
                    @endforeach
                </select>
                @error('status_perkawinan_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
            <div class="w-full">
                <label for="hubungan_keluarga_id"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">HUBUNGAN KELUARGA</label>
                <select name="hubungan_keluarga_id" id="hubungan_keluarga_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500 border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full">
                    <option value="">Pilih Hubungan Keluarga</option>
                    @foreach($hubunganKeluarga as $hubungan)
                    <option value="{{ $hubungan->id }}" {{ old('hubungan_keluarga_id', $anggota->hubungan_keluarga_id)
                        == $hubungan->id ? 'selected'
                        : '' }}>
                        {{ $hubungan->value }}
                    </option>
                    @endforeach
                </select>
                @error('hubungan_keluarga_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
            <div class="w-full">
                <label for="kepemilikan_identitas_id"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">KEPEMILIKAN
                    IDENTITAS</label>
                <select name="kepemilikan_identitas_id" id="kepemilikan_identitas_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Kepemilikan Identitas</option>
                @foreach($kepemilikanIdentitas as $identitas)
                <option value="{{ $identitas->id }}" {{ old('kepemilikan_identitas_id', $anggota->
                    kepemilikan_identitas_id) == $identitas->id ? 'selected' : '' }}>
                    {{ $identitas->value }}
                </option>
                @endforeach
                </select>
                @error('kepemilikan_identitas_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
        </div>




    </div>
</div>

<div class="bg-white dark:bg-gray-900 m-2 border p-2 mb-2">
    <h3 class="mb-4 text-xl font-bold  text-white bg-blue-300 p-3">Kesehatan dan Pendidikan</h3>
    <div class="border px-4 p-2">


        <div class="flex gap-4 sm:gap">
            <div class="w-full">
                <label for="jamkes_id" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">JAMINAN
                    KESEHATAN</label>
                <select name="jamkes_id" id="jamkes_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Jenis Kelamin</option>
                @foreach($jamkes as $jaminan)
                <option value="{{ $jaminan->id }}" {{ old('jamkes_id', $anggota->jamkes_id) == $jaminan->id ? 'selected'
                    : ''
                    }}>
                    {{ $jaminan->value }}
                </option>
                @endforeach
                </select>
                @error('jamkes_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
            <div class="w-full">
                <label for="disabilitas_id"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">DISABILITAS</label>
                <select name="disabilitas_id" id="disabilitas_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Jenis Disabilitas</option>
                @foreach($disabilitas as $dis)
                <option value="{{ $dis->id }}" {{ old('disabilitas_id', $anggota->disabilitas_id) == $dis->id ?
                    'selected' : '' }}>
                    {{ $dis->value }}
                </option>
                @endforeach
                </select>
                @error('disabilitas_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>


        </div>

        <div class="flex gap-4 sm:gap-6">
            <div class="w-full my-4">
                <label for="partisipasi_sekolah_id"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">PARTISIPASI SEKOLAH (usia
                    sekolah)</label>
                <select name="partisipasi_sekolah_id" id="partisipasi_sekolah_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Jenis Partisipasi Sekolah</option>
                @foreach($partisipasiSekolah as $partisipasi)
                <option value="{{ $partisipasi->id }}" {{ old('partisipasi_sekolah_id', $anggota->
                    partisipasi_sekolah_id) == $partisipasi->
                    id ?
                    'selected' : '' }}>
                    {{ $partisipasi->value }}
                </option>
                @endforeach
                </select>
                @error('partisipasi_sekolah_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
            <div class="w-full my-4">
                <label for="pendidikan_terakhir_id"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">PENDIDIKAN AKHIR</label>
                <select name="pendidikan_terakhir_id" id="pendidikan_terakhir_id"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Jenis Pendidikan Akhir</option>
                @foreach($pendidikanAkhir as $pendidikan)
                <option value="{{ $pendidikan->id }}" {{ old('pendidikan_terakhir_id', $anggota->pendidikan_terakhir_id)
                    == $pendidikan->id
                    ?
                    'selected' : '' }}>
                    {{ $pendidikan->value }}
                </option>
                @endforeach
                </select>
                @error('pendidikan_terakhir_id')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>


        </div>




    </div>
</div>
<div class="bg-white dark:bg-gray-900 m-2 border p-2">
    <h2 class="mb-4 text-xl font-bold  text-white bg-blue-300 p-3">Status Tambahan</h2>
    <div class="border px-4 p-2">

        <div class="flex gap-4 sm:gap-6">
            <div class="w-full">
                <label for="gepeng" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">GELANDANGAN
                    / PENGEMIS</label>
                <select name="gepeng" id="gepeng"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Gelandangan Pengemis</option>
                <option value="tidak" {{ old('gepeng', $anggota->gepeng) == 'tidak' ? 'selected' : '' }}>Tidak</option>
                <option value="pengemis" {{ old('gepeng', $anggota->gepeng) == 'pengemis' ? 'selected' : '' }}>Pengemis
                </option>
                <option value="gelandangan" {{ old('gepeng', $anggota->gepeng) == 'gelandangan' ? 'selected' : ''
                    }}>Gelandangan</option>
                </select>
                @error('gepeng')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
            <div class="w-full">
                <label for="status_lansia"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">LANSIA</label>
                <select name="status_lansia" id="status_lansia"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />
                <option value="">Pilih Status Lansia</option>
                <option value="tidak" {{ old('status_lansia', $anggota->status_lansia) == 'tidak' ? 'selected' : ''
                    }}>Tidak</option>
                <option value="lansia" {{ old('status_lansia', $anggota->status_lansia) == 'lansia' ? 'selected' : ''
                    }}>Lansia</option>
                <option value="lansia tunggal" {{ old('status_lansia', $anggota->status_lansia) == 'lansia tunggal' ?
                    'selected' : '' }}>Lansia Tunggal</option>
                </select>
                @error('status_lansia')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror

            </div>
            <div class="w-full">
                <label for="status_anak_terlantar"
                    class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">ANAK TERLANTAR</label>
                <select name="status_anak_terlantar" id="status_anak_terlantar"
                    class="focus:ring-primary-600 focus:border-primary-600 dark:focus:ring-primary-500 dark:focus:border-primary-500  border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 w-full"="" />

                <option value="">Pilih Status Anak Terlantar</option>
                <option value="tidak" {{ old('status_anak_terlantar', $anggota->status_anak_terlantar) == 'tidak' ?
                    'selected' : '' }}>Tidak</option>
                <option value="ya" {{ old('status_anak_terlantar', $anggota->status_anak_terlantar) == 'ya' ? 'selected'
                    : '' }}>Ya</option>
                </select>
                @error('status_anak_terlantar')
                <p class="text-red-500 text-sm font-bold text-right">{{ $message }}</p>
                @enderror
            </div>
        </div>


        <div class="flex justify-end gap-2 my-2">
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                type="button">
                Simpan
            </button>
            <button type="button"
                class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                type="button">
                Batal
            </button>
        </div>




        </form>
    </div>
</div>
@endsection