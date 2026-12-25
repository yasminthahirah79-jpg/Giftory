<?php
namespace Database\Seeders;
use App\Models\KategoriEvent;
use Illuminate\Database\Seeder;

class KategoriEventSeeder extends Seeder {
    public function run(): void {
        // 16 perayaan sepanjang tahun (sesuai prototipe). Foto dipasangkan otomatis dari public/images/categories/{slug}.jpg
        $data = [
            ['Idul Fitri', 'Silaturahmi hangat'], ['Ramadan', 'Berbagi kebaikan'], ['Christmas', 'Warm festive giving'],
            ['New Year', 'Awal yang baru'], ['Chinese New Year', 'Kemakmuran & kebersamaan'], ['Birthday', 'Penuh warna personal'],
            ['Wedding', 'Ivory, lembut & romantis'], ['Engagement', 'Intim dan elegan'], ['Anniversary', 'Kenangan yang berarti'],
            ['Graduation', 'Pencapaian istimewa'], ['Valentine', 'Rose, kasih & perhatian'], ["Mother's Day", 'Hangat dan penuh syukur'],
            ["Father's Day", 'Tenang dan berkarakter'], ['Baby Shower', 'Lembut, awal kehidupan'], ['Corporate Gifts', 'Profesional & personal'],
            ['Custom Occasion', 'Cerita pilihan pelanggan'],
        ];
        foreach ($data as [$nama, $desk]) {
            KategoriEvent::updateOrCreate(['nama_kategori' => $nama], ['deskripsi' => $desk, 'is_active' => true]);
        }
    }
}
