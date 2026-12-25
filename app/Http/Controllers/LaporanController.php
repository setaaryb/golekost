<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        return view('shared.laporan', ['laporan' => Laporan::where('id_pelapor', $request->user()->id_user)->latest()->paginate(10)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul_laporan' => 'required|string|max:150',
            'isi_laporan' => 'required|string|max:2000',
            'id_kos' => 'bail|nullable|integer|exists:kos,id_kos',
            'id_terlapor' => 'bail|nullable|integer|exists:users,id_user',
        ]);
        if (! empty($data['id_kos'])) {
            $data['id_terlapor'] = Kos::find($data['id_kos'])->id_owner;
        }
        Laporan::create($data + ['id_pelapor' => $request->user()->id_user]);

        return redirect()->route('laporan.index')->with('success', 'Laporan terkirim.');
    }
}
