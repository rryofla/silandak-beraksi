@extends('layouts.app')
@section('content')
@foreach($kecamatan as $kec)
<h1 class="text-center">Laporan Skore Kecamatan {{$kec->nama_kecamatan}}</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kecamatan</th>

        </tr>
    </thead>
    <tbody>
        @foreach($kecamatan as $kec)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$kec->nama_kecamatan}}</td>

        </tr>
        @endforeach
    </tbody>
</table>
@endforeach
@endsection