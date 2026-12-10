<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mie Ayam & Pangsit Gemoy')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #FFF5F8;
            --blush: #FFD9E6;
            --rose: #E0467C;
            --rose-dark: #B72A5E;
            --noodle: #FFC94D;
            --plum: #3D1830;
            --plum-soft: #7A5468;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Nunito', system-ui, sans-serif;
            background: var(--cream);
            color: var(--plum);
            line-height: 1.65;
        }
        h1, h2, h3, .brand { font-family: 'Baloo 2', 'Nunito', sans-serif; line-height: 1.1; }
        a { color: inherit; text-decoration: none; }
        :focus-visible { outline: 3px solid var(--plum); outline-offset: 3px; border-radius: 6px; }

        /* Navbar */
        .nav {
            position: sticky; top: 0; z-index: 10;
            background: rgba(255, 245, 248, .92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--blush);
        }
        .nav-inner {
            max-width: 1080px; margin: 0 auto; padding: 12px 20px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
        }
        .brand { font-size: 1.35rem; font-weight: 800; color: var(--rose-dark); }
        .nav-links { display: flex; gap: 6px; list-style: none; flex-wrap: wrap; }
        .nav-links a {
            display: block; padding: 8px 16px; border-radius: 999px;
            font-weight: 700; color: var(--plum-soft); transition: background .2s, color .2s;
        }
        .nav-links a:hover { background: var(--blush); color: var(--rose-dark); }
        .nav-links a.active { background: var(--rose); color: #fff; }

        /* Tombol */
        .btn {
            display: inline-block; padding: 14px 30px; border-radius: 999px;
            font-weight: 800; font-size: 1.05rem; transition: transform .2s, background .2s;
        }
        .btn-primary { background: var(--rose); color: #fff; box-shadow: 0 6px 0 var(--rose-dark); }
        .btn-primary:hover { transform: translateY(2px); box-shadow: 0 4px 0 var(--rose-dark); }
        .btn-soft { background: var(--blush); color: var(--rose-dark); }
        .btn-soft:hover { background: #ffc6da; }

        .container { max-width: 1080px; margin: 0 auto; padding: 0 20px; }

        /* Footer */
        footer { background: var(--plum); color: var(--blush); margin-top: 80px; padding: 36px 20px; text-align: center; }
        footer .brand { color: #fff; font-size: 1.2rem; }
        footer p { margin-top: 6px; font-size: .95rem; opacity: .85; }

        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
    @stack('styles')
</head>
<body>
    <header class="nav">
        <div class="nav-inner">
            <a href="{{ url('/') }}" class="brand">Mie Ayam &amp; Pangsit Gemoy</a>
            <nav aria-label="Menu utama">
                <ul class="nav-links">
                    <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ url('/about') }}" class="{{ request()->is('about') ? 'active' : '' }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/menu') }}" class="{{ request()->is('menu*') ? 'active' : '' }}">Menu</a></li>
                    <li><a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'active' : '' }}">Kontak</a></li>
                    @if (session()->has('admin_id'))
                        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin*') ? 'active' : '' }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}" class="{{ request()->is('login') ? 'active' : '' }}">Login</a></li>
                    @endif
                </ul>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="brand">Mie Ayam &amp; Pangsit Gemoy</div>
        <p>&copy; {{ date('Y') }} Mie Ayam &amp; Pangsit Gemoy.</p>
    </footer>
</body>
</html>
