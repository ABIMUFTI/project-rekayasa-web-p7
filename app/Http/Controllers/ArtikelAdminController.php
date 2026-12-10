<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelAdminController extends Controller
{
    public function index(Request $request)
    {
        $artikels = Artikel::query()
            ->when($request->q, fn ($query, $s) => $query->where('judul', 'like', "%{$s}%"))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['penulis'] = session('admin_name');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->upload($request->file('gambar'));
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteFile($artikel->gambar);
            $data['gambar'] = $this->upload($request->file('gambar'));
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        $this->deleteFile($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'judul'  => 'required|string|max:150',
            'isi'    => 'required|string|min:20',
            'status' => 'required|in:Terbit,Draft',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'judul.required'  => 'Judul wajib diisi.',
            'judul.max'       => 'Judul maksimal 150 karakter.',
            'isi.required'    => 'Isi artikel wajib diisi.',
            'isi.min'         => 'Isi artikel minimal 20 karakter.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
            'gambar.image'    => 'File harus berupa gambar.',
            'gambar.mimes'    => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function upload($file): string
    {
        $dir = public_path('images/artikel');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->extension();
        $file->move($dir, $name);

        return 'artikel/' . $name;
    }

    private function deleteFile(?string $name): void
    {
        if ($name && is_file(public_path('images/' . $name))) {
            @unlink(public_path('images/' . $name));
        }
    }
}