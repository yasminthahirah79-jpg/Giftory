<?php
namespace Database\Seeders;
use App\Models\KategoriEvent;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder {
    public function run(): void {
        $kat = KategoriEvent::pluck('id_kategori', 'nama_kategori');
        $data = [
            ['The Serenity Box', "Mother's Day", 385000, 'Satu kotak ketenangan, untuk mereka yang selalu memberi lebih. Berisi teh artisan Nusantara 50g, madu hutan 250ml, dua cangkir keramik handmade, cookies almond 150g, dalam ivory rigid box dengan pita eggplant dan kartu ucapan.'],
            ['A Little Birthday Joy', 'Birthday', 425000, 'Kejutan manis untuk satu tahun yang baru: cokelat pilihan, bunga kering, lilin aromaterapi, dan kartu ucapan dalam kotak berpita.'],
            ['Together, Always', 'Wedding', 625000, 'Hampers ivory yang lembut dan romantis untuk awal kisah selamanya: teh premium, cokelat, madu, dan rangkaian bunga kering.'],
            ['Rasa Nusantara', 'Idul Fitri', 485000, 'Hangatnya silaturahmi dalam satu kotak: kudapan khas Nusantara, teh, dan madu pilihan dalam kemasan penuh perhatian.'],
            ['A Moment of Calm', 'Anniversary', 345000, 'Jeda yang tenang untuk kenangan yang berarti: lilin lavender, teh artisan, dan cokelat dalam kotak eggplant.'],
            ['Sweet Congratulations', 'Graduation', 395000, 'Rayakan pencapaian istimewa dengan cokelat, cookies almond, dan kartu ucapan hangat.'],
        ];
        foreach ($data as [$nama, $k, $harga, $desk]) {
            Produk::updateOrCreate(['nama_produk' => $nama], [
                'id_kategori' => $kat[$k] ?? null, 'deskripsi' => $desk, 'harga' => $harga, 'is_active' => true,
            ]);
        }
    }
}
