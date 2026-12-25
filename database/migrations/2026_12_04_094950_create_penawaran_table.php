<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('penawaran', function (Blueprint $table) {
            $table->id('id_penawaran');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->integer('versi')->default(1);
            $table->decimal('harga_total', 12, 2);
            $table->text('catatan_admin')->nullable();
            $table->text('catatan_customer')->nullable();
            $table->timestamp('tanggal_respon')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('penawaran'); }
};