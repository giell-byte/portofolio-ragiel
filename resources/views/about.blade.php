<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - {{ $profile->nama }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Tentang Saya</h1>
        <p>Mengenal saya lebih dekat</p>
    </header>

    <nav>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">Tentang Saya</a>
    </nav>

    <main>
        <section class="box">
            <h2>Profil Singkat</h2>
            <p>{{ $profile->profil_singkat }}</p>
        </section>

        <section class="box">
            <h2>Keahlian yang Sedang Saya Pelajari</h2>
            <table>
                <tr>
                    <th>No</th>
                    <th>Keahlian</th>
                </tr>
                @foreach($skills as $index => $skill)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $skill->nama_keahlian }}</td>
                </tr>
                @endforeach
            </table>
        </section>

        <section class="box">
            <h2>Personal Contact</h2>
            <p>
                Saya juga dapat dihubungi melalui
                <a href="https://wa.me/{{ $profile->whatsapp }}" target="_blank">
                    +62 838-3536-6736 (whatsapp)
                </a>
                atau
                <a href="mailto:{{ $profile->email }}" target="_blank">
                    {{ $profile->email }}
                </a>.
            </p>
        </section>

        <section class="box">
            <h2>Riwayat Pendidikan Saya</h2>
            <p>{{ $profile->riwayat_pendidikan }}</p>
        </section>

        <section class="box">
            <h2>Hubungi Saya</h2>
            @if(session('success'))
                <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>
            @endif
            <form action="{{ route('pesan.store') }}" method="POST">
                @csrf
                <label for="nama">Nama:</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Masukkan email" required>

                <label for="pesan">Pesan:</label>
                <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan..." required></textarea>

                <button type="submit">Kirim Pesan</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 {{ $profile->nama }}</p>
    </footer>
</body>
</html>
