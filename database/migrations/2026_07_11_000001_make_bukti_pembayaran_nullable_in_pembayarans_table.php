<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tagihan dibuat sebelum bukti diunggah, jadi kolom ini harus boleh kosong.
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('bukti_pembayaran')->nullable()->change();
        });
    }

    public function down(): void
    {
        //
    }
};
