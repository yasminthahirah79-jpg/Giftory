<?php
namespace Database\Seeders;
use App\Models\OpsiHadiah;
use App\Models\OpsiKemasan;
use Illuminate\Database\Seeder;

class OpsiCustomSeeder extends Seeder {
    public function run(): void {
        $hadiah = [
            ['Teh artisan Nusantara', 'Teh pilihan petani lokal, 50g.', 65000],
            ['Cookies almond', 'Cookies almond panggang, 150g.', 75000],
            ['Lilin lavender', 'Lilin aromaterapi artisan.', 85000],
            ['Madu hutan', 'Madu hutan murni, 250ml.', 95000],
            ['Cokelat Premium', 'Praline cokelat dalam kotak elegan.', 50000],
            ['Bunga Kering', 'Rangkaian bunga kering aksen.', 75000],
            ['Mug Custom', 'Cangkir keramik dengan sentuhan personal.', 40000],
            ['Snack Import', 'Camilan impor pilihan.', 60000],
        ];
        foreach ($hadiah as [$n, $d, $h]) {
            OpsiHadiah::updateOrCreate(['nama' => $n], ['deskripsi' => $d, 'harga_tambahan' => $h, 'is_active' => true]);
        }

        $kemasan = [
            ['Ivory rigid box', 85000],
            ['Wicker keepsake basket', 125000],
            ['Round celebration box', 95000],
            ['Paper Bag Gold', 20000],
        ];
        foreach ($kemasan as [$n, $h]) {
            OpsiKemasan::updateOrCreate(['nama_kemasan' => $n], ['harga_tambahan' => $h, 'is_active' => true]);
        }
    }
}
