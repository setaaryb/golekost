<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KatalogController extends Controller
{
    public function beranda()
    {
        return view('beranda', ['terbaru' => Kos::aktif()->denganRating()->latest()->take(8)->get()]);
    }

    public function index(Request $request)
    {
        $like = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $q = Kos::aktif()->denganRating();

        if ($kata = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('nama_kos', $like, "%$kata%")->orWhere('alamat', $like, "%$kata%"));
        }
        if ($min = $request->integer('harga_min')) {
            $q->where('harga_per_bulan', '>=', $min);
        }
        if ($max = $request->integer('harga_max')) {
            $q->where('harga_per_bulan', '<=', $max);
        }
        if ($fasilitas = (string) $request->query('fasilitas')) {
            $q->where('fasilitas', $like, "%$fasilitas%");
        }
        match ($request->query('urut')) {
            'termurah' => $q->orderBy('harga_per_bulan'),
            'termahal' => $q->orderByDesc('harga_per_bulan'),
            default => $q->latest(),
        };

        return view('katalog.index', ['listings' => $q->paginate(12)->withQueryString()]);
    }

    public function show(Request $request, int $kos)
    {
        $kos = Kos::findOrFail($kos);
        $u = $request->user();
        abort_unless($kos->status_listing === 'aktif' || $u?->role === 'admin' || $u?->id_user === $kos->id_owner, 404);

        return view('katalog.show', [
            'kos' => $kos,
            'ulasan' => $kos->ulasan()->where('status_ulasan', 'tampil')->with('pelanggan')->latest()->get(),
        ]);
    }
}
