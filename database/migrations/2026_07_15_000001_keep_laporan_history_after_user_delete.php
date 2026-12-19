<?php

use App\Models\Kamar;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Riwayat keluhan harus tetap ada (untuk admin) walau akun penghuni dihapus.
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('nama_penghuni')->nullable()->after('id_kamar');
            $table->string('email_penghuni')->nullable()->after('nama_penghuni');
            $table->string('kamar_penghuni')->nullable()->after('email_penghuni');
        });

        DB::table('laporans')->orderBy('id_laporan')->get()->each(function ($row) {
            $user = $row->id_user ? DB::table('users')->where('id_user', $row->id_user)->first() : null;
            $kamar = $row->id_kamar ? Kamar::find($row->id_kamar) : null;

            DB::table('laporans')->where('id_laporan', $row->id_laporan)->update([
                'nama_penghuni' => $user?->nama,
                'email_penghuni' => $user?->email,
                'kamar_penghuni' => $kamar?->nama_lengkap,
            ]);
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->dropForeign('laporans_id_user_foreign');
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->change();
        });

        Schema::table('laporans', function (Blueprint $table) {
            $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        //
    }
};
