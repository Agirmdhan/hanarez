<?php

namespace Tests\Feature;

use App\Models\Kamar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KamarLockTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_sets_kamar_status_dipesan(): void
    {
        Kamar::ensureDefaultRooms();

        $kamar = Kamar::first();

        $this->post('/register', [
            'name' => 'Penghuni Baru',
            'email' => 'baru@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'kamar_id' => $kamar->id_kamar,
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baru@example.com',
            'id_kamar' => $kamar->id_kamar,
        ]);
        $this->assertSame('Dipesan', $kamar->fresh()->status);
    }

    public function test_two_registers_cannot_claim_same_room(): void
    {
        Kamar::ensureDefaultRooms();

        $kamar = Kamar::first();

        $this->post('/register', [
            'name' => 'Penghuni Pertama',
            'email' => 'pertama@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'kamar_id' => $kamar->id_kamar,
        ]);

        $this->assertSame('Dipesan', $kamar->fresh()->status);

        $response = $this->post('/register', [
            'name' => 'Penghuni Kedua',
            'email' => 'kedua@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'kamar_id' => $kamar->id_kamar,
        ]);

        $this->assertDatabaseMissing('users', [
            'email' => 'kedua@example.com',
        ]);
    }
}