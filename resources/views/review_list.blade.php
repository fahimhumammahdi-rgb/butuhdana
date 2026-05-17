<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ulasan Saya - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { text-decoration: none; color: #555; font-weight: bold; margin-right: 20px; }
        .nav-links a.active { color: #27ae60; }
        .container { max-width: 800px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .review-box { border: 1px solid #eee; padding: 15px; border-radius: 6px; margin-bottom: 15px; background: #fafafa; }
        .rating { color: #f1c40f; font-size: 1.2em; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('peminjaman') }}">Ajukan Pinjaman</a>
            <a href="{{ route('review.list') }}" class="active">Ulasan Saya</a>
            <a href="{{ route('profil.show') }}">Profil Saya</a>
            <a href="{{ route('notifikasi.show') }}">Notifikasi ({{ $unreadNotifications }})</a>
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
        <h2>Riwayat Ulasan Pengalaman Anda</h2>
        @forelse($reviews as $rev)
            <div class="review-box">
                <div style="display: flex; justify-content: space-between;">
                    <strong>Pinjaman: Rp {{ number_format($rev->loan->jumlah_pinjaman) }}</strong>
                    <span class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $rev->rating ? '★' : '☆' }}
                        @endfor
                    </span>
                </div>
                <p style="color: #555; margin-top: 10px; font-style: italic;">"{{ $rev->komentar }}"</p>
                <small style="color: #aaa;">Dikirim pada: {{ $rev->created_at->format('d M Y H:i') }}</small>
            </div>
        @empty
            <p style="text-align: center; color: #7f8c8d; padding: 20px 0;">Anda belum pernah menulis ulasan pinjaman.</p>
        @endforelse  </div>
</body>
</html>