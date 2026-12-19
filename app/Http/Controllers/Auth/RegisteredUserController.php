<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $selectedKamarId = $request->query('kamar');
        $kamars = Kamar::urutkan(Kamar::query()->where('status', 'Tersedia')->get());

        return view('auth.register', compact('kamars', 'selectedKamarId'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (Schema::hasTable('kamars')) {
            Kamar::ensureDefaultRooms();
        }

        if (Schema::hasTable('kamars') && ! Kamar::where('status', 'Tersedia')->exists()) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Semua kamar sedang penuh.']);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'kamar_id' => ['required', 'exists:kamars,id_kamar'],
        ]);

        DB::transaction(function () use ($request) {
            // Kamar yang dipilih dikunci supaya tidak dipesan dua orang sekaligus.
            if ($request->filled('kamar_id')) {
                $kamar = Kamar::where('id_kamar', $request->kamar_id)
                    ->where('status', 'Tersedia')
                    ->lockForUpdate()
                    ->first();
            } else {
                $heldRoomIds = User::whereNotNull('id_kamar')
                    ->whereIn('status_pendaftaran', ['aktif', 'pending'])
                    ->pluck('id_kamar')
                    ->all();

                $kamar = Kamar::where('status', 'Tersedia')
                    ->whereNotIn('id_kamar', $heldRoomIds)
                    ->orderBy('id_kamar')
                    ->lockForUpdate()
                    ->first();
            }

            if (! $kamar) {
                throw ValidationException::withMessages([
                    'email' => 'Kamar yang dipilih sudah tidak tersedia.',
                ]);
            }

            $user = User::create([
                'name' => $request->name,
                'id_kamar' => $kamar->id_kamar,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'penghuni',
                'status' => 'aktif',
                'status_pendaftaran' => 'pending',
                'payment_deadline' => now()->addHours(User::PAYMENT_WINDOW_HOURS),
            ]);

            // Kamar ditahan selama masa pembayaran 1x24 jam.
            $kamar->update(['status' => 'Dipesan']);

            // Tagihan awal langsung dibuat agar tampil di dashboard penghuni.
            Pembayaran::create([
                'id_user' => $user->id_user,
                'bulan' => now()->format('Y-m'),
                'nominal' => $kamar->tagihan_bulanan,
                'status' => 'menunggu',
            ]);

            event(new Registered($user));

            // Langsung login, pembayaran dilakukan dari dashboard.
            Auth::login($user);
        });

        return redirect()
            ->route('penghuni.dashboard')
            ->with('success', 'Registrasi berhasil. Selesaikan pembayaran di dashboard dalam 1x24 jam, jika tidak akun Anda akan otomatis keluar dan dinonaktifkan.');
    }
}
