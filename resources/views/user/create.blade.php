@extends('layouts.app')

@section('content')
<div class="mb-4 w-full bg-white border border-gray-200 shadow darkbg-gray-800 darkborder-gray-700 p-2 border">

    @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 my-3 rounded relative" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-blue-100 p-4 font-bold mb-2">
        CREATE USER
    </div>

    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="nama" class="block text-gray-700">Nama</label>
            <input type="text" name="nama" id="nama" class="w-full p-2 border border-gray-300 rounded">
        </div>
        <div class="mb-4">
            <label for="username" class="block text-gray-700">Username</label>
            <input type="text" name="username" id="username" class="w-full p-2 border border-gray-300 rounded">
        </div>
        <div class="mb-4">
            <label for="password" class="block text-gray-700">Password</label>
            <input type="password" name="password" id="password" class="w-full p-2 border border-gray-300 rounded">
        </div>
        <div class="mb-4">
            <label for="level" class="block text-gray-700">Level</label>
            <select name="level" id="level" class="w-full p-2 border border-gray-300 rounded">
                <option value="">Pilih Level</option>
                <option value="admin">Admin</option>
                <option value="operator">Operator</option>
                <option value="viewer">Viewer</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="kecamatan_id" class="block text-gray-700">Kecamatan</label>
            <select name="kecamatan_id" id="kecamatan_id" class="w-full p-2 border border-gray-300"
                onchange="updateDesa(this.value)">
                <option value="">Pilih Kecamatan</option>
                <option @foreach($kecamatans as $kecamatan) <option value="{{ $kecamatan->id }}">{{
                    $kecamatan->nama_kecamatan }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="desa_id" class="block text-gray-700">Desa</label>
            <select name="desa_id" id="desa_id" class="w-full p-2 border border-gray-300 rounded">
                <option value="">Pilih Desa</option>
            </select>
        </div>
        <div class="mb-4">
            <button type="submit" class="bg-blue-500 hoverbg-blue-700 text-white font-bold py-2 px-4 rounded">Create
                User</button>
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