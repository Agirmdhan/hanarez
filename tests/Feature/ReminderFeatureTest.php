<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\User;
use App\Models\Pembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminder_creates_next_month_after_last_payment(): void
    {
        // Setup
        $admin = User::factory()->create(['role' => 'admin']);
        $kamar = Kamar::where('lokasi', 'Pancoran')->where('nomor_kamar', '1')->first() 
            ?? Kamar::create([
                'nomor_kamar' => '1',
                'lokasi' => 'Pancoran',
                'tipe' => 'Bulanan',
                'harga' => 1000000,
                'status' => 'tersedia',
            ]);
        
        $penghuni = User::factory()->create([
            'name' => 'agi',
            'email' => 'agi@example.com',
            'role' => 'penghuni',
            'status_pendaftaran' => 'aktif',
            'id_kamar' => $kamar->id_kamar,
        ]);

        // Januari 2027 sudah dibayar
        Pembayaran::create([
            'id_user' => $penghuni->id_user,
            'bulan' => '2027-01',
            'nominal' => $kamar->harga,
            'status' => 'lunas',
            'bukti_pembayaran' => 'dokumen/default-bukti.png',
        ]);

        // Klik tombol pengingat
        $this->actingAs($admin)
            ->post(route('admin.penghuni.remind', $penghuni))
            ->assertRedirect()
            ->assertSessionHas('success');

        // Verify: Tagihan 2027-02 dibuat (1 bulan setelah Januari yang sudah dibayar)
        $this->assertDatabaseHas('pembayarans', [
            'id_user' => $penghuni->id_user,
            'bulan' => '2027-02',
            'status' => 'menunggu',
            'nominal' => $kamar->harga,
        ]);

        // Verify: Januari tetap utuh
        $this->assertDatabaseHas('pembayarans', [
            'id_user' => $penghuni->id_user,
            'bulan' => '2027-01',
            'status' => 'lunas',
        ]);

        // Test: Klik lagi buat tagihan Maret
        $this->actingAs($admin)
            ->post(route('admin.penghuni.remind', $penghuni))
            ->assertRedirect()
            ->assertSessionHas('success');

        // Verify: Tagihan 2027-03 dibuat
        $this->assertDatabaseHas('pembayarans', [
            'id_user' => $penghuni->id_user,
            'bulan' => '2027-03',
            'status' => 'menunggu',
            'nominal' => $kamar->harga,
        ]);
    }

    public function test_cannot_send_reminder_to_invalid_penghuni(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Non-penghuni
        $nonPenghuni = User::factory()->create(['role' => 'admin']);
        
        $this->actingAs($admin)
            ->post(route('admin.penghuni.remind', $nonPenghuni))
            ->assertSessionHas('error', 'Penghuni tidak valid.');
    }
}
