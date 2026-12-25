<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Kos;
use App\Models\Transaksi;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SewaController extends Controller
{
    private function milik(Request $request)
    {
        return Transaksi::with('kos', 'pelanggan')->where('id_pelanggan', $request->user()->id_user);
    }

    public function beranda(Request $request)
    {
        return view('pelanggan.beranda', [
            'transaksi' => $this->milik($request)->latest()->take(5)->get(),
            'ringkasan' => [
                'belum_bayar' => $this->milik($request)->where('status_pembayaran', 'pending')->count(),
                'diterima' => $this->milik($request)->where('status_pesanan', 'diterima')->count(),
                'pesan_baru' => Chat::where('id_penerima', $request->user()->id_user)->where('is_read', false)->count(),
            ],
        ]);
    }

    public function sewa(Request $request, int $kos)
    {
        $kos = Kos::aktif()->findOrFail($kos);
        if ($kos->jumlah_kamar < 1) {
            return back()->with('error', 'Kamar sudah penuh.');
        }
        $data = $request->validate([
            'tanggal_mulai' => 'required|date_format:Y-m-d|after_or_equal:today',
            'durasi_bulan' => 'required|integer|min:1|max:24',
            'metode_pembayaran' => 'required|in:va,ewallet,qris',
        ]);
        $t = Transaksi::create($data + [
            'id_kos' => $kos->id_kos,
            'id_pelanggan' => $request->user()->id_user,
            'kode_nota' => 'GK-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
            'total_harga' => $kos->harga_per_bulan * $data['durasi_bulan'],
            'payment_gateway_ref' => 'SIM-'.Str::upper(Str::random(12)),
        ]);

        return redirect()->route('pelanggan.bayar', $t->id_transaksi);
    }

    public function bayar(Request $request, int $id)
    {
        return view('pelanggan.bayar', ['transaksi' => $this->milik($request)->findOrFail($id)]);
    }

    public function prosesBayar(Request $request, int $id)
    {
        $hasil = $request->validate(['hasil' => 'required|in:lunas,gagal'])['hasil'];

        DB::transaction(function () use ($request, $id, $hasil) {
            $t = $this->milik($request)->lockForUpdate()->findOrFail($id);
            abort_unless($t->status_pembayaran === 'pending', 409, 'Transaksi sudah diproses.');
            $t->update(['status_pembayaran' => $hasil]);
        });

        return redirect()->route('pelanggan.nota', $id)->with($hasil === 'lunas' ? 'success' : 'error', $hasil === 'lunas' ? 'Pembayaran berhasil.' : 'Pembayaran gagal. Buat pesanan baru untuk mencoba lagi.');
    }

    public function transaksi(Request $request)
    {
        $q = $this->milik($request)->latest();
        if ($s = $request->query('status')) {
            $q->where('status_pembayaran', $s);
        }

        return view('pelanggan.transaksi', ['transaksi' => $q->paginate(10)]);
    }

    public function nota(Request $request, int $id)
    {
        $t = $this->milik($request)->findOrFail($id);

        return view('pelanggan.nota', [
            'transaksi' => $t,
            'sudahDiulas' => Ulasan::where('id_kos', $t->id_kos)->where('id_pelanggan', $t->id_pelanggan)->exists(),
        ]);
    }

    public function ulasan(Request $request, int $kos)
    {
        $data = $request->validate(['rating' => 'required|integer|between:1,5', 'komentar' => 'required|string|max:1000']);
        $id = $request->user()->id_user;
        abort_unless($this->milik($request)->where('id_kos', $kos)->whereIn('status_pesanan', ['diterima', 'selesai'])->exists(), 403);
        if (Ulasan::where('id_kos', $kos)->where('id_pelanggan', $id)->exists()) {
            return back()->with('warning', 'Anda sudah mengulas kos ini.');
        }
        Ulasan::create($data + ['id_kos' => $kos, 'id_pelanggan' => $id]);

        return back()->with('success', 'Ulasan terkirim.');
    }
}
