<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\Laporan;
use App\Models\Transaksi;
use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function beranda()
    {
        return view('admin.beranda', ['ringkasan' => [
            'owner_pending' => User::where('role', 'owner')->where('status_akun', 'pending')->count(),
            'listing_pending' => Kos::where('status_listing', 'pending')->count(),
            'laporan_terbuka' => Laporan::where('status_laporan', 'terbuka')->count(),
            'transaksi' => Transaksi::count(),
        ]]);
    }

    public function pemilik()
    {
        return view('admin.pemilik', ['pemilik' => User::where('role', 'owner')->where('status_akun', 'pending')->oldest()->paginate(10)]);
    }

    public function validasi(Request $request, int $id)
    {
        $data = $request->validate(['status_akun' => 'required|in:aktif,ditolak', 'catatan_moderasi' => 'required_if:status_akun,ditolak|nullable|string|max:1000']);
        User::where('role', 'owner')->where('status_akun', 'pending')->findOrFail($id)->update($data);

        return back()->with('success', 'Akun diperbarui.');
    }

    public function listing(Request $request)
    {
        $q = Kos::with('owner')->latest();
        if ($s = $request->query('status')) {
            $q->where('status_listing', $s);
        }

        return view('admin.listing', ['listings' => $q->paginate(10)]);
    }

    public function moderasiListing(Request $request, int $id)
    {
        $data = $request->validate(['status_listing' => 'required|in:aktif,ditolak,nonaktif', 'catatan_admin' => 'required_if:status_listing,ditolak,nonaktif|nullable|string|max:1000']);
        Kos::whereIn('status_listing', ['pending', 'aktif'])->findOrFail($id)->update($data);

        return back()->with('success', 'Listing diperbarui.');
    }

    public function ulasan(Request $request)
    {
        $q = Ulasan::with('kos', 'pelanggan')->latest();
        if ($s = $request->query('status')) {
            $q->where('status_ulasan', $s);
        }

        return view('admin.ulasan', ['ulasan' => $q->paginate(10)]);
    }

    public function toggleUlasan(int $id)
    {
        $u = Ulasan::findOrFail($id);
        $u->update(['status_ulasan' => $u->status_ulasan === 'tampil' ? 'disembunyikan' : 'tampil']);

        return back()->with('success', 'Ulasan diperbarui.');
    }

    public function users(Request $request)
    {
        $q = User::where('role', '!=', 'admin')->latest();
        if ($role = $request->query('role')) {
            $q->where('role', $role);
        }
        if ($kata = trim((string) $request->query('q'))) {
            $like = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $q->where(fn ($w) => $w->where('nama_lengkap', $like, "%$kata%")->orWhere('email', $like, "%$kata%"));
        }

        return view('admin.users', ['users' => $q->paginate(10)]);
    }

    public function moderasiUser(Request $request, int $id)
    {
        $data = $request->validate(['status_akun' => 'required|in:aktif,diblokir', 'catatan_moderasi' => 'required_if:status_akun,diblokir|nullable|string|max:1000']);
        $dari = $data['status_akun'] === 'aktif' ? 'diblokir' : 'aktif';
        User::where('role', '!=', 'admin')->where('status_akun', $dari)->findOrFail($id)->update($data);

        return back()->with('success', 'Pengguna diperbarui.');
    }

    public function laporan(Request $request)
    {
        $q = Laporan::with('pelapor', 'terlapor', 'kos')->latest();
        if ($s = $request->query('status')) {
            $q->where('status_laporan', $s);
        }

        return view('admin.laporan', ['laporan' => $q->paginate(10)]);
    }

    public function tanggapi(Request $request, int $id)
    {
        $data = $request->validate(['status_laporan' => 'required|in:diproses,selesai', 'tanggapan_admin' => 'required|string|max:2000']);
        $l = Laporan::findOrFail($id);
        $maju = ['terbuka' => 'diproses', 'diproses' => 'selesai'][$l->status_laporan] ?? null;
        abort_unless($data['status_laporan'] === $maju, 409, 'Status laporan hanya bisa maju.');
        $l->update($data);

        return back()->with('success', 'Tanggapan tersimpan.');
    }

    public function transaksi(Request $request)
    {
        $q = Transaksi::with('kos', 'pelanggan')->latest();
        if ($s = $request->query('status')) {
            $q->where('status_pembayaran', $s);
        }

        return view('admin.transaksi', ['transaksi' => $q->paginate(15)]);
    }
}
