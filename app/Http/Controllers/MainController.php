<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LoanApplication;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MainController extends Controller
{
    public function showWelcome()
    {
        return view('welcome');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_profil')) {
            $fotoPath = $request->file('foto_profil')->store('profil', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'foto_profil' => $fotoPath,
            'nomor_telepon' => $request->nomor_telepon,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'nomor_rekening' => $request->nomor_rekening,
            'nama_bank' => $request->nama_bank,
        ]);

        Auth::login($user);

        Notification::create([
            'user_id' => $user->id,
            'judul' => 'Selamat Datang!',
            'pesan' => 'Akun Anda telah berhasil dibuat di ButuhDana.',
            'tipe' => 'info',
        ]);

        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function dashboard()
    {
        $loans = LoanApplication::where('user_id', Auth::id())->get();
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('dashboard', compact('loans', 'unreadNotifications'));
    }

    public function showPeminjaman()
    {
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('peminjaman', compact('unreadNotifications'));
    }

    public function ajukanPeminjaman(Request $request)
    {  
    $request->validate([
        'jumlah_pinjaman' => 'required|numeric',
        'durasi_bulan' => 'required|integer',
        'alasan_pinjaman' => 'required|string',
        'file_proposal_bisnis' => 'required|file|mimes:pdf,doc,docx|max:5120',
    ]);

    $proposalPath = null;
    if ($request->hasFile('file_proposal_bisnis')) {
        $proposalPath = $request->file('file_proposal_bisnis')->store('proposal', 'public');
    }

    LoanApplication::create([
        'user_id' => Auth::id(),
        'jumlah_pinjaman' => $request->jumlah_pinjaman,
        'bunga_persen' => 5,
        'durasi_bulan' => $request->durasi_bulan,
        'alasan_pinjaman' => $request->alasan_pinjaman,
        'file_proposal_bisnis' => $proposalPath, // Sesuai kolom database Anda
        'status' => 'menunggu',
    ]);

    Notification::create([
        'user_id' => Auth::id(),
        'judul' => 'Pengajuan Menunggu Persetujuan',
        'pesan' => 'Pengajuan modal sebesar Rp ' . number_format($request->jumlah_pinjaman) . ' berhasil dikirim. Menunggu verifikasi berkas proposal oleh Admin.',
        'tipe' => 'pinjaman',
    ]);

    return redirect()->route('dashboard');
    }

    public function showPembayaran($loan_id)
    {
        $loan = LoanApplication::where('id', $loan_id)->where('user_id', Auth::id())->firstOrFail();
        $payments = Payment::where('loan_application_id', $loan_id)->get();
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('pembayaran', compact('loan', 'payments', 'unreadNotifications'));
    }

    public function bayarCicilan(Request $request, $loan_id)
    {
        $loan = LoanApplication::where('id', $loan_id)->where('user_id', Auth::id())->firstOrFail();
        
        $totalCicilanTerbayar = Payment::where('loan_application_id', $loan_id)->count();
        $nomorCicilanBaru = $totalCicilanTerbayar + 1;
        
        $jumlahCicilanPerBulan = ($loan->jumlah_pinjaman + ($loan->jumlah_pinjaman * ($loan->bunga_persen / 100))) / $loan->durasi_bulan;
        $totalHutang = $loan->jumlah_pinjaman + ($loan->jumlah_pinjaman * ($loan->bunga_persen / 100));
        $sisaHutang = $totalHutang - ($jumlahCicilanPerBulan * $nomorCicilanBaru);

        Payment::create([
            'loan_application_id' => $loan_id,
            'user_id' => Auth::id(),
            'nomor_cicilan' => $nomorCicilanBaru,
            'jumlah_bayar' => $jumlahCicilanPerBulan,
            'sisa_hutang' => max(0, $sisaHutang),
            'status' => 'lunas',
        ]);

        Notification::create([
            'user_id' => Auth::id(),
            'judul' => 'Pembayaran Berhasil',
            'pesan' => 'Cicilan ke-' . $nomorCicilanBaru . ' untuk pinjaman Anda telah lunas.',
            'tipe' => 'pembayaran',
        ]);

        if ($nomorCicilanBaru >= $loan->durasi_bulan) {
            $loan->update(['status' => 'lunas']);
            
            Notification::create([
                'user_id' => Auth::id(),
                'judul' => 'Pinjaman Lunas!',
                'pesan' => 'Selamat, seluruh komponen pinjaman Anda telah diselesaikan.',
                'tipe' => 'info',
            ]);
        }

        return redirect()->route('pembayaran.show', $loan_id);
    }

    public function listReview()
    {
        $reviews = Review::where('user_id', Auth::id())->with('loan')->get();
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('review_list', compact('reviews', 'unreadNotifications'));
    }

    public function showReview($loan_id)
    {
        $loan = LoanApplication::where('id', $loan_id)->where('user_id', Auth::id())->firstOrFail();
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('review', compact('loan', 'unreadNotifications'));
    }

    public function simpanReview(Request $request, $loan_id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'loan_application_id' => $loan_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('review.list');
    }

    public function showProfil()
    {
        $user = Auth::user();
        $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
        return view('profil', compact('user', 'unreadNotifications'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'foto_profil' => 'nullable|image|max:2048',
        ]);

        $user = Auth::user();
        
        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $fotoPath = $request->file('foto_profil')->store('profil', 'public');
            $user->foto_profil = $fotoPath;
        }

        $user->name = $request->name;
        $user->nomor_telepon = $request->nomor_telepon;
        $user->nik = $request->nik;
        $user->alamat = $request->alamat;
        $user->nama_bank = $request->nama_bank;
        $user->nomor_rekening = $request->nomor_rekening;
        
        /** @var \App\Models\User $user */
        $user->save();

        return back()->with('success', 'Profil Anda telah berhasil diperbarui.');
    }

    public function showNotifikasi()
    {
        $notifications = Notification::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        Notification::where('user_id', Auth::id())->update(['is_read' => true]);
        $unreadNotifications = 0;
        return view('notifikasi', compact('notifications', 'unreadNotifications'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }

    
   public function adminDashboard()
{
    $allLoans = LoanApplication::with('user')->orderBy('created_at', 'desc')->get();
    $unreadNotifications = Notification::where('user_id', Auth::id())->where('is_read', false)->count();
    return view('admin_dashboard', compact('allLoans', 'unreadNotifications'));
}

public function adminApprove($id)
{
    $loan = LoanApplication::findOrFail($id);
    $loan->update(['status' => 'disetujui']);

    Notification::create([
        'user_id' => $loan->user_id,
        'judul' => 'Pengajuan Pinjaman DISETUJUI! 🎉',
        'pesan' => 'Selamat, proposal Anda lolos verifikasi. Pinjaman sebesar Rp ' . number_format($loan->jumlah_pinjaman) . ' telah disetujui. Silakan cek dashboard untuk mulai membayar cicilan.',
        'tipe' => 'info',
    ]);

    return back()->with('success', 'Berhasil menyetujui pengajuan pinjaman.');
}

public function adminReject($id)
{
    $loan = LoanApplication::findOrFail($id);
    $loan->update(['status' => 'ditolak']);

    Notification::create([
        'user_id' => $loan->user_id,
        'judul' => 'Pengajuan Pinjaman Ditolak',
        'pesan' => 'Maaf, pengajuan pinjaman Anda sebesar Rp ' . number_format($loan->jumlah_pinjaman) . ' ditolak karena analisis kelayakan proposal bisnis belum memenuhi kriteria.',
        'tipe' => 'info',
    ]);

    return back()->with('error', 'Pengajuan pinjaman telah ditolak.');
}
}