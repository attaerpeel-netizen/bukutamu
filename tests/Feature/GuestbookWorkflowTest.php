<?php

namespace Tests\Feature;

use App\Models\BukuTamu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_guestbook_has_no_admin_navigation_and_stores_server_timestamp(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(10, 30));

        $this->get('/')
            ->assertOk()
            ->assertSee('Kirim Buku Tamu')
            ->assertSee('Buku Tamu Perusahaan')
            ->assertSee('office-lobby.mp4')
            ->assertSee('<video', false)
            ->assertSee('featureMessage')
            ->assertSee('window.setInterval(showNextFeature, 5000)')
            ->assertSee('mengarahkan Anda dengan baik')
            ->assertDontSee('Admin');

        $this->assertFileExists(public_path('videos/office-lobby.mp4'));
        $this->assertFileExists(public_path('videos/office-lobby-poster.jpg'));

        $this->post('/buku-tamu', $this->guestData())
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('buku_tamu', [
            'nama_lengkap' => 'Ayu Rahma',
            'instansi' => 'Contoh Perusahaan',
            'tanggal_kunjungan' => '2026-12-02 00:00:00',
            'waktu_kunjungan' => '10:30:00',
        ]);
    }

    public function test_guestbook_rejects_invalid_input(): void
    {
        $this->from('/')
            ->post('/buku-tamu', ['nama_lengkap' => ''])
            ->assertRedirect('/')
            ->assertSessionHasErrors([
                'nama_lengkap',
                'instansi',
                'nomor_hp',
                'keperluan',
                'bertemu_dengan',
            ]);

        $this->assertDatabaseCount('buku_tamu', 0);
    }

    public function test_admin_dashboard_and_guestbook_crud_work_without_login(): void
    {
        $this->get(route('admin.buku-tamu.create'))
            ->assertOk()
            ->assertSee('Catat Kunjungan Baru')
            ->assertSee('Simpan Buku Tamu');

        $this->post(route('admin.buku-tamu.store'), [
            ...$this->guestData(),
            'tanggal_kunjungan' => now()->toDateString(),
            'waktu_kunjungan' => now()->format('H:i'),
        ])->assertRedirect(route('admin.buku-tamu.index'))
            ->assertSessionHas('success');

        $this->post('/buku-tamu', $this->guestData())
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $this->get('/admin/login')->assertNotFound();

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Total Seluruh Tamu: <strong>2</strong>', false)
            ->assertSee('Tamu Hari Ini: <strong>2</strong>', false)
            ->assertSee('Kunjungan Bulan Ini: <strong>2</strong>', false)
            ->assertSee('Tren Kunjungan')
            ->assertSee('Kunjungan per Bulan')
            ->assertSee('Kunjungan Terbaru')
            ->assertSee('datatablesSimple')
            ->assertSee('Ayu Rahma')
            ->assertSee('Tambah Buku Tamu')
            ->assertDontSee('Tiger Nixon')
            ->assertDontSee('Area Chart Example')
            ->assertDontSee('DataTable Example');

        $visitor = BukuTamu::firstOrFail();
        $this->get('/admin/buku-tamu')
            ->assertOk()
            ->assertSee('Ayu Rahma')
            ->assertSee('datatablesSimple')
            ->assertSee('Bertemu Dengan');

        $this->get(route('admin.buku-tamu.edit', $visitor))
            ->assertOk()
            ->assertSee('Perbarui Data Kunjungan')
            ->assertSee('Ayu Rahma');

        $this->put(route('admin.buku-tamu.update', $visitor), [
            ...$this->guestData(),
            'nama_lengkap' => 'Ayu Rahma Updated',
            'tanggal_kunjungan' => $visitor->tanggal_kunjungan->format('Y-m-d'),
            'waktu_kunjungan' => '11:45',
        ])->assertRedirect(route('admin.buku-tamu.index'));

        $this->assertDatabaseHas('buku_tamu', [
            'id' => $visitor->id,
            'nama_lengkap' => 'Ayu Rahma Updated',
            'waktu_kunjungan' => '11:45:00',
        ]);

        $this->delete(route('admin.buku-tamu.destroy', $visitor))
            ->assertRedirect(route('admin.buku-tamu.index'));

        $this->assertDatabaseMissing('buku_tamu', ['id' => $visitor->id]);
    }

    /**
     * @return array<string, string>
     */
    private function guestData(): array
    {
        return [
            'nama_lengkap' => 'Ayu Rahma',
            'instansi' => 'Contoh Perusahaan',
            'nomor_hp' => '081234567890',
            'keperluan' => 'Pertemuan bisnis',
            'bertemu_dengan' => 'Budi Santoso',
        ];
    }
}
