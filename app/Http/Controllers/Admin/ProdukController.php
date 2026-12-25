<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriEvent;
use App\Models\Produk;
use Illuminate\Database\Eloquent\Model;

class ProdukController extends MasterController
{
    protected function model(): string { return Produk::class; }

    protected function meta(): array
    {
        return [
            'judul' => 'Hampers products', 'route' => 'admin.produk', 'pk' => 'id_produk', 'cari' => 'nama_produk', 'folder' => 'produk',
            'gambarFolder' => 'products', 'gambarNama' => 'nama_produk',
            'kolom' => [['Name', 'nama_produk'], ['Occasion', 'kategoriEvent.nama_kategori'], ['Fixed price', 'harga', 'rupiah'], ['Availability', 'is_active', 'aktif']],
            'with' => ['kategoriEvent'],
            'field' => [
                ['name' => 'nama_produk', 'label' => 'Product name', 'type' => 'text'],
                ['name' => 'id_kategori', 'label' => 'Occasion category', 'type' => 'select', 'options' => KategoriEvent::orderBy('id_kategori')->pluck('nama_kategori', 'id_kategori')->all()],
                ['name' => 'deskripsi', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'harga', 'label' => 'Price (Rp)', 'type' => 'number'],
                ['name' => 'gambar_file', 'label' => 'Photo', 'type' => 'file', 'hint' => 'JPG, PNG or WebP, max 3 MB. Leave empty to keep the current photo.'],
                ['name' => 'is_active', 'label' => 'Active (shown in the catalogue)', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_produk' => ['required', 'string', 'max:255'],
            'id_kategori' => ['nullable', 'exists:kategori_event,id_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'harga' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function tidakBolehDihapus(Model $item): ?string
    {
        return $item->detailPesanan()->exists()
            ? __('This product is used in existing orders. Deactivate it instead of deleting.')
            : null;
    }
}
