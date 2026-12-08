@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between mt-4 mb-2">
        <h1 class="mb-2">Dashboard</h1>
        <a class="btn btn-primary mb-2" href="{{ route('admin.buku-tamu.create') }}">
            <i class="fas fa-plus me-1"></i> Tambah Buku Tamu
        </a>
    </div>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Total Seluruh Tamu: <strong>{{ $totalTamu }}</strong></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">Seluruh data kunjungan</span>
                    <div class="small text-white"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Tamu Hari Ini: <strong>{{ $tamuHariIni }}</strong></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">Kunjungan hari ini</span>
                    <div class="small text-white"><i class="fas fa-calendar-day"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Kunjungan Bulan Ini: <strong>{{ $kunjunganBulanIni }}</strong></div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <span class="small text-white">Bulan berjalan</span>
                    <div class="small text-white"><i class="fas fa-calendar-alt"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-area me-1"></i>
                    Tren Kunjungan
                </div>
                <div class="card-body">
                    <div style="height: 280px">
                        <canvas id="myAreaChart" aria-label="Grafik tren kunjungan enam bulan terakhir" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-chart-bar me-1"></i>
                    Kunjungan per Bulan
                </div>
                <div class="card-body">
                    <div style="height: 280px">
                        <canvas id="myBarChart" aria-label="Grafik jumlah kunjungan enam bulan terakhir" role="img"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="fas fa-table me-1"></i> Kunjungan Terbaru</span>
            <a class="small" href="{{ route('admin.buku-tamu.index') }}">Lihat semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>Nama Lengkap</th>
                            <th>Instansi</th>
                            <th>Nomor HP</th>
                            <th>Keperluan</th>
                            <th>Bertemu Dengan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bukuTamuTerbaru as $tamu)
                            <tr>
                                <td>{{ $tamu->nama_lengkap }}</td>
                                <td>{{ $tamu->instansi }}</td>
                                <td>{{ $tamu->nomor_hp }}</td>
                                <td>{{ $tamu->keperluan }}</td>
                                <td>{{ $tamu->bertemu_dengan }}</td>
                                <td>{{ $tamu->tanggal_kunjungan->format('d/m/Y') }}</td>
                                <td>{{ \Illuminate\Support\Carbon::parse($tamu->waktu_kunjungan)->format('H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($bukuTamuTerbaru->isEmpty())
                    <p class="text-muted text-center mb-0 mt-3">Belum ada data kunjungan.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
