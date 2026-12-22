<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\PenghuniController as AdminPenghuniController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\LaporanKeuanganController;
use App\Http\Controllers\Admin\RiwayatKeluhanController as AdminRiwayatKeluhanController;
use App\Http\Controllers\Admin\ReminderController;

use App\Http\Controllers\Penghuni\LaporanController as PenghuniLaporanController;
use App\Http\Controllers\Penghuni\PembayaranController as PenghuniPembayaranController;
use App\Http\Controllers\Penghuni\PengumumanController as PenghuniPengumumanController;
use App\Http\Controllers\Penghuni\RiwayatKeluhanController as PenghuniRiwayatKeluhanController;
use App\Http\Controllers\Penghuni\RiwayatTagihanController;
use App\Http\Controllers\ProfileController;
use App\Models\Kamar;

Route::get('/syarat-ketentuan', function () {
    return view('syarat-ketentuan');
})->name('syarat-ketentuan');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/', function () {
    if (\Illuminate\Support\Facades\Schema::hasTable('kamars')) {
        \App\Models\Kamar::ensureDefaultRooms();

        $kamars = Kamar::urutkan(Kamar::all());
    } else {
        $kamars = collect();
    }

    return view('welcome', compact('kamars'));
});


// 2. Rute Profile (BAGIAN INI YANG KURANG)
Route::middleware(['auth', 'payment.active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. Rute Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/kamar', [KamarController::class, 'index'])->name('admin.kamar.index');
    Route::post('/kamar', [KamarController::class, 'store'])->name('admin.kamar.store');
    Route::put('/kamar/{kamar}', [KamarController::class, 'update'])->name('admin.kamar.update');
    Route::patch('/laporan/{laporan}/proses', [AdminLaporanController::class, 'proses'])->name('admin.laporan.proses');
    Route::patch('/laporan/{laporan}/selesai', [AdminLaporanController::class, 'selesai'])->name('admin.laporan.selesai');
    Route::post('/penghuni/{penghuni}/remind', [ReminderController::class, 'remind'])->name('admin.penghuni.remind');

    Route::patch('/laporan/{laporan}/batalkan', [AdminLaporanController::class, 'batalkan'])->name('admin.laporan.batalkan');
    Route::delete('/penghuni/{penghuni}', [AdminPenghuniController::class, 'destroy'])->name('admin.penghuni.destroy');

    Route::get('/pengumuman', [AdminPengumumanController::class, 'index'])->name('admin.pengumuman.index');
    Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])->name('admin.laporan-keuangan.index');
    Route::get('/laporan-keuangan/export', [LaporanKeuanganController::class, 'export'])->name('admin.laporan-keuangan.export');
    Route::get('/riwayat-keluhan', [AdminRiwayatKeluhanController::class, 'index'])->name('admin.riwayat-keluhan.index');
    Route::get('/riwayat-keluhan/export', [AdminRiwayatKeluhanController::class, 'export'])->name('admin.riwayat-keluhan.export');
    Route::get('/laporan-keuangan/cetak', [LaporanKeuanganController::class, 'cetak'])->name('admin.laporan-keuangan.cetak');
    Route::post('/pengumuman', [AdminPengumumanController::class, 'store'])->name('admin.pengumuman.store');
    Route::delete('/pengumuman/{pengumuman}', [AdminPengumumanController::class, 'destroy'])->name('admin.pengumuman.destroy');

    Route::get('/galeri', [AdminGaleriController::class, 'index'])->name('admin.galeri.index');
    Route::post('/galeri', [AdminGaleriController::class, 'store'])->name('admin.galeri.store');
    Route::delete('/galeri/{galeri}', [AdminGaleriController::class, 'destroy'])->name('admin.galeri.destroy');
    Route::patch('/pembayaran/{pembayaran}/verify', [App\Http\Controllers\Admin\PembayaranController::class, 'verify'])->name('admin.pembayaran.verify');
    Route::patch('/pembayaran/{pembayaran}/reject', [App\Http\Controllers\Admin\PembayaranController::class, 'reject'])->name('admin.pembayaran.reject');

});

// 4. Rute Penghuni
Route::middleware(['auth', 'role:penghuni', 'payment.active'])->prefix('penghuni')->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Cari tagihan aktif = pembayaran status 'menunggu' terbaru
        // Bisa dari bulan ini (aktivasi) atau bulan depan (setelah remind)
        $tagihanAktif = $user->pembayarans()
            ->where('status', 'menunggu')
            ->orderByDesc('bulan')
            ->first();

        // Jika ada tagihan aktif, pakai itu sebagai pembayaran yang ditampilkan
        // Jika tidak ada, pakai pembayaran bulan ini (mungkin lunas)
        $pembayaranBulanIni = $tagihanAktif ?? $user->pembayaranBulanIni;
        $pengumumen = \App\Models\Pengumuman::aktif()
            ->with('user')
            ->latest()
            ->get();

        return view('penghuni.dashboard', [
            'pembayaranBulanIni' => $pembayaranBulanIni,
            'tagihanAktif' => $tagihanAktif,
            'laporanAktif' => $user->laporanAktif()->latest()->get(),
            'laporanTerkirim' => $user->laporans()->count(),
            'nominalTagihan' => $user->kamar?->tagihan_bulanan ?? Kamar::NOMINAL_DEFAULT,
            'pengumumen' => $pengumumen,
        ]);
    })->name('penghuni.dashboard');

    Route::get('/pengumuman', [PenghuniPengumumanController::class, 'index'])->name('penghuni.pengumuman.index');
    Route::get('/riwayat-tagihan', [RiwayatTagihanController::class, 'index'])->name('penghuni.riwayat-tagihan.index');
    Route::get('/riwayat-keluhan', [PenghuniRiwayatKeluhanController::class, 'index'])->name('penghuni.riwayat-keluhan.index');
    Route::post('/pembayaran', [PenghuniPembayaranController::class, 'store'])->name('penghuni.pembayaran.store');
    Route::post('/laporan', [PenghuniLaporanController::class, 'store'])->name('penghuni.laporan.store');
});

// 5. Rute Autentikasi
require __DIR__.'/auth.php';

// Rute Jembatan (Fix untuk error sebelumnya)
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('penghuni.dashboard');
})->middleware(['auth', 'payment.active'])->name('dashboard');

