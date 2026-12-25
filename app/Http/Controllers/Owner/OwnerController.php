<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Kos;
use App\Models\PenarikanSaldo;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OwnerController extends Controller
{
    private function kosSaya(Request $request)
    {
        return Kos::where('id_owner', $request->user()->id_user);
    }

    private function pesananSaya(Request $request)
    {
        return Transaksi::with('kos', 'pelanggan')->whereHas('kos', fn ($q) => $q->where('id_owner', $request->user()->id_user));
    }

    public function beranda(Request $request)
    {
        return view('pemilik.beranda', [
            'transaksi' => $this->pesananSaya($request)->latest()->take(5)->get(),
            'ringkasan' => [
                'menunggu' => $this->pesananSaya($request)->where('status_pesanan', 'menunggu')->count(),
                'aktif' => $this->kosSaya($request)->aktif()->count(),
                'pesan_baru' => Chat::where('id_penerima', $request->user()->id_user)->where('is_read', false)->count(),
            ],
        ]);
    }

    public function index(Request $request)
    {
        $q = $this->kosSaya($request)->latest();
        if ($s = $request->query('status')) {
            $q->where('status_listing', $s);
        }

        return view('pemilik.katalog', ['listings' => $q->paginate(10)]);
    }

    public function create()
    {
        return view('pemilik.form-kos', ['kos' => null]);
    }

    public function edit(Request $request, int $kos)
    {
        return view('pemilik.form-kos', ['kos' => $this->kosSaya($request)->findOrFail($kos)]);
    }

    public function store(Request $request)
    {
        Kos::create($this->isian($request) + ['id_owner' => $request->user()->id_user, 'status_listing' => 'pending']);

        return redirect()->route('owner.kos.index')->with('success', 'Listing diajukan ke admin.');
    }

    public function update(Request $request, int $kos)
    {
        $this->kosSaya($request)->findOrFail($kos)->update($this->isian($request) + ['status_listing' => 'pending', 'catatan_admin' => null]);

        return redirect()->route('owner.kos.index')->with('success', 'Perubahan diajukan ke admin.');
    }

    private function isian(Request $request): array
    {
        return $request->validate([
            'nama_kos' => 'required|string|max:150',
            'alamat' => 'required|string|max:1000',
            'deskripsi' => 'required|string|max:5000',
            'harga_per_bulan' => 'required|integer|min:1|max:1000000000',
            'jumlah_kamar' => 'required|integer|min:0|max:10000',
            'fasilitas' => 'required|string|max:500',
        ]);
    }

    public function pesanan(Request $request)
    {
        $q = $this->pesananSaya($request)->latest();
        if ($s = $request->query('status')) {
            $q->where('status_pesanan', $s);
        }

        return view('pemilik.pesanan', ['pesanan' => $q->paginate(10)]);
    }

    public function jawab(Request $request, int $id)
    {
        $status = $request->validate(['status_pesanan' => 'required|in:diterima,ditolak'])['status_pesanan'];

        DB::transaction(function () use ($request, $id, $status) {
            $t = $this->pesananSaya($request)->lockForUpdate()->findOrFail($id);
            abort_unless($t->status_pembayaran === 'lunas' && $t->status_pesanan === 'menunggu', 409, 'Pesanan tidak bisa diubah.');
            $t->update(['status_pesanan' => $status]);
            if ($status === 'diterima') {
                User::lockForUpdate()->findOrFail($request->user()->id_user)->increment('saldo', $t->total_harga);
            }
        });

        return back()->with('success', 'Pesanan '.$status.'.');
    }

    public function saldo(Request $request)
    {
        return view('pemilik.saldo', ['penarikan' => PenarikanSaldo::where('id_owner', $request->user()->id_user)->latest()->paginate(10)]);
    }

    public function tarik(Request $request)
    {
        $jumlah = (int) $request->validate(['jumlah_tarik' => 'required|integer|min:1'])['jumlah_tarik'];

        DB::transaction(function () use ($request, $jumlah) {
            $u = User::lockForUpdate()->findOrFail($request->user()->id_user);
            if ($jumlah > $u->saldo) {
                throw ValidationException::withMessages(['jumlah_tarik' => 'Saldo tidak cukup.']);
            }
            $u->decrement('saldo', $jumlah);
            // Simulasi: penarikan langsung berhasil.
            PenarikanSaldo::create([
                'id_owner' => $u->id_user, 'kode_nota' => 'WD-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
                'jumlah_tarik' => $jumlah, 'bank_tujuan' => $u->nama_bank, 'no_rekening' => $u->no_rekening, 'status_penarikan' => 'berhasil',
            ]);
        });

        return back()->with('success', 'Penarikan berhasil.');
    }

    public function nota(Request $request, int $id)
    {
        return view('pemilik.nota-penarikan', ['penarikan' => PenarikanSaldo::where('id_owner', $request->user()->id_user)->findOrFail($id)]);
    }

    public function transaksi(Request $request)
    {
        $q = $this->pesananSaya($request)->latest();
        if ($kos = $request->integer('kos')) {
            $q->where('id_kos', $kos);
        }

        return view('pemilik.transaksi', ['transaksi' => $q->paginate(10), 'properti' => $this->kosSaya($request)->get()]);
    }
}
