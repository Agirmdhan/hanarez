<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpirePendingPenghuniTest extends TestCase
{
    use RefreshDatabase;

    public function test_expired_user_loses_room_and_room_becomes_available(): void
    {
        Kamar::ensureDefaultRooms();

        $kamar = Kamar::first();

        $user = User::factory()->create([
            'name' => 'Penghuni Expired',
            'email' => 'expired@example.com',
            'role' => 'penghuni',
            'status_pendaftaran' => 'pending',
            'payment_deadline' => now()->subDay(),
            'id_kamar' => $kamar->id_kamar,
        ]);

        $this->artisan('penghuni:expire-pending');

        $user->refresh();
        $this->assertSame('expired', $user->status_pendaftaran);
        $this->assertNull($user->id_kamar);
        $this->assertSame('Tersedia', $kamar->fresh()->status);
    }

    public function test_expired_user_not_showing_as_active_in_admin_dashboard(): void
    {
        Kamar::ensureDefaultRooms();

        User::factory()->create([
            'name' => 'Penghuni Aktif',
            'email' => 'aktif@example.com',
            'role' => 'penghuni',
            'status_pendaftaran' => 'aktif',
        ]);

        $user = User::factory()->create([
            'name' => 'Penghuni Expired',
            'email' => 'expired@example.com',
            'role' => 'penghuni',
            'status_pendaftaran' => 'expired',
        ]);

        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/dashboard');

        $response->assertSee('Penghuni Aktif');
        $response->assertDontSee('Penghuni Expired');
    }
}
