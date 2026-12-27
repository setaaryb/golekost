@extends('layouts.base')

@section('body')
    <main id="konten">
        @if (session('success') || session('error') || session('warning') || session('info') || ($errors->any() && ! old('_form')))
            <div class="container pt-3">@include('partials.flash')</div>
        @endif
        @yield('content')
    </main>
    @include('partials.footer')
@endsection
