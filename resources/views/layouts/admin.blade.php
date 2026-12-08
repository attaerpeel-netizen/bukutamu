<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Administrasi buku tamu perusahaan">
    <title>@yield('title') - Buku Tamu</title>
    @if (request()->routeIs('admin.dashboard', 'admin.buku-tamu.index'))
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    @endif
    <link href="/startbootstrap-sb-admin-gh-pages/css/styles.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Buku Tamu</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button" aria-label="Buka atau tutup menu">
            <i class="fas fa-bars"></i>
        </button>
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item">
                <span class="nav-link"><i class="fas fa-book-open fa-fw"></i> Buku Tamu</span>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Menu</div>
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.buku-tamu.*') ? 'active' : '' }}" href="{{ route('admin.buku-tamu.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                            Buku Tamu
                        </a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    Buku Tamu Perusahaan
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @yield('content')
                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="small text-muted">Buku Tamu Perusahaan</div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="/startbootstrap-sb-admin-gh-pages/js/scripts.js"></script>
    @if (request()->routeIs('admin.dashboard', 'admin.buku-tamu.index'))
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const table = document.getElementById('datatablesSimple');
                if (table) {
                    new simpleDatatables.DataTable(table);
                }
            });
        </script>
    @endif
    @if (request()->routeIs('admin.dashboard'))
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                const labels = @json($chartLabels);
                const visits = @json($chartData);
                const area = document.getElementById('myAreaChart');
                const bars = document.getElementById('myBarChart');

                if (area) {
                    new Chart(area, {
                        type: 'line',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Kunjungan',
                                data: visits,
                                lineTension: 0.3,
                                backgroundColor: 'rgba(42, 100, 87, 0.14)',
                                borderColor: '#2a6457',
                                pointBackgroundColor: '#2a6457',
                                pointBorderColor: '#fff',
                                pointRadius: 4,
                                borderWidth: 2,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            legend: { display: false },
                            scales: {
                                xAxes: [{ gridLines: { display: false } }],
                                yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(38, 52, 69, 0.08)' } }],
                            },
                        },
                    });
                }

                if (bars) {
                    new Chart(bars, {
                        type: 'bar',
                        data: {
                            labels,
                            datasets: [{
                                label: 'Kunjungan',
                                data: visits,
                                backgroundColor: '#a8c1ad',
                                borderColor: '#567c68',
                                borderWidth: 1,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            legend: { display: false },
                            scales: {
                                xAxes: [{ gridLines: { display: false } }],
                                yAxes: [{ ticks: { beginAtZero: true, precision: 0 }, gridLines: { color: 'rgba(38, 52, 69, 0.08)' } }],
                            },
                        },
                    });
                }
            });
        </script>
    @endif
</body>
</html>
