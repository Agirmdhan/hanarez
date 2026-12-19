<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        Kamar::ensureDefaultRooms();

        $currentMonth = now()->format('Y-m');
        $kamars = Kamar::urutkan(Kamar::with([
            'penghuni.pembayaranTagihanAktif',
            'penghuni.pembayaranBulanIni',
            'penghuni.pembayarans' => fn ($query) => $query->orderByDesc('bulan'),
            'penghuni.laporans' => fn ($query) => $query->latest(),
        ])->get());

        // Akun yang belum membayar (pending) dan yang sudah lewat 1x24 jam (expired)
        $pendingUsers = User::with('kamar')
            ->where('role', 'penghuni')
            ->whereIn('status_pendaftaran', ['pending', 'expired'])
            ->orderBy('payment_deadline')
            ->get();

        return view('admin.dashboard', [
            'kamars' => $kamars,
            'pendingUsers' => $pendingUsers,
            'totalKamar' => $kamars->count(),
            'totalPenghuni' => Schema::hasColumn('users', 'status_pendaftaran')
                ? User::where('role', 'penghuni')->where('status_pendaftaran', 'aktif')->count()
                : User::where('role', 'penghuni')->count(),
            'pembayaranMenunggu' => Pembayaran::where('bulan', $currentMonth)
                ->where('status', 'menunggu')
                ->count(),
            'keluhanAktif' => Laporan::where('status', 'aktif')->count(),
        ]);
    }
}
