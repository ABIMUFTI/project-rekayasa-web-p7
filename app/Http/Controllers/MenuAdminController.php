<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuAdminController extends Controller
{
    public function index(Request $request)
    {
        $menus = Menu::query()
            ->when($request->q, fn ($query, $s) => $query->where('nama_menu', 'like', "%{$s}%"))
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->upload($request->file('gambar'));
        }

        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $this->deleteFile($menu->gambar);
            $data['gambar'] = $this->upload($request->file('gambar'));
        } else {
            unset($data['gambar']); // tidak ada foto baru: pertahankan foto lama
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diubah.');
    }

    public function destroy(Menu $menu)
    {
        $this->deleteFile($menu->gambar);
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_menu' => 'required|string|max:100',
            'kategori'  => 'required|in:Makanan,Minuman',
            'harga'     => 'required|integer|min:0',
            'status'    => 'required|in:Tersedia,Habis',
            'deskripsi' => 'nullable|string|max:500',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.max'      => 'Nama menu maksimal 100 karakter.',
            'kategori.required'  => 'Kategori wajib dipilih.',
            'kategori.in'        => 'Kategori tidak valid.',
            'harga.required'     => 'Harga wajib diisi.',
            'harga.integer'      => 'Harga harus berupa angka bulat.',
            'harga.min'          => 'Harga tidak boleh negatif.',
            'status.required'    => 'Status wajib dipilih.',
            'deskripsi.max'      => 'Deskripsi maksimal 500 karakter.',
            'gambar.image'       => 'File harus berupa gambar.',
            'gambar.mimes'       => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'         => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function upload($file): string
    {
        $dir = public_path('images');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->extension();
        $file->move($dir, $name);

        return $name;
    }

    private function deleteFile(?string $name): void
    {
        if ($name && is_file(public_path('images/' . $name))) {
            @unlink(public_path('images/' . $name));
        }
    }
}
