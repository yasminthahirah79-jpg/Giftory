<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('kartu_ucapan', function (Blueprint $table) {
            $table->id('id_kartu');
            $table->foreignId('id_pesanan')->unique()->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->string('nama_penerima');
            $table->text('isi_ucapan');
            $table->string('nama_pengirim')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kartu_ucapan'); }
};