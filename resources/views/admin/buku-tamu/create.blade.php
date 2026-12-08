@extends('layouts.admin')

@section('title', 'Tambah Buku Tamu')

@section('content')
    <h1 class="mt-4">Tambah Buku Tamu</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.buku-tamu.index') }}">Buku Tamu</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-plus me-1"></i> Catat Kunjungan Baru</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.buku-tamu.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="nama_lengkap">Nama Lengkap</label>
                    <input class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" maxlength="150" required>
                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="instansi">Instansi</label>
                    <input class="form-control @error('instansi') is-invalid @enderror" id="instansi" name="instansi" value="{{ old('instansi') }}" maxlength="150" required>
                    @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="nomor_hp">Nomor HP</label>
                    <input class="form-control @error('nomor_hp') is-invalid @enderror" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp') }}" maxlength="30" required>
                    @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="keperluan">Keperluan</label>
                    <textarea class="form-control @error('keperluan') is-invalid @enderror" id="keperluan" name="keperluan" rows="3" maxlength="1000" required>{{ old('keperluan') }}</textarea>
                    @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="bertemu_dengan">Bertemu Dengan</label>
                    <input class="form-control @error('bertemu_dengan') is-invalid @enderror" id="bertemu_dengan" name="bertemu_dengan" value="{{ old('bertemu_dengan') }}" maxlength="150" required>
                    @error('bertemu_dengan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="tanggal_kunjungan">Tanggal Kunjungan</label>
                        <input class="form-control @error('tanggal_kunjungan') is-invalid @enderror" id="tanggal_kunjungan" name="tanggal_kunjungan" type="date" value="{{ old('tanggal_kunjungan', $tanggalKunjungan) }}" required>
                        @error('tanggal_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="waktu_kunjungan">Waktu Kunjungan</label>
                        <input class="form-control @error('waktu_kunjungan') is-invalid @enderror" id="waktu_kunjungan" name="waktu_kunjungan" type="time" value="{{ old('waktu_kunjungan', $waktuKunjungan) }}" required>
                        @error('waktu_kunjungan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <a class="btn btn-secondary" href="{{ route('admin.buku-tamu.index') }}">Batal</a>
                <button class="btn btn-primary" type="submit">Simpan Buku Tamu</button>
            </form>
        </div>
    </div>
@endsection
