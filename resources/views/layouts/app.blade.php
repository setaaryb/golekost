@extends('layouts.base')

@section('body')
    <main id="konten">
        <div class="container mt-3">@include('partials.flash')</div>
        @yield('content')
    </main>
    @include('partials.footer')
@endsection
