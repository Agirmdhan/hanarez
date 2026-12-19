<?php

use App\Models\Kamar;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Mengisi harga kamar yang masih 0 sesuai lokasi (harga yang sudah diatur admin tidak diubah).
    public function up(): void
    {
        foreach (Kamar::HARGA as $lokasi => $harga) {
            DB::table('kamars')
                ->where('lokasi', $lokasi)
                ->where('harga', 0)
                ->update(['harga' => $harga]);
        }
    }

    public function down(): void
    {
        //
    }
};
