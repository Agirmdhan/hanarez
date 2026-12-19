<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function index(): View
    {
        Kamar::ensureDefaultRooms();

        $kamarPerLokasi = Kamar::urutkan(Kamar::with('penghuni')->get())->groupBy('lokasi');

        return view('admin.kamar.index', compact('kamarPerLokasi'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lokasi' => ['required', Rule::in(array_keys(Kamar::LOKASI))],
            'nomor_kamar' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kamars', 'nomor_kamar')->where('lokasi', $request->lokasi),
            ],
            'tipe' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
        ]);

        Kamar::create($data + ['status' => 'Tersedia']);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $data = $request->validate([
            'tipe' => ['sometimes', 'required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'fasilitas' => ['nullable', 'string', 'max:1000'],
        ]);

        // Status kamar diatur otomatis oleh alur pendaftaran/pembayaran, bukan dari form ini.
        $kamar->update($data);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar diperbarui.');
    }
}
