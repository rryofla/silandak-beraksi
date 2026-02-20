@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins pb-10">

    <div class="mb-8 flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 14.93V17a1 1 0 11-2 0v-2.07A7.003 7.003 0 015 10a1 1 0 012 0 5 5 0 105 5 1 1 0 012 0 7.003 7.003 0 01-1 4.93z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Data Bantuan</h1>
                <p class="text-sm text-gray-500">Perbarui status penerimaan bantuan sosial keluarga.</p>
            </div>
        </div>

        <a href="{{ route('keluarga.show', ['keluarga' => $keluarga->id, 'tab' => 'bantuan']) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-blue-50/50 px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-bold text-blue-700 uppercase tracking-wider">Status Bantuan & Jaminan Sosial</h3>
        </div>

        <form action="{{ route('keluarga.update-bantuan', $keluarga) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="divide-y divide-gray-50">
                @php
                    $fields = [
                        ['label' => 'Program Keluarga Harapan (PKH)', 'name' => 'p_pkh'],
                        ['label' => 'Bantuan Pangan Non Tunai (BPNT)', 'name' => 'p_pbnt'],
                        ['label' => 'PBI APBN', 'name' => 'p_pbi_apbn'],
                        ['label' => 'PBI APBD', 'name' => 'p_pbi_apbd'],
                        ['label' => 'Bantuan Langsung Tunai (BLT)', 'name' => 'p_blt'],
                        ['label' => 'Lansia', 'name' => 'p_lansia'],
                        ['label' => 'Anak Terlantar', 'name' => 'p_anakterlantar'],
                        ['label' => 'Gelandangan / Pengemis (Gepeng)', 'name' => 'p_gepeng'],
                        ['label' => 'Rumah Tidak Layak Huni (RTLH)', 'name' => 'p_rtlh'],
                        ['label' => 'Kemiskinan Ekstrim', 'name' => 'p_kemiskinan_ekstrim'],
                        ['label' => 'Terdampak Inflasi', 'name' => 'p_inflansi'],
                        ['label' => 'Penyandang Disabilitas', 'name' => 'p_disabilitas'],
                        ['label' => 'Memiliki Alat Bantu Disabilitas', 'name' => 'p_alatbantudisabilitas'],
                    ];
                @endphp

                @foreach($fields as $field)
                <div class="flex flex-col sm:flex-row justify-between items-center px-6 py-4 hover:bg-gray-50 transition-colors group">
                    <div class="w-full sm:w-2/3 mb-2 sm:mb-0">
                        <span class="text-sm font-bold text-gray-700 uppercase">{{ $field['label'] }}</span>
                    </div>
                    <div class="w-full sm:w-1/3 flex justify-end gap-6">
                        <label class="inline-flex items-center cursor-pointer group-hover:bg-white px-3 py-1 rounded-lg transition-all">
                            <input type="radio" name="{{ $field['name'] }}" value="1" 
                                class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500"
                                {{ $keluarga->{$field['name']} == 1 ? 'checked' : '' }}>
                            <span class="ml-2 text-sm font-medium text-gray-900">Ya</span>
                        </label>
                        <label class="inline-flex items-center cursor-pointer group-hover:bg-white px-3 py-1 rounded-lg transition-all">
                            <input type="radio" name="{{ $field['name'] }}" value="0" 
                                class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 focus:ring-red-500"
                                {{ $keluarga->{$field['name']} == 0 ? 'checked' : '' }}>
                            <span class="ml-2 text-sm font-medium text-gray-900">Tidak</span>
                        </label>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-4 border-t border-gray-100">
                <a href="{{ route('keluarga.show', ['keluarga' => $keluarga->id, 'tab' => 'bantuan']) }}" 
                   class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition-all shadow-sm">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection