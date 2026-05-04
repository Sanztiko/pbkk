@extends('layout.layout')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title">Data Mahasiswa</h4>

                        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
                            + Input Mahasiswa
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered zero-configuration">
                            <thead>
                                <tr>
                                    <th>Mahasiswa</th>
                                    <th>Lahir</th>
                                    <th>Program Studi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mahasiswa as $index => $m)
                                    <tr>
                                        <td>
                                            {{ $m['nama'] }} <br>
                                            <small>{{ $m['nim'] }}</small>
                                        </td>
                                        <td>
                                            {{ $m['tempat_lahir'] }}, {{ $m['tgl_lahir'] }} <br>
                                            <small>{{ $m['jenis_kelamin'] }}</small>
                                        </td>
                                        <td>
                                            {{ $m['prodi']['fakultas'] ?? '-' }} <br>
                                            <small>{{ $m['prodi']['nama_prodi'] ?? '-' }}</small>
                                        </td>

                                        <td>
                                            <a href="/mahasiswa/edit/{{ $index }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="/mahasiswa/delete/{{ $index }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">Belum ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
