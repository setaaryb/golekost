<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Nota</th><th>Kos</th>@role('owner', 'admin')<th>Pelanggan</th>@endrole<th>Mulai</th><th>Durasi</th><th class="text-end">Total</th><th>Pembayaran</th><th>Pesanan</th>@role('pelanggan')<th><span class="visually-hidden">Aksi</span></th>@endrole</tr></thead>
        <tbody>
        @forelse ($transaksi as $t)
            <tr>
                <td class="text-nowrap fw-bold">{{ $t->kode_nota }}</td>
                <td>{{ $t->kos->nama_kos }}</td>
                @role('owner', 'admin')<td>{{ $t->pelanggan->nama_lengkap }}</td>@endrole
                <td class="text-nowrap">{{ $t->tanggal_mulai->translatedFormat('d M Y') }}</td>
                <td class="text-nowrap">{{ $t->durasi_bulan }} bln</td>
                <td class="text-end">@rupiah($t->total_harga)</td>
                <td><x-status-badge :status="$t->status_pembayaran" /></td>
                <td><x-status-badge :status="$t->status_pesanan" /></td>
                @role('pelanggan')
                    <td class="text-nowrap">
                        @if ($t->status_pembayaran === 'pending')
                            <a class="btn btn-primary btn-sm" href="{{ route('pelanggan.bayar', $t->id_transaksi) }}">Bayar</a>
                        @else
                            <a class="btn btn-ghost btn-sm" href="{{ route('pelanggan.nota', $t->id_transaksi) }}">Lihat nota</a>
                        @endif
                    </td>
                @endrole
            </tr>
        @empty
            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$transaksi" />
