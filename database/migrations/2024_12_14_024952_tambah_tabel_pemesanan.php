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
            // ketika pertama kali pesan :belum bayar
            //ketikan sudah uploud bukti dp : proses pembayaran uang muka
            //ketika admin sudah meng acc dp: menunggu pelunasan
            //ketikan sudah di uploud bukti lunas: proses pembayaran lunas
            //ketika admin sudah meng acc lunas:lunas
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
            $table->string('alamat_rumah');
            $table->string('nomor_hp');
            $table->string('rt_rw');
            $table->string('desa');
            $table->integer('kode_pos')->nullable();
            $table->string('kecamatan');
            $table->string('kabupaten');
            $table->string('provinsi');
            $table->string('pekerjaan');
            $table->string('pas_foto');
            $table->string('jenis_kelamin');
            $table->string('agama');
            $table->string('nama_bapak');
            $table->string('nama_ibu');
            $table->string('jenis_kelamin_bapak');
            $table->string('jenis_kelamin_ibu');
            $table->string('tempat_lahir_bapak');
            $table->string('tempat_lahir_ibu');
            $table->string('tanggal_lahir_bapak')->nullable();
            $table->string('tanggal_lahir_ibu')->nullable();
            $table->string('pekerjaan_bapak')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('nama_pasangan')->nullable();
            $table->string('jenis_kelamin_pasangan')->nullable();
            $table->string('tempat_lahir_pasangan')->nullable();
            $table->string('tanggal_lahir_pasangan')->nullable();
            $table->string('pekerjaan_pasangan')->nullable();
            $table->string('dokumen_kelengkapan');
            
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
