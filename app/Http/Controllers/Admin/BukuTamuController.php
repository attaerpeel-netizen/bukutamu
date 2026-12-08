<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukuTamu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuTamuController extends Controller
{
    public function index(): View
    {
        return view('admin.buku-tamu.index', [
            'bukuTamu' => BukuTamu::query()->latest('tanggal_kunjungan')->latest('waktu_kunjungan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.buku-tamu.create', [
            'tanggalKunjungan' => now()->toDateString(),
            'waktuKunjungan' => now()->format('H:i'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'instansi' => ['required', 'string', 'max:150'],
            'nomor_hp' => ['required', 'string', 'max:30'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'bertemu_dengan' => ['required', 'string', 'max:150'],
            'tanggal_kunjungan' => ['required', 'date_format:Y-m-d'],
            'waktu_kunjungan' => ['required', 'date_format:H:i'],
        ]);

        $validated['waktu_kunjungan'] .= ':00';
        BukuTamu::create($validated);

        return to_route('admin.buku-tamu.index')->with('success', 'Data buku tamu berhasil ditambahkan.');
    }

    public function edit(BukuTamu $bukuTamu): View
    {
        return view('admin.buku-tamu.edit', compact('bukuTamu'));
    }

    public function update(Request $request, BukuTamu $bukuTamu): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'instansi' => ['required', 'string', 'max:150'],
            'nomor_hp' => ['required', 'string', 'max:30'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'bertemu_dengan' => ['required', 'string', 'max:150'],
            'tanggal_kunjungan' => ['required', 'date_format:Y-m-d'],
            'waktu_kunjungan' => ['required', 'date_format:H:i'],
        ]);

        $validated['waktu_kunjungan'] .= ':00';
        $bukuTamu->update($validated);

        return to_route('admin.buku-tamu.index')->with('success', 'Data buku tamu berhasil diperbarui.');
    }

    public function destroy(BukuTamu $bukuTamu): RedirectResponse
    {
        $bukuTamu->delete();

        return to_route('admin.buku-tamu.index')->with('success', 'Data buku tamu berhasil dihapus.');
    }
}
