@extends('layouts.app')

@section('content')
<div class="mb-4 w-full bg-white border border-gray-200 shadow darkbg-gray-800 darkborder-gray-700 p-2 border">

    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 my-3 rounded relative" role="alert">
        <span class="block sminline">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-blue-100 p-4 font-bold mb-2">
        DETAIL USER
    </div>
    <!-- tabel detail user -->
    <div class="p-4">
        <table class="table-auto w-full">
            <tbody>
                <tr>
                    <td class="border px-4 py-2 font-bold bg-gray-100">Nama</td>
                    <td class="border px-4 py-2  text-gray-900">{{ $user->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2 font-bold bg-gray-100">Username</td>
                    <td class="border px-4 py-2  text-gray-900">{{ $user->username ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2 font-bold bg-gray-100">Level</td>
                    <td class="border px-4 py-2  text-gray-900">{{ $user->level ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="border px-4 py-2 font-bold bg-gray-100">Kecamatan</td>
                    <td class="border px-4 py-2  text-gray-900">{{ $user->kecamatan->nama_kecamatan ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <td class="border px-4 py-2 font-bold bg-gray-100">Desa</td>
                    <td class="border px-4 py-2  text-gray-900">{{ $user->desa->nama_desa ?? '-' }}</td>
                </tr>
            </tbody>
        </table>
        <div class="mt-4">
            <a href="{{ route('user.index') }}"
                class="bg-blue-500 hoverbg-blue-700 text-white font-bold py-2 px-4">Kembali</a>
            <!-- edit dan delete user -->
            <a href="{{ route('user.edit', $user->id) }}"
                class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4">Edit</a>
            <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4">Delete</button>
            </form>
        </div>
    </div>
    @endsection