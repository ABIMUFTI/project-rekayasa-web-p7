<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriAdminController extends Controller
{
    public function index(Request $request)
    {
        $galeris = Galeri::query()
            ->when($request->q, fn ($query, $s) => $query->where('judul', 'like', "%{$s}%"))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), $this->messages());
        $data['gambar'] = $this->upload($request->file('gambar'));

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteFile($galeri->gambar);
            $data['gambar'] = $this->upload($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        $this->deleteFile($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'judul'      => 'required|string|max:100',
            'keterangan' => 'nullable|string|max:255',
            'gambar'     => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'judul.required'  => 'Judul foto wajib diisi.',
            'judul.max'       => 'Judul maksimal 100 karakter.',
            'keterangan.max'  => 'Keterangan maksimal 255 karakter.',
            'gambar.required' => 'Foto wajib diunggah.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function upload($file): string
    {
        $dir = public_path('images/galeri');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->extension();
        $file->move($dir, $name);

        return 'galeri/' . $name;
    }

    private function deleteFile(?string $name): void
    {
        if ($name && is_file(public_path('images/' . $name))) {
            @unlink(public_path('images/' . $name));
        }
    }
}
