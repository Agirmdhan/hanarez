<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class PenghuniController extends Controller
{
    public function destroy(User $penghuni): RedirectResponse
    {
        if ($penghuni->role !== 'penghuni') {
            abort(404);
        }

        $kamarId = $penghuni->id_kamar;

        $penghuni->update([
            'status' => 'nonaktif',
            'id_kamar' => null,
        ]);

        if ($kamarId) {
            Kamar::where('id_kamar', $kamarId)->update([
                'status' => 'Tersedia',
            ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Penghuni dinonaktifkan dan kamar dikembalikan ke Tersedia.');
    }

    public function reject(User $penghuni): RedirectResponse
    {
        if ($penghuni->role !== 'penghuni' || $penghuni->status_pendaftaran !== 'pending') {
            abort(404);
        }

        DB::transaction(function () use ($penghuni) {
            $kamarId = $penghuni->id_kamar;

            // Hapus tagihan calon penghuni (belum pernah diverifikasi)
            $penghuni->pembayarans()->delete();

            // Hapus akun calon penghuni
            $penghuni->delete();

            // Kamar dikembalikan ke Tersedia
            if ($kamarId) {
                Kamar::where('id_kamar', $kamarId)->update([
                    'status' => 'Tersedia',
                ]);
            }
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Calon penghuni ditolak dan datanya dihapus. Kamar dikembalikan ke Tersedia.');
    }
}
