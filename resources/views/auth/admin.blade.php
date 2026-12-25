@extends('layouts.app')
@section('title', 'Masuk Admin')

@section('content')
<div class="container py-5" style="max-width:420px">
    <div class="card"><div class="card-body p-4">
        <h1 class="h4">Masuk Admin</h1>
        <form action="{{ route('admin.login.proses') }}" method="POST" data-once>
            @csrf
            <x-input name="email" label="Email" type="email" autocomplete="username" required />
            <x-password-input id="admin-password" />
            <button class="btn btn-primary w-100" type="submit">Masuk</button>
        </form>
    </div></div>
</div>
@endsection
