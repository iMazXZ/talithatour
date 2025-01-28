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
        Schema::create('keluarga', function (Blueprint $table) {
            $table->id();
            $table->integer('id_pemesanan');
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluarga');
    }
};
