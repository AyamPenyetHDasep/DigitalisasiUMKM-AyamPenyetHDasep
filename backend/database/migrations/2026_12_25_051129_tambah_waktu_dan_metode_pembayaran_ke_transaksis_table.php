<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dateTime('waktu_transaksi')
                ->nullable()
                ->after('tanggal_transaksi');

            $table->string('metode_pembayaran', 20)
                ->default('Tunai')
                ->after('waktu_transaksi');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'waktu_transaksi',
                'metode_pembayaran',
            ]);
        });
    }
};
