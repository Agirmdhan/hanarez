<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isInitialPayment = $user->status_pendaftaran === 'pending';

        if ($isInitialPayment && $user->payment_deadline && now()->gt($user->payment_deadline)) {
            return back()->withErrors(['error' => 'Waktu pembayaran sudah habis.']);
        }

        if (! $isInitialPayment) {
            $adaTagihanMenunggu = Pembayaran::where('id_user', $user->id_user)
                ->where('status', 'menunggu')
                ->exists();

            if (! $adaTagihanMenunggu && $user->kamar?->isTahunan()) {
                $tahunanBerlaku = Pembayaran::where('id_user', $user->id_user)
                    ->where('status', 'lunas')
                    ->where('bulan', '>=', now()->subMonths(11)->format('Y-m'))
                    ->exists();

                if ($tahunanBerlaku) {
                    return back()->withErrors(['error' => 'Pembayaran tahunan masih berlaku.']);
                }
            }

            $bulanIniLunas = Pembayaran::where('id_user', $user->id_user)
                ->where('bulan', now()->format('Y-m'))
                ->where('status', 'lunas')
                ->exists();

            if (! $adaTagihanMenunggu && $bulanIniLunas) {
                return back()->withErrors(['error' => 'Pembayaran bulan ini sudah lunas.']);
            }
        }

        // Gunakan file default dari storage/app/public/dokumen/
        $path = 'dokumen/default-bukti.png'; 
        $syaratKetentuanPath = 'dokumen/default-syarat.pdf';

        DB::transaction(function () use ($user, $path, $syaratKetentuanPath, $isInitialPayment) {
            if ($isInitialPayment && ! $user->syarat_ketentuan) {
                $user->update(['syarat_ketentuan' => $syaratKetentuanPath]);
            }

            $dataBayar = [
                'bukti_pembayaran' => $path,
                'status' => 'lunas',
                'verified_at' => now(),
            ];

            $tagihanMenunggu = Pembayaran::where('id_user', $user->id_user)
                ->where('status', 'menunggu')
                ->latest('bulan')
                ->first();

            if ($tagihanMenunggu) {
                $tagihanMenunggu->update($dataBayar);
            } else {
                Pembayaran::create($dataBayar + [
                    'id_user' => $user->id_user,
                    'bulan' => now()->format('Y-m'),
                    'nominal' => $user->kamar?->tagihan_bulanan ?? Kamar::NOMINAL_DEFAULT,
                ]);
            }

            if ($isInitialPayment) {
                $user->update([
                    'status_pendaftaran' => 'aktif',
                    'payment_completed_at' => now(),
                ]);

                Kamar::where('id_kamar', $user->id_kamar)->update(['status' => 'Terisi']);
            }
        });

        return redirect()
            ->route($isInitialPayment ? 'penghuni.dashboard' : 'penghuni.riwayat-tagihan.index')
            ->with('success', 'Pembayaran berhasil dikonfirmasi secara otomatis.');
    }
}
