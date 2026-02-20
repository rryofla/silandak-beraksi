@extends('layouts.app')

@section('content')
<div class="space-y-6 font-poppins">

    <div class="mb-8 flex flex-col md:flex-row justify-between items-end gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a5.555 5.555 0 0 0 3.5 5.078 5.555 5.555 0 0 1-.5-2.078v-1a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1c0 .737-.183 1.43-.5 2.078A5.555 5.555 0 0 0 22 18v-1a4 4 0 0 0-4-4h-8Z" clip-rule="evenodd"/>
                </svg>
            </div>
            
            <div>
                <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Data Anggota Keluarga</h1>
                <p class="text-sm text-gray-500">Daftar seluruh penduduk yang terdaftar dalam sistem.</p>
            </div>
        </div>
        
        </div>

    @if (session('success'))
    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm animate-enter">
        <div class="flex items-center">
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">
                    {{ session('success') }}
                </p>
            </div>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-2">
            <livewire:data-table-anggota />
        </div>
    </div>

</div>
@endsection