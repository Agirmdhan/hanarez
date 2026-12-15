<?php

namespace Tests\Feature;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPendingApplicantTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_no_longer_sets_payment_deadline(): void
    {
        Kamar::ensureDefaultRooms();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'deadline@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'deadline@example.com',
            'status_pendaftaran' => 'pending',
            'payment_deadline' => null,
        ]);
    }

    public function test_admin_can_reject_pending_applicant_without_payment_proof(): void
    {
        Kamar::ensureDefaultRooms();

        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create([
            'name' => 'Dika',
            'role' => 'penghuni',
            'status_pendaftaran' => 'pending',
            'id_kamar' => 1,
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.penghuni.reject', $applicant));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('users', ['id_user' => $applicant->id_user]);
        $this->assertSame('Tersedia', Kamar::where('id_kamar', 1)->value('status'));
    }

    public function test_rejecting_pending_applicant_removes_its_payment_records(): void
    {
        Kamar::ensureDefaultRooms();

        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create([
            'role' => 'penghuni',
            'status_pendaftaran' => 'pending',
            'id_kamar' => 2,
        ]);

        Pembayaran::create([
            'id_user' => $applicant->id_user,
            'bulan' => now()->format('Y-m'),
            'nominal' => 1900000,
            'bukti_pembayaran' => 'bukti-pembayaran/bukti.png',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.penghuni.reject', $applicant));

        $this->assertDatabaseMissing('users', ['id_user' => $applicant->id_user]);
        $this->assertDatabaseMissing('pembayarans', ['id_user' => $applicant->id_user]);
        $this->assertSame('Tersedia', Kamar::where('id_kamar', 2)->value('status'));
    }

    public function test_admin_dashboard_shows_reject_button_when_proof_is_missing(): void
    {
        Kamar::ensureDefaultRooms();

        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Dika',
            'role' => 'penghuni',
            'status_pendaftaran' => 'pending',
            'id_kamar' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertSee('Tolak Calon Penghuni')
            ->assertDontSee('Terima Calon Penghuni');
    }

    public function test_admin_can_accept_pending_applicant_when_proof_and_document_exist(): void
    {
        Kamar::ensureDefaultRooms();

        $admin = User::factory()->create(['role' => 'admin']);
        $applicant = User::factory()->create([
            'role' => 'penghuni',
            'status_pendaftaran' => 'pending',
            'id_kamar' => 3,
            'syarat_ketentuan' => 'syarat-ketentuan/syarat.pdf',
        ]);

        $pembayaran = Pembayaran::create([
            'id_user' => $applicant->id_user,
            'bulan' => now()->format('Y-m'),
            'nominal' => 1900000,
            'bukti_pembayaran' => 'bukti-pembayaran/bukti.png',
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.pembayaran.verify', $pembayaran));

        $this->assertDatabaseHas('users', [
            'id_user' => $applicant->id_user,
            'status_pendaftaran' => 'aktif',
        ]);
        $this->assertSame('Terisi', Kamar::where('id_kamar', 3)->value('status'));
    }
}
