<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuestbookController extends Controller
{
    public function create(): View
    {
        return view('guestbook.create', ['visitTime' => now()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'instansi' => ['required', 'string', 'max:150'],
            'nomor_hp' => ['required', 'string', 'max:30'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'bertemu_dengan' => ['required', 'string', 'max:150'],
        ]);

        $visitTime = now();
        $validated['tanggal_kunjungan'] = $visitTime->toDateString();
        $validated['waktu_kunjungan'] = $visitTime->format('H:i:s');

        BukuTamu::create($validated);

        return to_route('guestbook.create')->with('success', 'Terima kasih. Data kunjungan Anda berhasil dikirim.');
    }
}
