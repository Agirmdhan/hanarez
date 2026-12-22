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

        // Validasi bukti transfer untuk pembayaran pertama
        $validationRules = [];
        if ($isInitialPayment) {
            $validationRules['bukti_transfer'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'];
        }

        if (! $isInitialPayment) {
            $validationRules['bukti_pembayaran'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:5120'];
            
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

        $request->validate($validationRules);

        $buktiPath = null;
        if ($isInitialPayment && $request->hasFile('bukti_transfer')) {
            $buktiPath = $request->file('bukti_transfer')->store('bukti_transfer', 'public');
        } elseif (! $isInitialPayment && $request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        DB::transaction(function () use ($user, $buktiPath, $isInitialPayment) {
            if ($isInitialPayment) {
                if ($buktiPath) {
                    $user->update(['bukti_transfer' => $buktiPath]);
                }

                $dataBayar = [
                    'bukti_pembayaran' => $buktiPath,
                    'status' => 'menunggu',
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

                // Status tetap 'pending' sampai admin verify
            } else {
                $dataBayar = [
                    'bukti_pembayaran' => $buktiPath,
                    'status' => 'menunggu',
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
            }
        });

        $message = $isInitialPayment 
            ? 'Bukti transfer diterima. Admin akan memverifikasi dalam 1x24 jam.' 
            : 'Bukti transfer diterima. Admin akan memverifikasi dalam 1x24 jam.';

        return redirect()
            ->route($isInitialPayment ? 'penghuni.dashboard' : 'penghuni.riwayat-tagihan.index')
            ->with('success', $message);
    }
}
