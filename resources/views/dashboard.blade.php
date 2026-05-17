<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { text-decoration: none; color: #555; font-weight: bold; margin-right: 20px; }
        .nav-links a.active { color: #27ae60; }
        .container { max-width: 1000px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .btn { background-color: #27ae60; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; }
        .btn-blue { background-color: #2980b9; }
        .btn-orange { background-color: #e67e22; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('peminjaman') }}">Ajukan Pinjaman</a>
            <a href="{{ route('review.list') }}">Ulasan Saya</a>
            <a href="{{ route('profil.show') }}">Profil Saya</a>
            <a href="{{ route('notifikasi.show') }}">Notifikasi ({{ $unreadNotifications }})</a>
        </div>
        <div style="display: flex; align-items: center;">
            @if(Auth::user()->foto_profil)
                <img src="{{ Storage::url(Auth::user()->foto_profil) }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; border: 1px solid #ccc;">
            @else
                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: bold; color: white;">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            @endif
            <span style="margin-right: 20px;">Halo, <strong>{{ Auth::user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="background: none; border: none; color: #c0392b; cursor: pointer; font-weight: bold;">Keluar</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Data Pengajuan Pinjaman Anda</h2>
            <a href="{{ route('peminjaman') }}" class="btn">Ajukan Pinjaman Baru</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Jumlah Pinjaman</th>
                    <th>Bunga</th>
                    <th>Durasi</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td>Rp {{ number_format($loan->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td>{{ $loan->bunga_persen }}%</td>
                        <td>{{ $loan->durasi_bulan }} Bulan</td>
                        <td>{{ $loan->alasan_pinjaman }}</td>
                        <td><strong>{{ ucfirst($loan->status) }}</strong></td>
                        <td>
                            @if($loan->status == 'menunggu')
                                <span style="color: #e67e22; font-weight: bold;">Menunggu Review Admin</span>
                            @elseif($loan->status == 'ditolak')
                                <span style="color: #c0392b; font-weight: bold;">Ditolak</span>
                            @elseif($loan->status == 'disetujui')
                                <a href="{{ route('pembayaran.show', $loan->id) }}" class="btn btn-orange" style="padding: 5px 10px; font-size: 0.9em;">Cicilan</a>
                            @elseif($loan->status == 'lunas')
                                @if(!$loan->review)
                                    <a href="{{ route('review.form', $loan->id) }}" class="btn btn-blue" style="padding: 5px 10px; font-size: 0.9em;">Tulis Ulasan</a>
                                @else
                                    <span style="color: #7f8c8d;">Selesai Diulas</span>
                                @endif
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #7f8c8d;">Belum ada pengajuan pinjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>