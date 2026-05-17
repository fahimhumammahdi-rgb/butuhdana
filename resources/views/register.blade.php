<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px 0; }
        .card { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 400px; }
        .card h2 { margin-top: 0; color: #2c3e50; text-align: center; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { width: 100%; background-color: #27ae60; color: white; border: none; padding: 10px; font-size: 1em; border-radius: 4px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Daftar Akun</h2>
        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Foto Profil</label>
                <input type="file" name="foto_profil" accept="image/*">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="nomor_telepon">
            </div>
            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label>Nama Bank</label>
                <input type="text" name="nama_bank" placeholder="Contoh: BCA, Mandiri">
            </div>
            <div class="form-group">
                <label>Nomor Rekening</label>
                <input type="text" name="nomor_rekening">
            </div>
            <button type="submit" class="btn">Registrasi</button>
        </form>
    </div>
</body>
</html>