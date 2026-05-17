<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .navbar a { text-decoration: none; color: #333; font-weight: bold; margin-left: 15px; }
        .hero { max-width: 800px; margin: 80px auto; text-align: center; padding: 20px; }
        .hero h1 { color: #2c3e50; font-size: 2.5em; }
        .hero p { font-size: 1.2em; color: #7f8c8d; line-height: 1.6; }
        .btn { background-color: #27ae60; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <div>
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}" style="background-color: #27ae60; color: white; padding: 8px 15px; border-radius: 4px;">Daftar</a>
        </div>
    </div>
    <div class="hero">
        <h1>Wujudkan Ide Bisnis Kreatif Anda</h1>
        <p>ButuhDana memberikan solusi akses permodalan nyata bagi perintis usaha. Bangkitkan finansial dan realisasikan masa depan bisnis Anda bersama kami.</p>
        <a href="{{ route('register') }}" class="btn">Mulai Ajukan Sekarang</a>
    </div>
</body>
</html>