<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\ProfilPerusahaan;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function menu()
    {
        $menus  = Menu::orderBy('kategori')->orderBy('nama_menu')->get();
        $profil = ProfilPerusahaan::latest('id')->first();
        $tanggal = now()->setTimezone('Asia/Jakarta')->format('d/m/Y H:i');

        $pdf = Pdf::loadView('admin.laporan.menu', compact('menus', 'profil', 'tanggal'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-menu.pdf');
    }
}
