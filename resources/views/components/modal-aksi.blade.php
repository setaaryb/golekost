@props(['id', 'judul', 'tombol' => 'Simpan'])
<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-judul" aria-hidden="true" data-action-modal data-reopen="{{ $errors->any() ? old('_aksi') : '' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="POST" data-once>
            @csrf
            @method('PATCH')
            <input type="hidden" name="_aksi">
            <div class="modal-header">
                <h2 class="modal-title h5" id="{{ $id }}-judul">{{ $judul }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="fw-bold mb-1" data-fill="nama"></p>
                <p class="text-muted" data-fill="info"></p>
                {{ $slot }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">{{ $tombol }}</button>
            </div>
        </form>
    </div>
</div>
