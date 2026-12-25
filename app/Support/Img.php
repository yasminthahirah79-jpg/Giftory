<?php

namespace App\Support;

use Illuminate\Support\Str;

class Img
{
    /**
     * URL gambar untuk sebuah entitas.
     * Urutan: (1) file unggahan admin di storage publik, (2) aset bawaan public/images/{folder}/{slug}.jpg,
     * (3) gambar default folder tersebut.
     */
    public static function url(string $folder, ?string $nama, ?string $tersimpan = null): string
    {
        if ($tersimpan) {
            if (str_starts_with($tersimpan, 'images/')) {
                return asset($tersimpan);
            }

            return asset('storage/'.$tersimpan);
        }

        $slug = Str::slug((string) $nama);
        if ($slug !== '' && is_file(public_path("images/{$folder}/{$slug}.jpg"))) {
            return asset("images/{$folder}/{$slug}.jpg");
        }

        return asset("images/{$folder}/default.jpg");
    }

    public static function rupiah(float|int|string|null $nilai): string
    {
        return 'Rp '.number_format((float) $nilai, 0, ',', '.');
    }
}
