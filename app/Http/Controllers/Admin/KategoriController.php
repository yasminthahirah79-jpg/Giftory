<?php

namespace App\Http\Controllers\Admin;

use App\Models\KategoriEvent;
use Illuminate\Database\Eloquent\Model;

class KategoriController extends MasterController
{
    protected function model(): string { return KategoriEvent::class; }

    protected function meta(): array
    {
        return [
            'judul' => 'Occasion categories', 'route' => 'admin.kategori', 'pk' => 'id_kategori', 'cari' => 'nama_kategori', 'folder' => 'kategori',
            'gambarFolder' => 'categories', 'gambarNama' => 'nama_kategori',
            'kolom' => [['Name', 'nama_kategori'], ['Description', 'deskripsi', 'ringkas'], ['Status', 'is_active', 'aktif']],
            'field' => [
                ['name' => 'nama_kategori', 'label' => 'Category name', 'type' => 'text'],
                ['name' => 'deskripsi', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'gambar_file', 'label' => 'Category photo', 'type' => 'file', 'hint' => 'JPG, PNG or WebP, max 3 MB. Use a photo that matches the occasion.'],
                ['name' => 'is_active', 'label' => 'Active (shown to customers)', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_kategori' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function tidakBolehDihapus(Model $item): ?string
    {
        return ($item->pesanan()->exists() || $item->produk()->exists()) ? __('This category is used by products or orders. Deactivate it instead of deleting.') : null;
    }
}
