<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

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
}
