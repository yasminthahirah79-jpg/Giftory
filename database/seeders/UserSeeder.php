<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder {
    public function run(): void {
        // Akun bawaan kerangka (tetap dipertahankan) + akun demo sesuai prototipe Figma. Password semua akun demo: password123
        $akun = [
            ['Admin Giftory', 'admin@giftory.com', 'admin', '081234567890', null],
            ['Amanda', 'amanda@giftory.id', 'admin', '081200000001', null],
            ['Budi Customer', 'budi@gmail.com', 'customer', '089876543210', null],
            ['Nadia Putri', 'nadia@email.com', 'customer', '081234567890', 'Jl. Kemang Raya No. 8, Jakarta Selatan 12730'],
            ['Rania', 'rania@email.com', 'customer', '081200000002', 'Jl. Dago No. 21, Bandung'],
            ['Dimas', 'dimas@email.com', 'customer', '081200000003', 'Jl. Sudirman No. 45, Jakarta Pusat'],
            ['Arum', 'arum@email.com', 'customer', '081200000004', 'Jl. Malioboro No. 10, Yogyakarta'],
            ['Laras', 'laras@email.com', 'customer', '081200000005', 'Jl. Tunjungan No. 7, Surabaya'],
        ];
        foreach ($akun as [$nama, $email, $role, $telp, $alamat]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $nama, 'password' => 'password123', 'role' => $role, 'no_telepon' => $telp, 'alamat' => $alamat,
            ]);
        }
    }
}
