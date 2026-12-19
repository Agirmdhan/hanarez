<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Menambah status 'proses' dan 'dibatalkan' pada laporan keluhan.
    // (Di database lama migrasi ini sudah tercatat; file ini dilengkapi agar instalasi baru tidak error.)
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE laporans MODIFY status ENUM('aktif','proses','selesai','dibatalkan') NOT NULL DEFAULT 'aktif'");
        }
    }

    public function down(): void
    {
        //
    }
};
