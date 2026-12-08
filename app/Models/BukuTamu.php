<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuTamu extends Model
{
    protected $table = 'buku_tamu';

    protected $fillable = [
        'nama_lengkap',
        'instansi',
        'nomor_hp',
        'keperluan',
        'bertemu_dengan',
        'tanggal_kunjungan',
        'waktu_kunjungan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }
}
