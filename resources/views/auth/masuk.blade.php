@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="container text-center py-5">
    <h1>Masuk untuk melanjutkan</h1>
    <p class="text-muted">Halaman ini hanya untuk pengguna terdaftar.</p>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk / Daftar</button>
</div>
@endsection

@push('scripts')
<script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance('#modalAuth').show());</script>
@endpush
