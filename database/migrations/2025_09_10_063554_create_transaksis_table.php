<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_outlet');
            $table->string('kode_invoice',100)->unique();
            $table->unsignedBigInteger('id_member');
            $table->datetime('tanggal');
            $table->datetime('batas_waktu');
            $table->datetime('tanggal_bayar')->nullable();
            $table->double('biaya_tambahan')->default(0);
            $table->double('diskon')->default(0);
            $table->integer('pajak')->default(0);
            $table->enum('status', ['baru','proses','selesai','diambil'])->default('baru');
            $table->enum('dibayar', ['dibayar','belum_dibayar',])->default('belum_dibayar');
            $table->unsignedBigInteger('id_user');
            $table->timestamps();

            $table->foreign('id_outlet')->references('id')->on('outlets')->onDelete('cascade');
            $table->foreign('id_member')->references('id')->on('members')->onDelete('cascade');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
