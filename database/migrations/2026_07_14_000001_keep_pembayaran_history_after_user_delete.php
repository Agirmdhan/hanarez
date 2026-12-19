<?php

use App\Models\Kamar;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Riwayat transaksi harus tetap ada walau akun penghuni dihapus admin.
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('nama_penghuni')->nullable()->after('id_user');
            $table->string('email_penghuni')->nullable()->after('nama_penghuni');
            $table->string('kamar_penghuni')->nullable()->after('email_penghuni');
        });

        DB::table('pembayarans')->orderBy('id_pembayaran')->get()->each(function ($row) {
            $user = $row->id_user ? DB::table('users')->where('id_user', $row->id_user)->first() : null;

            if (! $user) {
                return;
            }

            DB::table('pembayarans')->where('id_pembayaran', $row->id_pembayaran)->update([
                'nama_penghuni' => $user->nama,
                'email_penghuni' => $user->email,
                'kamar_penghuni' => $user->id_kamar ? Kamar::find($user->id_kamar)?->nama_lengkap : null,
            ]);
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->dropForeign('pembayarans_id_user_foreign');
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')->nullable()->change();
        });

        Schema::table('pembayarans', function (Blueprint $table) {
            $table->foreign('id_user')->references('id_user')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        //
    }
};
