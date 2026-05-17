<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Manajemen Admin - ButuhDana</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; padding: 15px 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; color: white; }
        .container { max-width: 1200px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block; border: none; cursor: pointer; color: white; font-size: 0.9em; }
        .btn-green { background-color: #27ae60; }
        .btn-red { background-color: #c0392b; }
        .btn-blue { background-color: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; color: #333; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
        .bg-waiting { background-color: #ffeaa7; color: #d63031; }
        .bg-approved { background-color: #badc58; color: #6ab04c; }
        .bg-rejected { background-color: #ff7675; color: #d63031; }
    </style>
</head>
<body>
    <div class="navbar">
        <div style="font-size: 1.5em; font-weight: bold; color: #2bec76;">ButuhDana <span style="font-size: 0.6em; color: #fff; font-weight: normal; background: #e74c3c; padding: 3px 8px; border-radius: 10px; margin-left: 5px;">Admin</span></div>
        <div>
            <span style="margin-right: 20px;">Admin: <strong>{{ Auth::user()->name }}</strong></span>
            <a href="{{ route('dashboard') }}" style="color: #fff; text-decoration: none; font-weight: bold; margin-right: 20px;">Ke Dashboard User</a>
        </div>
    </div>
    
    <div class="container">
        <h2>Daftar Seluruh Pengajuan Masuk</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Peminjam</th>
                    <th>Jumlah Dana</th>
                    <th>Tenor</th>
                    <th>Alasan Pengajuan</th>
                    <th>Berkas Dokumen</th>
                    <th>Status Sistem</th>
                    <th style="text-align: center;">Tindakan Persetujuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allLoans as $loan)
                    <tr>
                        <td><strong>{{ $loan->user->name }}</strong></td>
                        <td>Rp {{ number_format($loan->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td>{{ $loan->durasi_bulan }} Bln</td>
                        <td>{{ $loan->alasan_pinjaman }}</td>
                        <td>
                            @if($loan->file_proposal_bisnis)
                                <a href="{{ Storage::url($loan->file_proposal_bisnis) }}" target="_blank" class="btn btn-blue" style="padding: 4px 8px; font-size: 0.85em;">📄 Lihat Proposal</a>
                            @else
                                <span style="color: #95a5a6; font-style: italic;">Tidak ada berkas</span>
                            @endif
                        </td>
                        <td>
                            @if($loan->status == 'menunggu')
                                <span class="badge bg-waiting">Menunggu Review</span>
                            @elseif($loan->status == 'disetujui')
                                <span class="badge bg-approved">Disetujui</span>
                            @elseif($loan->status == 'ditolak')
                                <span class="badge bg-rejected">Ditolak</span>
                            @else
                                <span class="badge" style="background:#ccc;">{{ $loan->status }}</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if($loan->status == 'menunggu')
                                <div style="display: flex; justify-content: center; gap: 5px;">
                                    <form action="{{ route('admin.loan.approve', $loan->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-green">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.loan.reject', $loan->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-red">Tolak</button>
                                    </form>
                                </div>
                            @else
                                <span style="color: #7f8c8d; font-size: 0.9em;">Sudah Diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #7f8c8d;">Belum ada riwayat pengajuan pinjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>