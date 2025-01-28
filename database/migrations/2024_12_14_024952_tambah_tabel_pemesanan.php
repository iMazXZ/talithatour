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
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->integer('id_perjalanan');
            // ketika pertama kali pesan :Belum bayar
            //ketikan sudah uploud bukti dp : Proses Pembayaran Uang Muka
            //ketika admin sudah meng acc dp: Menunggu Pelunasan
            //ketikan sudah di uploud bukti lunas: Proses Pembayaran Pelunasan
            //ketika admin sudah meng acc lunas:Lunas
            $table->string('status_pembayaran', 50);
            $table->integer('nomor_urut')->nullable();
            $table->string('nama_lengkap');
            $table->string('bin_binti');
            $table->string('status_perkawinan');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('nomor_passport')->nullable();
            // nullable artinya boleh kosong
            $table->date('masa_berlaku_passport')->nullable();
            $table->string('nomor_ktp');
            $table->string('nomor_hp');
            $table->string('pekerjaan');
            $table->string('pas_foto');
            $table->string('jenis_kelamin');          
            $table->string('agama');
            $table->string('dokumen_kelengkapan');
            $table->string('bukti_dp')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
