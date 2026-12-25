@extends('layouts.dashboard')
@section('title', 'Riwayat transaksi')
@section('subtitle', 'Saring per properti.')

@section('content')
<form class="bg-surface border rounded-3 p-3 mb-3 d-flex flex-wrap gap-2 align-items-end" method="GET" action="{{ route('owner.transaksi') }}">
    <div><label class="form-label" for="kos">Properti</label>
        <select class="form-select" id="kos" name="kos"><option value="">Semua properti</option>
            @foreach ($properti as $k)<option value="{{ $k->id_kos }}" @selected(request('kos') == $k->id_kos)>{{ $k->nama_kos }}</option>@endforeach
        </select></div>
    <button class="btn btn-primary" type="submit">Terapkan</button>
</form>
@include('partials.tabel-transaksi')
@endsection
