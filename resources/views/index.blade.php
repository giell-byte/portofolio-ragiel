<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio {{ $profile->nama }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .welcome { text-align: center; padding: 40px; }
        .welcome h1 { color: #00bcd4; }
    </style>
</head>
<body>
    <header>
        <h1>Portfolio Saya</h1>
        <p>Selamat datang di website portfolio saya</p>
    </header>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">Tentang Saya</a>
    </nav>

    <main>
        <section class="box welcome">
            <img src="{{ asset('images/' . $profile->foto) }}" class="profile-img" alt="Foto Profil">
            <h1>Halo, Saya {{ $profile->nama }} Atau biasa dipanggil {{ $profile->panggilan }}</h1>
            <p>{{ $profile->tagline_home }}</p>
            <a href="{{ route('about') }}" class="button" style="font-weight: bold;">
                Kenali Saya Lebih Dekat
            </a>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 {{ $profile->nama }}</p>
    </footer>
</body>
</html>
