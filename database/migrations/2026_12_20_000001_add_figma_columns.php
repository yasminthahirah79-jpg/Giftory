<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tambahan yang dibutuhkan desain Figma, tanpa mengubah tabel/relasi utama pada ERD:
 * - kategori_event : foto & status aktif (halaman admin "Kategori perayaan")
 * - produk         : id_kategori (kategori event produk siap pakai; filter koleksi per perayaan)
 * - pesanan        : tanggal_dibutuhkan ("Tanggal dibutuhkan" pada form pesanan/custom)
 * - penawaran      : estimasi_selesai ("Estimasi selesai" pada penawaran admin)
 * - pembayaran     : nama_pengirim, waktu_pembayaran (form unggah bukti)
 * - users          : alamat (profil: "Alamat utama")
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('kategori_event', function (Blueprint $t) {
            $t->string('gambar')->nullable()->after('deskripsi');
            $t->boolean('is_active')->default(true)->after('gambar');
        });
        Schema::table('produk', function (Blueprint $t) {
            $t->foreignId('id_kategori')->nullable()->after('id_produk')->constrained('kategori_event', 'id_kategori')->nullOnDelete();
        });
        Schema::table('pesanan', function (Blueprint $t) {
            $t->date('tanggal_dibutuhkan')->nullable()->after('tanggal_pesanan');
            $t->text('catatan')->nullable()->after('alamat_pengiriman');
        });
        Schema::table('penawaran', function (Blueprint $t) {
            $t->date('estimasi_selesai')->nullable()->after('harga_total');
        });
        Schema::table('pembayaran', function (Blueprint $t) {
            $t->string('nama_pengirim')->nullable()->after('bukti_pembayaran');
            $t->timestamp('waktu_pembayaran')->nullable()->after('nama_pengirim');
        });
        Schema::table('users', function (Blueprint $t) {
            $t->text('alamat')->nullable()->after('no_telepon');
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('alamat'));
        Schema::table('pembayaran', fn (Blueprint $t) => $t->dropColumn(['nama_pengirim', 'waktu_pembayaran']));
        Schema::table('penawaran', fn (Blueprint $t) => $t->dropColumn('estimasi_selesai'));
        Schema::table('pesanan', fn (Blueprint $t) => $t->dropColumn(['tanggal_dibutuhkan', 'catatan']));
        Schema::table('produk', function (Blueprint $t) {
            $t->dropConstrainedForeignId('id_kategori');
        });
        Schema::table('kategori_event', fn (Blueprint $t) => $t->dropColumn(['gambar', 'is_active']));
    }
};
