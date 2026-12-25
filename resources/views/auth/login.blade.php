<!doctype html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Masuk | {{ config('buku.nama') }}</title>
</head>
<body class="login">
@include('partials.symbols')
<main class="login-shell">
    <section class="login-art">
        <img src="{{ route('aset', 'logo.png') }}" alt="" width="88" height="88">
        <div><p>{{ config('buku.nama') }}</p><h1>{{ config('buku.organisasi') }}</h1></div>
        <p class="motto">{{ config('buku.kota') }}</p>
    </section>
    <section class="login-main">
        <div class="login-box">
            <h2>Masuk sebagai admin</h2>
            <p class="muted">Khusus pengurus yang mengelola kas.</p>
            @include('partials.alerts')
            <form action="{{ route('login') }}" method="post" class="form-stack">
                @csrf
                <label class="field">Nama pengguna
                    <input name="username" value="{{ old('username') }}" required autocomplete="username" autocapitalize="none" spellcheck="false" placeholder="Masukkan nama pengguna">
                </label>
                @include('partials.password', ['label' => 'Kata sandi', 'name' => 'password', 'autocomplete' => 'current-password'])
                <button class="btn primary">Masuk</button>
            </form>
            <p class="login-help"><a class="text-link" href="{{ route('dashboard') }}">Kembali ke ringkasan kas</a></p>
        </div>
    </section>
</main>
</body>
</html>
