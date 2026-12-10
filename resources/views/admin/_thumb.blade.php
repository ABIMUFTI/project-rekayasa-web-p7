@php
    $thumbUrl = null;
    if (!empty($img)) {
        if (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])) {
            $thumbUrl = $img;
        } else {
            $clean = ltrim($img, '/');
            foreach (['', 'storage/', 'storage/menu/', 'images/', 'images/menu/', 'img/', 'img/menu/', 'gambar/', 'uploads/', 'assets/images/', 'assets/img/', 'menu/'] as $dir) {
                if (is_file(public_path($dir . $clean))) {
                    $thumbUrl = asset($dir . implode('/', array_map('rawurlencode', explode('/', $clean))));
                    break;
                }
            }
        }
    }
@endphp
@if ($thumbUrl)
    <img src="{{ $thumbUrl }}" alt="Foto menu" class="thumb {{ $size ?? '' }}">
@else
    <span class="thumb {{ $size ?? '' }}" aria-hidden="true">🍜</span>
@endif
