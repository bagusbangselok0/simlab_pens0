{{-- Tab Informasi Profil & Kontak --}}
<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="profile-subpanel h-100">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="loan-icon-box icon-bg-indigo"
                    style="width: 34px; height: 34px; font-size: 0.95rem; border-radius: 10px;">
                    <i class="bi bi-person-vcard-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0">Informasi Akun</h6>
                    <small class="text-muted">Data identitas akademik dan peran Anda di SIMLAB.</small>
                </div>
            </div>

            <div class="profile-info-grid">
                <div class="profile-info-tile is-full">
                    <div class="profile-info-label">Nama Lengkap</div>
                    <div class="profile-info-value">{{ $user->full_name ?: $user->nama_asli }}</div>
                </div>

                <div class="profile-info-tile">
                    <div class="profile-info-label">Email Terdaftar</div>
                    <div class="profile-info-value text-break">{{ $user->email ?? '-' }}</div>
                </div>

                <div class="profile-info-tile">
                    <div class="profile-info-label">Peran (Role)</div>
                    <div class="profile-info-value">{{ $user->role?->nama_role ?? '-' }}</div>
                </div>

                @if (!empty($user->nrp))
                    <div class="profile-info-tile">
                        <div class="profile-info-label">NRP</div>
                        <div class="profile-info-value">{{ $user->nrp }}</div>
                    </div>
                @endif

                @if (!empty($user->nip))
                    <div class="profile-info-tile">
                        <div class="profile-info-label">NIP</div>
                        <div class="profile-info-value">{{ $user->nip }}</div>
                    </div>
                @endif

                @if ($user->prodi)
                    <div class="profile-info-tile">
                        <div class="profile-info-label">Program Studi</div>
                        <div class="profile-info-value">{{ $user->prodi->nama_prodi ?? '-' }}</div>
                    </div>
                @endif

                @if ($user->jabatan)
                    <div class="profile-info-tile">
                        <div class="profile-info-label">Jabatan</div>
                        <div class="profile-info-value">{{ $user->jabatan->nama_jabatan ?? '-' }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="profile-subpanel h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="loan-icon-box icon-bg-green"
                        style="width: 34px; height: 34px; font-size: 0.95rem; border-radius: 10px;">
                        <i class="bi bi-whatsapp"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold mb-0">Kontak WhatsApp / No. HP</h6>
                        <small class="text-muted">Digunakan untuk notifikasi dan koordinasi peminjaman.</small>
                    </div>
                </div>

                <form id="formUpdateNoHp" method="POST" action="{{ route('profile.update_nohp') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="no_hp" class="form-label fw-semibold small mb-1">Nomor Handphone /
                            WhatsApp</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" class="form-control" id="no_hp" name="no_hp"
                                value="{{ $user->no_hp }}" placeholder="Contoh: 081234567890">
                        </div>
                        <small class="text-muted d-block mt-1">Gunakan format angka aktif seperti `0812...`.</small>
                    </div>

                    <button type="submit" id="btnSaveNoHp"
                        class="btn btn-primary rounded-pill px-4 fw-semibold w-100 w-sm-auto">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Nomor HP
                    </button>
                </form>
            </div>

            <div class="profile-tip-note mt-3">
                <i class="bi bi-info-circle text-primary flex-shrink-0"></i>
                <span>Klik foto profil di atas kapan saja jika ingin mengganti foto akun Anda.</span>
            </div>
        </div>
    </div>
</div>
