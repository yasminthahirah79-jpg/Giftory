<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_pesanan')->constrained('pesanan', 'id_pesanan')->onDelete('cascade');
            $table->foreignId('id_produk')->nullable()->constrained('produk', 'id_produk')->nullOnDelete();
            $table->foreignId('id_kemasan')->nullable()->constrained('opsi_kemasan', 'id_kemasan')->nullOnDelete();
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('detail_pesanan'); }
};