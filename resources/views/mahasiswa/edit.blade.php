@extends('layout.layout')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="card">
    <div class="card-body">
        <h4>Edit Mahasiswa</h4>

        <form method="POST" action="/mahasiswa/update/{{ $index }}">
            @csrf

            <label>Nama</label>
            <input type="text" name="nama" value="{{ $data['nama'] }}" class="form-control">

            <label>NIM</label>
            <input type="text" name="nim" value="{{ $data['nim'] }}" class="form-control">

            <label>Jenis Kelamin</label>
            <input type="text" name="jenis_kelamin" value="{{ $data['jenis_kelamin'] }}" class="form-control">

            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="{{ $data['tanggal_lahir'] }}" class="form-control">

            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ $data['tempat_lahir'] }}" class="form-control">

            <label>Prodi</label>
            <input type="text" name="prodi" value="{{ $data['prodi'] }}" class="form-control">

            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>

@endsection