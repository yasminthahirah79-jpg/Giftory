<?php

namespace App\Http\Controllers\Admin;

use App\Models\OpsiKemasan;
use Illuminate\Database\Eloquent\Model;

class KemasanController extends MasterController
{
    protected function model(): string { return OpsiKemasan::class; }

    protected function meta(): array
    {
        return [
            'judul' => 'Contents & packaging', 'tab' => 'kemasan', 'route' => 'admin.kemasan', 'pk' => 'id_kemasan', 'cari' => 'nama_kemasan', 'folder' => 'kemasan',
            'gambarFolder' => 'options', 'gambarNama' => 'nama_kemasan',
            'kolom' => [['Name', 'nama_kemasan'], ['Extra price', 'harga_tambahan', 'rupiah'], ['Status', 'is_active', 'aktif']],
            'field' => [
                ['name' => 'nama_kemasan', 'label' => 'Packaging name', 'type' => 'text'],
                ['name' => 'harga_tambahan', 'label' => 'Extra price (Rp)', 'type' => 'number'],
                ['name' => 'gambar_file', 'label' => 'Photo', 'type' => 'file', 'hint' => 'JPG, PNG or WebP, max 3 MB.'],
                ['name' => 'is_active', 'label' => 'Active (available in the builder)', 'type' => 'checkbox'],
            ],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'nama_kemasan' => ['required', 'string', 'max:255'],
            'harga_tambahan' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'gambar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function tidakBolehDihapus(Model $item): ?string
    {
        return $item->detailPesanan()->exists() ? __('This packaging is used in existing orders. Deactivate it instead of deleting.') : null;
    }
}
