@php
    $terkirim = old('_form'); // 'masuk' | 'daftar'
    $buka = $terkirim ?: session('buka_auth');
@endphp
<div class="modal fade" id="modalAuth" tabindex="-1" aria-labelledby="judulAuth" aria-hidden="true" data-open="{{ $buka }}" data-role="{{ old('role') }}">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content p-2">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h4" id="judulAuth">Masuk ke GoleKost</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div data-step="peran">
                    <p>Saya ingin masuk sebagai</p>
                    <button type="button" class="gk-role mb-3" data-pick-role="pelanggan">
                        <span class="fs-2" aria-hidden="true">🎒</span>
                        <span><strong class="d-block">Pelanggan</strong><span class="text-muted">Mencari dan menyewa kos</span></span>
                    </button>
                    <button type="button" class="gk-role" data-pick-role="owner">
                        <span class="fs-2" aria-hidden="true">🏠</span>
                        <span><strong class="d-block">Pemilik Properti</strong><span class="text-muted">Memasarkan kos dan menerima pesanan</span></span>
                    </button>
                </div>

                <div data-step="masuk" class="d-none">
                    <button type="button" class="btn btn-link p-0 mb-2" data-goto="peran">← Ganti peran</button>
                    <h3>Masuk sebagai <span data-role-label></span></h3>
                    <form action="{{ route('masuk.proses') }}" method="POST" class="form-underline" data-once>
                        @csrf
                        <input type="hidden" name="_form" value="masuk">
                        <input type="hidden" name="role">
                        <x-input id="masuk-email" name="email" label="Email" type="email" :show="$terkirim === 'masuk'" autocomplete="email" required />
                        <x-password-input id="masuk-password" :show="$terkirim === 'masuk'" />
                        <button class="btn btn-primary w-100" type="submit">Masuk</button>
                    </form>
                    <p class="text-center mt-3 mb-0">Belum punya akun? <button type="button" class="btn btn-link p-0 align-baseline" data-goto="daftar">Daftar sekarang</button></p>
                </div>

                <div data-step="daftar" class="d-none">
                    <button type="button" class="btn btn-link p-0 mb-2" data-goto="masuk">← Kembali ke masuk</button>
                    <h3>Daftar sebagai <span data-role-label></span></h3>
                    <form action="{{ route('daftar.proses') }}" method="POST" class="form-underline" data-once>
                        @csrf
                        <input type="hidden" name="_form" value="daftar">
                        <input type="hidden" name="role">
                        @php $d = $terkirim === 'daftar'; @endphp
                        <x-input id="daftar-nama" name="nama_lengkap" label="Nama lengkap" :show="$d" maxlength="100" required />
                        <x-input id="daftar-email" name="email" label="Email" type="email" :show="$d" required />
                        <x-input id="daftar-hp" name="no_hp" label="Nomor HP" type="tel" :show="$d" inputmode="numeric" pattern="[0-9+]{9,15}" required />
                        <div data-only-owner>
                            <x-input id="daftar-bank" name="nama_bank" label="Nama bank" :show="$d" required />
                            <x-input id="daftar-rek" name="no_rekening" label="Nomor rekening" :show="$d" inputmode="numeric" pattern="[0-9]{6,20}" required />
                            <div class="alert alert-info">Akun pemilik berstatus <strong>pending</strong> sampai admin memvalidasi data rekening.</div>
                        </div>
                        <x-password-input id="daftar-password" :show="$d" autocomplete="new-password" />
                        <x-password-input id="daftar-password2" name="password_confirmation" label="Ulangi password" :show="false" autocomplete="new-password" />
                        <button class="btn btn-primary w-100" type="submit">Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
