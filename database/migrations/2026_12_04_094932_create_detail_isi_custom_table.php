<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('detail_isi_custom', function (Blueprint $table) {
            $table->id('id_isi_custom');
            $table->foreignId('id_detail')->constrained('detail_pesanan', 'id_detail')->onDelete('cascade');
            $table->foreignId('id_hadiah')->constrained('opsi_hadiah', 'id_hadiah')->onDelete('cascade');
            $table->integer('jumlah');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('detail_isi_custom'); }
};