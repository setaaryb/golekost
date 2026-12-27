@extends('layouts.dashboard')
@section('title', auth()->user()->role === 'owner' ? 'Chat pelanggan' : 'Chat pemilik')

@section('content')
<button class="btn btn-ghost btn-sm d-md-none mb-2" data-bs-toggle="offcanvas" data-bs-target="#daftarChat">Daftar percakapan</button>
<div class="card"><div class="row g-0">
    <div class="col-md-4 border-end">
        <div class="offcanvas-md offcanvas-start" tabindex="-1" id="daftarChat" aria-label="Daftar percakapan">
            <div class="offcanvas-header"><strong>Percakapan</strong><button class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#daftarChat" aria-label="Tutup"></button></div>
            <div class="offcanvas-body d-block p-0">
                <div class="list-group list-group-flush">
                    @forelse ($percakapan as $p)
                        <a class="list-group-item list-group-item-action @if($lawan && $lawan->id_user === $p->lawan->id_user && ($kos->id_kos ?? null) === ($p->kos->id_kos ?? null)) bg-success-subtle @endif"
                           href="{{ route('chat.index', ['lawan' => $p->lawan->id_user, 'kos' => $p->kos->id_kos ?? null]) }}">
                            <div class="d-flex justify-content-between"><strong>{{ $p->lawan->nama_lengkap }}</strong>
                                @if ($p->belum_dibaca) <span class="badge rounded-pill text-bg-success">{{ $p->belum_dibaca }}<span class="visually-hidden"> belum dibaca</span></span> @endif</div>
                            <div class="small-caption text-muted">{{ $p->kos->nama_kos ?? 'Umum' }}</div>
                            <div class="text-truncate">{{ $p->pesan_terakhir }}</div>
                        </a>
                    @empty
                        <div class="p-3 text-muted">Belum ada percakapan.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 d-flex flex-column">
        @if ($lawan)
            <div class="border-bottom p-3"><strong class="text-break">{{ $lawan->nama_lengkap }}</strong><div class="small-caption text-muted text-truncate">{{ $kos->nama_kos ?? 'Percakapan umum' }}</div></div>
            <div class="gk-thread p-3 d-flex flex-column gap-2">
                @forelse ($pesan as $c)
                    @php $saya = $c->id_pengirim === auth()->user()->id_user; @endphp
                    <div class="gk-bubble {{ $saya ? 'mine align-self-end' : 'align-self-start' }}">{{ $c->pesan }}<div class="small-caption text-muted text-end">{{ $c->created_at->format('d/m H:i') }}@if($saya) · {{ $c->is_read ? 'Dibaca' : 'Terkirim' }}@endif</div></div>
                @empty
                    <div class="text-muted m-auto text-center">Mulai dengan menanyakan ketersediaan kamar.</div>
                @endforelse
            </div>
            <form class="border-top p-2 p-sm-3" action="{{ route('chat.store') }}" method="POST" data-once>
                @csrf
                <input type="hidden" name="id_penerima" value="{{ $lawan->id_user }}">
                <input type="hidden" name="id_kos" value="{{ $kos->id_kos ?? '' }}">
                <div class="d-flex gap-2"><input class="form-control @error('pesan') is-invalid @enderror" name="pesan" value="{{ old('pesan') }}" maxlength="1000" placeholder="Tulis pesan…" aria-label="Pesan" required><button class="btn btn-primary flex-shrink-0" type="submit">Kirim</button></div>
                @error('pesan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </form>
        @else
            <div class="p-5 text-center text-muted">Pilih percakapan untuk mulai membaca.</div>
        @endif
    </div>
</div></div>
@endsection
