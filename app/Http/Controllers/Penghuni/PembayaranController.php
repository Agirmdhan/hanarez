<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\File;

class PembayaranController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isInitialPayment = $user->status_pendaftaran === 'pending';

        $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:png', 'max:2048'],
            'syarat_ketentuan' => [
                $isInitialPayment && ! $user->syarat_ketentuan ? 'required' : 'nullable',
                File::types(['pdf', 'doc', 'docx'])->max(5 * 1024),
            ],
        ], [
            'syarat_ketentuan.required' => 'Dokumen syarat dan ketentuan yang sudah diisi wajib diunggah.',
            'syarat_ketentuan.max' => 'Ukuran dokumen syarat dan ketentuan maksimal 5 MB.',
        ]);

        if ($isInitialPayment && $user->payment_deadline && now()->gt($user->payment_deadline)) {
            return back()->withErrors([
                'bukti_pembayaran' => 'Waktu pembayaran sudah habis.',
            ]);
        }

        if (! $isInitialPayment) {
            $adaTagihanMenunggu = Pembayaran::where('id_user', $user->id_user)
                ->where('status', 'menunggu')
                ->exists();

            // Rumah Besar dibayar tahunan: pembayaran berlaku 12 bulan.
            if (! $adaTagihanMenunggu && $user->kamar?->isTahunan()) {
                $tahunanBerlaku = Pembayaran::where('id_user', $user->id_user)
                    ->where('status', 'lunas')
                    ->where('bulan', '>=', now()->subMonths(11)->format('Y-m'))
                    ->exists();

                if ($tahunanBerlaku) {
                    return back()->withErrors([
                        'bukti_pembayaran' => 'Pembayaran tahunan Rumah Besar masih berlaku (12 bulan sejak pembayaran terakhir).',
                    ]);
                }
            }

            $bulanIniLunas = Pembayaran::where('id_user', $user->id_user)
                ->where('bulan', now()->format('Y-m'))
                ->where('status', 'lunas')
                ->exists();

            if (! $adaTagihanMenunggu && $bulanIniLunas) {
                return back()->withErrors([
                    'bukti_pembayaran' => 'Pembayaran bulan ini sudah lunas.',
                ]);
            }
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        $syaratKetentuanPath = $request->file('syarat_ketentuan')
            ?->store('syarat-ketentuan', 'public');

        DB::transaction(function () use ($user, $path, $syaratKetentuanPath, $isInitialPayment) {
            if ($syaratKetentuanPath) {
                $user->update(['syarat_ketentuan' => $syaratKetentuanPath]);
            }

            // Pembayaran otomatis lunas begitu bukti diunggah, tanpa persetujuan admin.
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

        if ($isInitialPayment) {
            return redirect()
                ->route('penghuni.dashboard')
                ->with('success', 'Pembayaran berhasil. Akun Anda sudah aktif sebagai penghuni.');
        }

        return redirect()
            ->route('penghuni.riwayat-tagihan.index')
            ->with('success', 'Pembayaran berhasil dicatat sebagai lunas.');
    }
}
