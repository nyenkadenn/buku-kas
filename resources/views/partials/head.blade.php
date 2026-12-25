<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#151515">
<link rel="icon" href="{{ route('aset', 'logo.png') }}" type="image/png">
<link rel="preload" href="{{ route('aset', 'dm-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ route('aset', ['file' => 'app.css', 'v' => substr((string) @md5_file(public_path('aset/app.css')), 0, 8)]) }}">
<script src="{{ route('aset', ['file' => 'app.js', 'v' => substr((string) @md5_file(public_path('aset/app.js')), 0, 8)]) }}" defer></script>
