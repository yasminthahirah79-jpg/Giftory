<?php

namespace App\Http\Controllers\Admin;

use App\Models\OpsiHadiah;
use Illuminate\Database\Eloquent\Model;

class HadiahController extends MasterController
{
    protected function model(): string { return OpsiHadiah::class; }

    protected function meta(): array
    {
        return [
            'judul' => 'Contents & packaging', 'tab' => 'hadiah', 'route' => 'admin.hadiah', 'pk' => 'id_hadiah', 'cari' => 'nama', 'folder' => 'hadiah',
            'gambarFolder' => 'options', 'gambarNama' => 'nama',
            'kolom' => [['Name', 'nama'], ['Extra price', 'harga_tambahan', 'rupiah'], ['Status', 'is_active', 'aktif']],
            'field' => [
                ['name' => 'nama', 'label' => 'Item name', 'type' => 'text'],
                ['name' => 'deskripsi', 'label' => 'Description', 'type' => 'textarea'],
                ['name' => 'harga_tambahan', 'label' => 'Extra price (Rp)', 'type' => 'number'],
                ['name' => 'gambar_file', 'label' => 'Photo', 'type' => 'file', 'hint' => 'JPG, PNG or WebP, max 3 MB.'],
                ['name' => 'is_active', 'label' => 'Active (available in the builder)', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'harga_tambahan' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function tidakBolehDihapus(Model $item): ?string
    {
        return $item->detailIsiCustom()->exists() ? __('This item is used in existing orders. Deactivate it instead of deleting.') : null;
    }
}
