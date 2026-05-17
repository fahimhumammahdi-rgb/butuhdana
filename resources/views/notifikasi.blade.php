<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi Anda - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { text-decoration: none; color: #555; font-weight: bold; margin-right: 20px; }
        .nav-links a.active { color: #27ae60; }
        .container { max-width: 600px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .notif-item { border-bottom: 1px solid #eee; padding: 15px 0; }
        .notif-title { font-weight: bold; color: #2c3e50; font-size: 1.1em; }
        .notif-body { color: #7f8c8d; margin-top: 5px; }
        .notif-time { font-size: 0.8em; color: #b2bec3; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('peminjaman') }}">Ajukan Pinjaman</a>
            <a href="{{ route('review.list') }}">Ulasan Saya</a>
            <a href="{{ route('profil.show') }}">Profil Saya</a>
            <a href="{{ route('notifikasi.show') }}" class="active">Notifikasi ({{ $unreadNotifications }})</a>
        </div>
        <div style="display: flex; align-items: center;">
            @if(Auth::user()->foto_profil)
                <img src="{{ Storage::url(Auth::user()->foto_profil) }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; border: 1px solid #ccc;">
            @else
                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: bold; color: white;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            @endif
            <span><strong>{{ Auth::user()->name }}</strong></span>
        </div>
    </div>
    <div class="container">
        <h2>Notifikasi Aplikasi</h2>
        @forelse($notifications as $notif)
            <div class="notif-item">
                <div class="notif-title">{{ $notif->judul }}</div>
                <div class="notif-body">{{ $notif->pesan }}</div>
                <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
            </div>
        @empty
            <p style="text-align: center; color: #7f8c8d; padding: 20px 0;">Tidak ada notifikasi baru.</p>
        @endforelse
    </div>
</body>
</html>