<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $saya = $request->user();
        $lawan = $kos = null;
        $pesan = collect();

        if ($request->filled('lawan')) {
            [$lawan, $kos] = $this->pasangan($saya, $request->integer('lawan'), $request->integer('kos') ?: null);
            $utas = fn () => Chat::where('id_kos', $kos?->id_kos)->where(fn ($w) => $w
                ->where(fn ($a) => $a->where('id_pengirim', $saya->id_user)->where('id_penerima', $lawan->id_user))
                ->orWhere(fn ($b) => $b->where('id_pengirim', $lawan->id_user)->where('id_penerima', $saya->id_user)));
            $utas()->where('id_penerima', $saya->id_user)->update(['is_read' => true]);
            $pesan = $utas()->orderBy('id_chat')->get();
        }

        $semua = Chat::with('kos')->where(fn ($w) => $w->where('id_pengirim', $saya->id_user)->orWhere('id_penerima', $saya->id_user))
            ->orderByDesc('id_chat')->get();
        $idLawan = fn ($c) => $c->id_pengirim === $saya->id_user ? $c->id_penerima : $c->id_pengirim;
        $orang = User::findMany($semua->map($idLawan)->unique())->keyBy('id_user');
        $percakapan = $semua->groupBy(fn ($c) => $idLawan($c).'-'.$c->id_kos)->map(fn ($g) => (object) [
            'lawan' => $orang[$idLawan($g->first())],
            'kos' => $g->first()->kos,
            'pesan_terakhir' => $g->first()->pesan,
            'belum_dibaca' => $g->where('id_penerima', $saya->id_user)->where('is_read', false)->count(),
        ])->values();

        return view('shared.chat', compact('percakapan', 'lawan', 'kos', 'pesan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['id_penerima' => 'required|integer', 'id_kos' => 'nullable|integer', 'pesan' => 'required|string|max:1000']);
        [$lawan, $kos] = $this->pasangan($request->user(), (int) $data['id_penerima'], isset($data['id_kos']) ? (int) $data['id_kos'] : null);

        Chat::create(['id_pengirim' => $request->user()->id_user, 'id_penerima' => $lawan->id_user, 'id_kos' => $kos?->id_kos, 'pesan' => $data['pesan']]);

        return redirect()->route('chat.index', ['lawan' => $lawan->id_user, 'kos' => $kos?->id_kos]);
    }

    /** Chat hanya antara pelanggan dan pemilik; kos (bila ada) harus milik si pemilik. */
    private function pasangan(User $saya, int $idLawan, ?int $idKos): array
    {
        $lawan = User::findOrFail($idLawan);
        abort_unless($lawan->role === ($saya->role === 'owner' ? 'pelanggan' : 'owner'), 403);
        $kos = $idKos ? Kos::findOrFail($idKos) : null;
        abort_if($kos && $kos->id_owner !== ($saya->role === 'owner' ? $saya->id_user : $lawan->id_user), 403);

        return [$lawan, $kos];
    }
}
