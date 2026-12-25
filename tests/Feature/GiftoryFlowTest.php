<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Database\Seeders\KategoriEventSeeder;
use Database\Seeders\OpsiCustomSeeder;
use Database\Seeders\ProdukSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GiftoryFlowTest extends TestCase
{
    use RefreshDatabase;

    private function seedMaster(): void
    {
        $this->seed([KategoriEventSeeder::class, ProdukSeeder::class, OpsiCustomSeeder::class]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => 'customer']);
    }

    private function data(array $x = []): array
    {
        return array_merge([
            'jumlah' => 2, 'tanggal_dibutuhkan' => now()->addDays(10)->toDateString(),
            'nama_penerima' => 'Ibu Sari', 'alamat_pengiriman' => 'Jl. Mawar 1, Banda Aceh',
        ], $x);
    }

    public function test_public_pages_render(): void
    {
        $this->seedMaster();
        foreach (['/', '/koleksi', '/perayaan', '/custom', '/login', '/register'] as $u) {
            $this->get($u)->assertOk();
        }
        $this->get('/koleksi/'.Produk::first()->getKey())->assertOk();
    }

    public function test_locale_toggle(): void
    {
        $this->get('/bahasa/en')->assertRedirect();
        $this->get('/')->assertSee('Explore the collection');
    }

    public function test_customer_cannot_open_admin_and_guest_redirected(): void
    {
        $this->get('/admin/dashboard')->assertRedirect();
        $this->actingAs($this->customer())->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk();
    }

    public function test_register_cannot_set_admin_role(): void
    {
        $this->post('/register', ['name' => 'X', 'email' => 'x@x.com', 'password' => 'password123', 'password_confirmation' => 'password123', 'role' => 'admin']);
        $this->assertSame('customer', User::where('email', 'x@x.com')->value('role'));
    }

    public function test_ready_made_flow_skips_quotation_and_gates_production(): void
    {
        $this->seedMaster();
        Storage::fake('local');
        $c = $this->customer(); $a = $this->admin(); $p = Produk::first();

        $this->actingAs($c)->post(route('pesan.store', $p), $this->data())->assertRedirect();
        $o = Pesanan::first();
        $this->assertSame('Disetujui', $o->status);
        $this->assertSame(0, $o->penawaran()->count());
        $this->assertEquals($p->harga * 2, (float) $o->harga_final);

        // produksi sebelum bayar harus gagal
        $this->actingAs($a)->post(route('admin.produksi.mulai', $o))->assertSessionHas('error');
        $this->assertSame('Disetujui', $o->fresh()->status);

        // upload bukti (customer lain ditolak)
        $this->actingAs($this->customer())->post(route('pembayaran.store', $o), ['metode_pembayaran' => 'transfer', 'nama_pengirim' => 'X', 'bukti' => UploadedFile::fake()->image('b.jpg')])->assertForbidden();
        $this->actingAs($c)->post(route('pembayaran.store', $o), ['metode_pembayaran' => 'transfer', 'nama_pengirim' => 'Budi', 'bukti' => UploadedFile::fake()->image('b.jpg')])->assertSessionHas('success');
        $this->assertSame('Menunggu Verifikasi', $o->fresh()->status_bayar);

        // produksi masih ditolak sebelum verifikasi
        $this->actingAs($a)->post(route('admin.produksi.mulai', $o))->assertSessionHas('error');

        $this->actingAs($a)->post(route('admin.pembayaran.verifikasi', $o), ['keputusan' => 'terima'])->assertRedirect();
        $this->assertSame('Berhasil', $o->fresh()->status_bayar);

        $this->actingAs($a)->post(route('admin.produksi.mulai', $o));
        $this->assertSame('Diproduksi', $o->fresh()->status);
        $this->actingAs($a)->post(route('admin.produksi.siap', $o));
        $this->actingAs($a)->post(route('admin.pengiriman.kirim', $o), ['kurir' => 'JNE', 'no_resi' => 'JNE123']);
        $this->assertSame('Dikirim', $o->fresh()->status);
        $this->actingAs($c)->post(route('pesanan.terima', $o));
        $this->assertSame('Selesai', $o->fresh()->status);
        $this->actingAs($c)->get(route('pesanan.show', $o))->assertOk();
    }

    public function test_custom_flow_requires_quotation_and_supports_revision(): void
    {
        $this->seedMaster();
        $c = $this->customer(); $a = $this->admin();
        $hadiah = \App\Models\OpsiHadiah::first(); $kem = \App\Models\OpsiKemasan::first();

        $this->actingAs($c)->post(route('custom.store'), $this->data(['id_kemasan' => $kem->getKey(), 'isi' => [$hadiah->getKey() => 2]]))->assertRedirect();
        $o = Pesanan::first();
        $this->assertSame('Diajukan', $o->status);

        $this->actingAs($a)->post(route('admin.permintaan.tinjau', $o));
        $this->assertSame('Ditinjau', $o->fresh()->status);
        $this->actingAs($a)->post(route('admin.penawaran.store', $o), ['harga_total' => 500000, 'estimasi_selesai' => now()->addDays(5)->toDateString()]);
        $this->assertSame('Menunggu Persetujuan', $o->fresh()->status);

        // revisi wajib catatan
        $this->actingAs($c)->post(route('penawaran.respon', $o), ['aksi' => 'revisi'])->assertSessionHasErrors('catatan_customer');
        $this->actingAs($c)->post(route('penawaran.respon', $o), ['aksi' => 'revisi', 'catatan_customer' => 'Kurangi isi']);
        $this->assertSame('Ditinjau', $o->fresh()->status);
        $this->actingAs($a)->post(route('admin.penawaran.store', $o), ['harga_total' => 450000, 'estimasi_selesai' => now()->addDays(5)->toDateString()]);
        $this->assertSame(2, $o->penawaran()->count());

        $this->actingAs($c)->post(route('penawaran.respon', $o), ['aksi' => 'setuju']);
        $o->refresh();
        $this->assertSame('Disetujui', $o->status);
        $this->assertEquals(450000, (float) $o->harga_final);
    }

    public function test_cancel_rules(): void
    {
        $this->seedMaster();
        $c = $this->customer(); $a = $this->admin(); $p = Produk::first();
        $this->actingAs($c)->post(route('pesan.store', $p), $this->data());
        $o = Pesanan::first(); // Disetujui: customer tidak boleh batal
        $this->actingAs($c)->post(route('pesanan.batal', $o))->assertSessionHas('error');
        $this->assertSame('Disetujui', $o->fresh()->status);
        $this->actingAs($a)->post(route('admin.pesanan.batal', $o), [])->assertSessionHasErrors('alasan');
        $this->actingAs($a)->post(route('admin.pesanan.batal', $o), ['alasan' => 'Stok habis']);
        $this->assertSame('Dibatalkan', $o->fresh()->status);
    }

    public function test_private_proof_access(): void
    {
        $this->seedMaster();
        Storage::fake('local');
        $c = $this->customer(); $p = Produk::first();
        $this->actingAs($c)->post(route('pesan.store', $p), $this->data());
        $o = Pesanan::first();
        $this->actingAs($c)->post(route('pembayaran.store', $o), ['metode_pembayaran' => 'qris', 'nama_pengirim' => 'A', 'bukti' => UploadedFile::fake()->image('b.png')]);
        $this->actingAs($c)->get(route('pembayaran.bukti', $o))->assertOk();
        $this->actingAs($this->admin())->get(route('pembayaran.bukti', $o))->assertOk();
        $this->actingAs($this->customer())->get(route('pembayaran.bukti', $o))->assertForbidden();
    }

    public function test_admin_pages_render_and_crud(): void
    {
        $this->seedMaster();
        $a = $this->admin();
        foreach (['dashboard','produk','kategori','hadiah','kemasan','permintaan','penawaran','pembayaran','produksi','pengiriman','pesanan'] as $r) {
            $name = in_array($r, ['dashboard']) ? 'admin.dashboard' : "admin.$r.index";
            $this->actingAs($a)->get(route($name))->assertOk();
        }
        $this->actingAs($a)->get(route('admin.produk.create'))->assertOk();
        $this->actingAs($a)->post(route('admin.produk.store'), ['nama_produk' => 'Tes Box', 'harga' => 100000, 'is_active' => 1])->assertRedirect();
        $this->assertDatabaseHas('produk', ['nama_produk' => 'Tes Box']);
    }
}
