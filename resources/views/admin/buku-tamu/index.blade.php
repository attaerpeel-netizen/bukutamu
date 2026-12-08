@extends('layouts.admin')

@section('title', 'Buku Tamu')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mt-4 mb-2">
        <h1 class="mb-2">Buku Tamu</h1>
        <a class="btn btn-primary mb-2" href="{{ route('admin.buku-tamu.create') }}">
            <i class="fas fa-plus me-1"></i> Tambah Buku Tamu
        </a>
    </div>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Buku Tamu</li>
    </ol>

    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Kunjungan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Instansi</th>
                            <th>Nomor HP</th>
                            <th>Keperluan</th>
                            <th>Bertemu Dengan</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Waktu Kunjungan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bukuTamu as $index => $tamu)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $tamu->nama_lengkap }}</td>
                                <td>{{ $tamu->instansi }}</td>
                                <td>{{ $tamu->nomor_hp }}</td>
                                <td>{{ $tamu->keperluan }}</td>
                                <td>{{ $tamu->bertemu_dengan }}</td>
                                <td>{{ $tamu->tanggal_kunjungan->format('d/m/Y') }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($tamu->waktu_kunjungan)->format('H:i') }}</td>
                                <td class="text-nowrap">
                                    <a class="btn btn-primary btn-sm" href="{{ route('admin.buku-tamu.edit', $tamu) }}">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.buku-tamu.destroy', $tamu) }}" onsubmit="return confirm('Hapus data buku tamu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($bukuTamu->isEmpty())
                    <p class="text-muted text-center mb-0 mt-3">Belum ada data kunjungan.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
