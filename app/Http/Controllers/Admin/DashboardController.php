<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();
        $chartMonths = collect(range(5, 0))->map(function (int $monthsAgo) use ($now): array {
            $month = $now->copy()->startOfMonth()->subMonths($monthsAgo);

            return [
                'label' => $month->format('M'),
                'count' => BukuTamu::whereYear('tanggal_kunjungan', $month->year)
                    ->whereMonth('tanggal_kunjungan', $month->month)
                    ->count(),
            ];
        });

        return view('admin.dashboard', [
            'totalTamu' => BukuTamu::count(),
            'tamuHariIni' => BukuTamu::whereDate('tanggal_kunjungan', $now->toDateString())->count(),
            'kunjunganBulanIni' => BukuTamu::whereYear('tanggal_kunjungan', $now->year)
                ->whereMonth('tanggal_kunjungan', $now->month)
                ->count(),
            'chartLabels' => $chartMonths->pluck('label'),
            'chartData' => $chartMonths->pluck('count'),
            'bukuTamuTerbaru' => BukuTamu::query()
                ->latest('tanggal_kunjungan')
                ->latest('waktu_kunjungan')
                ->limit(5)
                ->get(),
        ]);
    }
}
