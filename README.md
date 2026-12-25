# GIFTORY — Platform Hampers Premium (Laravel)

Website pemesanan hampers untuk berbagai perayaan. Dibangun di atas kerangka Laravel 13 milikmu (tabel & kolom berbahasa Indonesia dipertahankan).

## Menjalankan
Syarat: **PHP >= 8.4** (diminta `vendor/` bawaan Laravel 13.45), Composer, SQLite (default `.env`) atau MySQL.

```bash
php artisan migrate:fresh --seed     # tabel + migrasi tambahan Figma + data awal + pesanan demo
php artisan storage:link
php artisan serve                     # lalu buka http://127.0.0.1:8000
```
Tidak perlu `npm run build`: CSS/JS ada di `public/css/giftory.css` dan `public/js/giftory.js`, font di `public/fonts`.

## Akun demo (password: `password123`)
| Peran | Email |
|---|---|
| Admin | `admin@giftory.com` atau `amanda@giftory.id` |
| Customer | `budi@gmail.com`, `nadia@email.com`, `rania@email.com`, `dimas@email.com`, `arum@email.com`, `laras@email.com` |

Admin login lewat `/admin/login` (atau `/login`, otomatis diarahkan ke dashboard admin).

## Alur bisnis (di `app/Services/PesananService.php`)
- **Siap pakai**: langsung `Disetujui` + tagihan, tanpa penawaran.
- **Custom**: `Diajukan → Ditinjau → Menunggu Persetujuan (penawaran versi n) → Disetujui` (customer bisa setuju / revisi / tolak).
- Pembayaran manual 100% (transfer / QRIS) + unggah bukti, **verifikasi admin dulu**, baru **produksi** (`Diproduksi → Siap Dikirim → Dikirim → Selesai`).
- Status pesanan, pembayaran, dan pengiriman dikelola terpisah (tabel `riwayat_status`).
- Pembatalan: customer hanya saat Diajukan/Ditinjau/Menunggu Persetujuan; admin sampai Disetujui dengan alasan wajib. Penyelesaian manual admin hanya saat Dikirim.
- Tidak ada payment gateway. Gambar QRIS adalah **contoh**, ganti dengan QRIS toko.

## Fitur tambahan
Dark/light mode, toggle bahasa ID/EN (ikon globe; `lang/en.json`, `lang/id.json`), responsif, toast, dialog konfirmasi, loading state.
Migrasi `2026_12_20_000001_add_figma_columns` menambah kolom yang dibutuhkan Figma (gambar kategori, kategori produk, tanggal dibutuhkan, estimasi selesai, nama pengirim bayar, alamat user).

## Google Login
Socialite **tidak terpasang**; dipakai OAuth manual via HTTP client Laravel. Isi di `.env`: `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI` (mis. `http://127.0.0.1:8000/auth/google/callback`). Belum diuji terhadap Google.

## Foto
Foto yang dipakai hanya dua gambar milikmu (`public/images/foto login.png`, `gambar.login.png`) yang dipotong menjadi beberapa tampilan. Untuk mengganti, taruh JPG dengan nama slug di `public/images/categories|products|options/{slug}.jpg` (mis. `products/the-serenity-box.jpg`), atau unggah lewat admin.

## Pengujian
Ada `tests/Feature/GiftoryFlowTest.php`. Di lingkungan pembuatan, PHPUnit tidak bisa dijalankan (runtime PHP 8.4 WASM crash); alur yang sama diuji lewat skrip smoke yang memanggil kernel HTTP (semua halaman guest/customer/admin, alur siap pakai & custom, hak akses, bukti privat, pembatalan) dan lulus. **Jalankan `php artisan test` di komputermu** untuk konfirmasi. Belum diuji: Google login, email reset password (pakai `MAIL_MAILER=log`), tampilan mobile secara menyeluruh.
