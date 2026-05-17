<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Cicilan</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #ffffff; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .btn { background-color: #27ae60; color: white; border: none; padding: 10px 20px; font-size: 1em; border-radius: 4px; cursor: pointer; font-weight: bold; text-decoration: none; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #27ae60;">ButuhDana</div>
        <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #333; font-weight: bold;">Kembali</a>
    </div>
    <div class="container">
        <h2>Laman Pembayaran</h2>
        <p>Total Pinjaman Awal: <strong>Rp {{ number_format($loan->jumlah_pinjaman) }}</strong> (Bunga {{ $loan->bunga_percent }}%)</p>
        
        @if($loan->status != 'lunas')
            <form action="{{ route('pembayaran.bayar', $loan->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn">Bayar Cicilan Bulan Ini</button>
            </form>
        @else
            <p style="color: #27ae60; font-weight: bold;">Pinjaman Ini Sudah Lunas!</p>
        @endif

        <h3>Riwayat Pembayaran Cicilan</h3>
        <table>
            <thead>
                <tr>
                    <th>Cicilan Ke</th>
                    <th>Jumlah Dibayar</th>
                    <th>Sisa Hutang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->nomor_cicilan }}</td>
                        <td>Rp {{ number_format($payment->jumlah_bayar) }}</td>
                        <td>Rp {{ number_format($payment->sisa_hutang) }}</td>
                        <td><span style="color: green; font-weight: bold;">{{ ucfirst($payment->status) }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #7f8c8d;">Belum ada riwayat pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>