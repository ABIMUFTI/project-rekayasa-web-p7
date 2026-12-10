<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfilAdminController extends Controller
{
    public function index()
    {
        $profils = ProfilPerusahaan::latest('id')->paginate(8);

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->upload($request->file('logo'));
        }

        ProfilPerusahaan::create($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(ProfilPerusahaan $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('logo')) {
            $this->deleteFile($profil->logo);
            $data['logo'] = $this->upload($request->file('logo'));
        } else {
            unset($data['logo']);
        }

        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diubah.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        $this->deleteFile($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_usaha' => 'required|string|max:100',
            'tagline'    => 'nullable|string|max:150',
            'tentang'    => 'required|string|min:20',
            'alamat'     => 'required|string|max:255',
            'telepon'    => ['required', 'regex:/^[0-9]{9,15}$/'],
            'email'      => 'nullable|email|max:100',
            'jam_buka'   => 'nullable|string|max:100',
            'logo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'nama_usaha.required' => 'Nama usaha wajib diisi.',
            'nama_usaha.max'      => 'Nama usaha maksimal 100 karakter.',
            'tagline.max'         => 'Tagline maksimal 150 karakter.',
            'tentang.required'    => 'Deskripsi usaha wajib diisi.',
            'tentang.min'         => 'Deskripsi usaha minimal 20 karakter.',
            'alamat.required'     => 'Alamat wajib diisi.',
            'telepon.required'    => 'Nomor WhatsApp wajib diisi.',
            'telepon.regex'       => 'Nomor WhatsApp harus berupa angka 9-15 digit, tanpa spasi atau tanda +.',
            'email.email'         => 'Format email tidak valid.',
            'jam_buka.max'        => 'Jam buka maksimal 100 karakter.',
            'logo.image'          => 'File harus berupa gambar.',
            'logo.mimes'          => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'logo.max'            => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function upload($file): string
    {
        $dir = public_path('images/profil');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->extension();
        $file->move($dir, $name);

        return 'profil/' . $name;
    }

    private function deleteFile(?string $name): void
    {
        if ($name && is_file(public_path('images/' . $name))) {
            @unlink(public_path('images/' . $name));
        }
    }
}
