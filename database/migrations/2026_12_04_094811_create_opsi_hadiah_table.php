<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('opsi_hadiah', function (Blueprint $table) {
            $table->id('id_hadiah');
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_tambahan', 12, 2)->default(0);
            $table->string('gambar')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('opsi_hadiah'); }
};