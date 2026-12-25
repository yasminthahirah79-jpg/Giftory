<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Basis CRUD untuk data master (produk, kategori acara, isi hampers, packaging).
 * View generik admin.master.* dirender dari array meta() milik tiap controller.
 */
abstract class MasterController extends Controller
{
    /** @return class-string<Model> */
    abstract protected function model(): string;

    /** Metadata tampilan: judul, route, kolom, field, cari, folder gambar. */
    abstract protected function meta(): array;

    abstract protected function rules(?Model $item): array;

    /** Nilai default untuk checkbox boolean agar tidak hilang bila tidak dicentang. */
    protected function normalisasi(array $data, Request $request): array
    {
        foreach ($this->meta()['field'] as $f) {
            if ($f['type'] === 'checkbox') {
                $data[$f['name']] = $request->boolean($f['name']);
            }
        }

        return $data;
    }

    public function index(Request $request)
    {
        $meta = $this->meta();
        $q = trim((string) $request->query('q'));
        $items = ($this->model())::query()
            ->when(! empty($meta['with']), fn ($query) => $query->with($meta['with']))
            ->when($q !== '' && ! empty($meta['cari']), fn ($query) => $query->where($meta['cari'], 'like', "%{$q}%"))
            ->orderByDesc((new ($this->model()))->getKeyName())
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.index', compact('meta', 'items', 'q'));
    }

    public function create()
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'item' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->normalisasi($request->validate($this->rules(null)), $request);
        $data = $this->urusGambar($data, $request, null);
        ($this->model())::create($data);

        return redirect()->route($this->meta()['route'].'.index')->with('success', __('Data saved.'));
    }

    public function edit(string $id)
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'item' => ($this->model())::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $item = ($this->model())::findOrFail($id);
        $data = $this->normalisasi($request->validate($this->rules($item)), $request);
        $data = $this->urusGambar($data, $request, $item);
        $item->update($data);

        return redirect()->route($this->meta()['route'].'.index')->with('success', __('Data updated.'));
    }

    public function destroy(string $id)
    {
        $item = ($this->model())::findOrFail($id);

        if ($pesan = $this->tidakBolehDihapus($item)) {
            return back()->with('error', $pesan);
        }

        if (! empty($item->gambar) && ! str_starts_with($item->gambar, 'images/')) {
            Storage::disk('public')->delete($item->gambar);
        }
        $item->delete();

        return back()->with('success', __('Data deleted.'));
    }

    /** Kembalikan teks alasan bila data tidak boleh dihapus. */
    protected function tidakBolehDihapus(Model $item): ?string
    {
        return null;
    }

    private function urusGambar(array $data, Request $request, ?Model $item): array
    {
        unset($data['gambar_file']);
        if (empty($this->meta()['folder']) || ! $request->hasFile('gambar_file')) {
            return $data;
        }
        if ($item?->gambar && ! str_starts_with($item->gambar, 'images/')) {
            Storage::disk('public')->delete($item->gambar);
        }
        $data['gambar'] = $request->file('gambar_file')->store($this->meta()['folder'], 'public');

        return $data;
    }
}
