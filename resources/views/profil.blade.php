<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .nav-links a { text-decoration: none; color: #555; font-weight: bold; margin-right: 20px; }
        .nav-links a.active { color: #27ae60; }
        .container { max-width: 600px; margin: 30px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { background-color: #27ae60; color: white; border: none; padding: 12px 20px; font-size: 1em; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('peminjaman') }}">Ajukan Pinjaman</a>
            <a href="{{ route('review.list') }}">Ulasan Saya</a>
            <a href="{{ route('profil.show') }}" class="active">Profil Saya</a>
            <a href="{{ route('notifikasi.show') }}">Notifikasi ({{ $unreadNotifications }})</a>
        </div>
        <div style="display: flex; align-items: center;">
            @if($user->foto_profil)
                <img src="{{ Storage::url($user->foto_profil) }}" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; border: 1px solid #ccc;">
            @else
                <div style="width: 40px; height: 40px; border-radius: 50%; background-color: #ccc; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-weight: bold; color: white;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif
            <span><strong>{{ $user->name }}</strong></span>
        </div>
    </div>
    
    <div class="container">
        <h2>Pengaturan Profil Akun</h2>
        
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div style="text-align: center; margin-bottom: 25px;">
            @if($user->foto_profil)
                <img src="{{ Storage::url($user->foto_profil) }}" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #27ae60; padding: 3px;">
            @else
                <div style="width: 110px; height: 110px; border-radius: 50%; background-color: #ccc; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 2.5em; font-weight: bold; color: white;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif
            <p style="color: #7f8c8d; font-size: 0.9em; margin-top: 5px;">Status Akun: <strong style="color:#27ae60;">{{ strtoupper($user->status) }}</strong></p>
        </div>

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Ganti Foto Profil</label>
                <input type="file" name="foto_profil" accept="image/*">
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" required>
            </div>
            <div class="form-group">
                <label>Email (Tidak Dapat Diubah)</label>
                <input type="email" value="{{ $user->email }}" disabled style="background-color: #eee;">
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="nomor_telepon" value="{{ $user->nomor_telepon }}">
            </div>
            <div class="form-group">
                <label>Nomor Induk Kependudukan (NIK)</label>
                <input type="text" name="nik" value="{{ $user->nik }}">
            </div>
            <div class="form-group">
                <label>Alamat Rumah</label>
                <textarea name="alamat" rows="2" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">{{ $user->alamat }}</textarea>
            </div>
            <div class="form-group">
                <label>Nama Bank</label>
                <input type="text" name="nama_bank" value="{{ $user->nama_bank }}">
            </div>
            <div class="form-group">
                <label>Nomor Rekening</label>
                <input type="text" name="nomor_rekening" value="{{ $user->nomor_rekening }}">
            </div>
            <button type="submit" class="btn">Simpan Perubahan Profil</button>
        </form>
    </div>
</body>
</html>