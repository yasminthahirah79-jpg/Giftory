<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_kategori')->nullable()->constrained('kategori_event', 'id_kategori')->nullOnDelete();
            $table->enum('jenis_pesanan', ['ready', 'custom']);
            $table->date('tanggal_pesanan');
            $table->string('nama_penerima');
            $table->string('no_telepon_penerima')->nullable();
            $table->text('alamat_pengiriman');
            $table->enum('status', ['Diajukan', 'Ditinjau', 'Menunggu Persetujuan', 'Disetujui', 'Diproduksi', 'Siap Dikirim', 'Dikirim', 'Selesai', 'Dibatalkan'])->default('Diajukan');
            $table->decimal('harga_final', 12, 2)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pesanan'); }
};