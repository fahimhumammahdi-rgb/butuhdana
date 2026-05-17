<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Pinjaman - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { text-decoration: none; color: #555; font-weight: bold; margin-right: 20px; }
        .nav-links a.active { color: #27ae60; }
        .container { max-width: 500px; margin: 40px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; background-color: #27ae60; color: white; border: none; padding: 12px; font-size: 1em; border-radius: 4px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('peminjaman') }}" class="active">Ajukan Pinjaman</a>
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
        </div>
    </div>
    
    <div class="container">
        <h2>Formulir Pengajuan Pinjaman</h2>
        <form action="{{ url('/peminjaman') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Jumlah Pinjaman (Rupiah)</label>
                <input type="number" name="jumlah_pinjaman" required placeholder="Contoh: 5000000">
            </div>
            <div class="form-group">
                <label>Bunga</label>
                <input type="text" value="5%" disabled style="background-color: #eee;">
            </div>
            <div class="form-group">
                <label>Waktu Pembayaran (Durasi)</label>
                <select name="durasi_bulan" required>
                    <option value="3">3 Bulan</option>
                    <option value="6">6 Bulan</option>
                    <option value="12">12 Bulan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Alasan Pinjaman & Rencana Bisnis</label>
                <textarea name="alasan_pinjaman" rows="4" required placeholder="Jelaskan tujuan permodalan usaha..."></textarea>
            </div>
            <div class="form-group">
                    <label>Upload Dokumen Proposal Bisnis (.pdf, .doc, .docx)</label>
                    <input type="file" name="file_proposal_bisnis" accept=".pdf,.doc,.docx" required>
                    <small style="color: #7f8c8d; display:block; margin-top:2px;">*Wajib melampirkan berkas perencanaan bisnis formal.</small>
                </div>
            <button type="submit" class="btn">Kirim Pengajuan</button>
        </form>
    </div>
</body>
</html>