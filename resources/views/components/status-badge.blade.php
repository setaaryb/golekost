@props(['status'])
@php
    $warna = match ($status) {
        'aktif', 'lunas', 'diterima', 'berhasil', 'selesai', 'tampil' => 'success',
        'pending', 'menunggu', 'terbuka' => 'warning',
        'diproses' => 'info',
        'ditolak', 'diblokir', 'gagal' => 'danger',
        default => 'secondary',
    };
@endphp
<span {{ $attributes->merge(['class' => "badge rounded-pill bg-$warna-subtle text-$warna-emphasis border border-$warna-subtle"]) }}>{{ ucfirst($status) }}</span>
