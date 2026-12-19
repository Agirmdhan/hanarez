<?php

use App\Models\Kamar;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('kamars', 'lokasi')) {
            Schema::table('kamars', function (Blueprint $table) {
                $table->string('lokasi')->default('Pancoran')->after('nomor_kamar');
            });
        }

        // Nomor kamar kini unik per lokasi, bukan unik global.
        if (Schema::hasIndex('kamars', 'kamars_nomor_kamar_unique')) {
            Schema::table('kamars', function (Blueprint $table) {
                $table->dropUnique('kamars_nomor_kamar_unique');
            });
        }

        if (! Schema::hasIndex('kamars', 'kamars_lokasi_nomor_kamar_unique')) {
            Schema::table('kamars', function (Blueprint $table) {
                $table->unique(['lokasi', 'nomor_kamar'], 'kamars_lokasi_nomor_kamar_unique');
            });
        }

        // Kamar lama 1-6 otomatis menjadi Pancoran 1-6 (penghuni lama ikut).

        // Lengkapi kamar: Pancoran 6, Tebet 7, Cikarang 3, dan 1 Rumah Besar.
        Kamar::ensureDefaultRooms();
    }

    public function down(): void
    {
        //
    }
};
