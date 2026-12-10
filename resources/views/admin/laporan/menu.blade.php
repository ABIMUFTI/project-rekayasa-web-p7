<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Menu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #3D1830; }
        .kop { border-bottom: 3px solid #E0467C; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h1 { font-size: 20px; margin: 0; color: #B72A5E; }
        .kop p { margin: 3px 0 0; color: #7A5468; font-size: 11px; }
        h2 { font-size: 15px; margin: 0 0 4px; }
        .meta { color: #7A5468; margin-bottom: 12px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e9b8cb; padding: 7px 9px; text-align: left; }
        th { background: #FFD9E6; color: #B72A5E; }
        td.num, th.num { text-align: right; }
        td.c, th.c { text-align: center; width: 30px; }
        tr.total td { background: #FFF5F8; font-weight: bold; }
        .foot { margin-top: 16px; font-size: 10px; color: #7A5468; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>{{ $profil->nama_usaha ?? 'Mie Ayam & Pangsit Gemoy' }}</h1>
        @if (!empty($profil->alamat))<p>{{ $profil->alamat }}</p>@endif
        @if (!empty($profil->telepon))<p>WhatsApp: {{ $profil->telepon }}</p>@endif
    </div>

    <h2>Laporan Data Menu</h2>
    <div class="meta">Dicetak pada {{ $tanggal }} WIB</div>

    <table>
        <thead>
            <tr>
                <th class="c">No</th>
                <th>Nama menu</th>
                <th>Kategori</th>
                <th class="num">Harga</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $i => $m)
                <tr>
                    <td class="c">{{ $i + 1 }}</td>
                    <td>{{ $m->nama_menu }}</td>
                    <td>{{ $m->kategori }}</td>
                    <td class="num">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                    <td>{{ $m->status }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align:center">Belum ada data menu.</td></tr>
            @endforelse
            <tr class="total">
                <td colspan="4">Total menu</td>
                <td>{{ $menus->count() }}</td>
            </tr>
        </tbody>
    </table>

    <div class="foot">Dokumen ini dibuat otomatis dari halaman admin.</div>
</body>
</html>
