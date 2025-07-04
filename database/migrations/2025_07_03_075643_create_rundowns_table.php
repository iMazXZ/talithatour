<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRundownsTable extends Migration
{
    public function up(): void
    {
        Schema::create('rundowns', function (Blueprint $table) {
            $table->id();
            
            // Kunci asing yang benar ke tabel `paket`
            $table->foreignId('paket_id')->constrained('paket')->onDelete('cascade');

            $table->integer('hari');
            $table->date('tanggal');
            $table->string('jam');
            $table->text('kegiatan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rundowns');
    }
}
