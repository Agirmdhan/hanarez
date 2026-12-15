<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::all();
        return view('admin.kamar.index', compact('kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|unique:kamars,nomor_kamar',
            'tipe' => 'required',
            'harga' => 'required|numeric',
        ]);

    \App\Models\Kamar::create([
        'nomor_kamar' => $request->nomor_kamar,
        'tipe' => $request->tipe,
        'harga' => $request->harga,
        'status' => 'Tersedia', // Default saat buat kamar baru
    ]);

    return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
}

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar' => ['required', 'string', 'unique:kamars,nomor_kamar,'.$kamar->id_kamar.',id_kamar'],
            'tipe' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'fasilitas' => ['nullable', 'string'],
            'status' => ['required', 'in:Tersedia,Dipesan,Terisi'],
        ]);

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Status kamar diperbarui.');
    }
}