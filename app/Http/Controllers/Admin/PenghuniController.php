<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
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

        DB::transaction(function () use ($penghuni) {
            $kamar = $penghuni->kamar;

            // Tagihan yang belum dibayar ikut dibuang; pembayaran lunas tetap tersimpan di riwayat transaksi.
            Pembayaran::where('id_user', $penghuni->id_user)->where('status', 'menunggu')->delete();

            $penghuni->delete();

            if ($kamar && ! $kamar->users()->whereIn('status_pendaftaran', ['aktif', 'pending'])->exists()) {
                $kamar->update(['status' => 'Tersedia']);
            }
        });

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Akun penghuni berhasil dihapus dan kamar dikosongkan.');
    }
}
