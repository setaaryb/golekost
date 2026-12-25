@foreach (['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $key => $warna)
    @if (session($key))
        <div class="alert alert-{{ $warna }} alert-dismissible fade show" role="alert">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif
@endforeach
@if ($errors->any() && ! old('_form'))
    <div class="alert alert-danger" role="alert">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0">@foreach ($errors->all() as $pesan)<li>{{ $pesan }}</li>@endforeach</ul>
    </div>
@endif
