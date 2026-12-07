{{-- Tab Ubah Password --}}
<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="profile-subpanel h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="loan-icon-box icon-bg-amber" style="width: 34px; height: 34px; font-size: 0.95rem; border-radius: 10px;">
                    <i class="bi bi-shield-lock-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0">Ubah Password Akun</h6>
                    <small class="text-muted">Gunakan kombinasi kata sandi yang kuat dan mudah Anda ingat.</small>
                </div>
            </div>

            <form id="formUpdatePassword" action="{{ route('profile.update_password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="current_password" class="form-label fw-semibold small mb-1">Password Saat Ini <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror"
                            id="current_password" name="current_password" placeholder="Masukkan password saat ini" autocomplete="current-password">
                        <button class="btn btn-outline-secondary btn-toggle-pwd" type="button" data-target="#current_password" title="Lihat/Sembunyikan">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-block" id="current_password_error">@error('current_password'){{ $message }}@enderror</div>
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label fw-semibold small mb-1">Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('new_password') is-invalid @enderror"
                            id="new_password" name="new_password" placeholder="Minimal 8 karakter" autocomplete="new-password">
                        <button class="btn btn-outline-secondary btn-toggle-pwd" type="button" data-target="#new_password" title="Lihat/Sembunyikan">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-block" id="new_password_error">@error('new_password'){{ $message }}@enderror</div>
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label fw-semibold small mb-1">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('new_password_confirmation') is-invalid @enderror"
                            id="new_password_confirmation" name="new_password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password">
                        <button class="btn btn-outline-secondary btn-toggle-pwd" type="button" data-target="#new_password_confirmation" title="Lihat/Sembunyikan">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="small mt-1 d-none" id="passwordMatchHint"></div>
                    <div class="invalid-feedback d-block" id="new_password_confirmation_error">@error('new_password_confirmation'){{ $message }}@enderror</div>
                </div>

                <button type="submit" id="btnSavePassword" class="btn btn-primary rounded-pill px-4 fw-semibold w-100 w-sm-auto">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan Password
                </button>
            </form>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="profile-subpanel h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="loan-icon-box icon-bg-indigo" style="width: 34px; height: 34px; font-size: 0.95rem; border-radius: 10px;">
                    <i class="bi bi-key-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0">Panduan Keamanan</h6>
                    <small class="text-muted">Tips menjaga keamanan akun SIMLAB Anda.</small>
                </div>
            </div>

            <ul class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                <li>Minimal panjang kata sandi adalah <strong>8 karakter</strong>.</li>
                <li>Kombinasikan huruf besar, huruf kecil, angka, dan simbol untuk perlindungan lebih baik.</li>
                <li>Hindari menggunakan kata sandi yang sama dengan akun media sosial atau layanan lain.</li>
                <li>Jangan membagikan kata sandi Anda kepada orang lain.</li>
            </ul>
        </div>
    </div>
</div>
