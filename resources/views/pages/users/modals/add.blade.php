<div class="modal fade loan-modal" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form id="addUserForm" method="POST" action="javascript:void(0);" class="modal-content loan-modal-content">
            @csrf
            <div class="modal-header px-3 px-sm-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                        <i class="bi bi-person-plus-fill"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="addUserModalLabel">Tambah Pengguna Baru</h5>
                        <small class="text-muted">Akun yang dibuat Admin akan langsung aktif &amp; terverifikasi.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-3 px-sm-4 py-3">
                <div class="row g-3">
                    <!-- Role Selection -->
                    <div class="col-12">
                        <label for="role_id" class="form-label fw-semibold small mb-1">Pilih Role <span class="text-danger">*</span></label>
                        <select name="role_id" id="role_id" class="form-select">
                            <option value="">-- Pilih Role Pengguna --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" data-slug="{{ strtolower($role->slug) }}">{{ $role->nama_role }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text role_id_error d-block mt-1"></span>
                    </div>

                    <!-- Common Fields -->
                    <div class="col-12 col-md-6">
                        <label for="nama_asli" class="form-label fw-semibold small mb-1">Nama Lengkap (Tanpa Gelar) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_asli" id="nama_asli" class="form-control" placeholder="Contoh: Budi Utomo">
                        <span class="text-danger small error-text nama_asli_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-semibold small mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Contoh: budi@student.pens.ac.id">
                        <span class="text-danger small error-text email_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="no_hp" class="form-label fw-semibold small mb-1">No. HP / WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="Contoh: 081234567890">
                        <span class="text-danger small error-text no_hp_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label fw-semibold small mb-0">Password Awal <span class="text-danger">*</span></label>
                            <button class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" type="button" id="btnGenerateRandomPwd" style="font-size: 0.76rem;">
                                <i class="bi bi-magic me-1"></i>Buat Acak
                            </button>
                        </div>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 8 karakter" autocomplete="new-password">
                            <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="#password" title="Lihat/Sembunyikan Password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <span class="text-danger small error-text password_error d-block mt-1"></span>
                    </div>

                    <!-- Role Specific Fields -->
                    <!-- NIP (For Dosen, PLP) -->
                    <div class="col-12 col-md-6 field-group nip-field" style="display: none;">
                        <label for="nip" class="form-label fw-semibold small mb-1">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" id="nip" class="form-control" placeholder="Masukkan NIP">
                        <span class="text-danger small error-text nip_error d-block mt-1"></span>
                    </div>

                    <!-- NRP (For Mahasiswa) -->
                    <div class="col-12 col-md-6 field-group nrp-field" style="display: none;">
                        <label for="nrp" class="form-label fw-semibold small mb-1">NRP <span class="text-danger">*</span></label>
                        <input type="text" name="nrp" id="nrp" class="form-control" placeholder="Masukkan NRP">
                        <span class="text-danger small error-text nrp_error d-block mt-1"></span>
                    </div>

                    <!-- Gelar (For Dosen, PLP) -->
                    <div class="col-12 col-md-6 field-group gelar-field" style="display: none;">
                        <label for="gelar_depan" class="form-label fw-semibold small mb-1">Gelar Depan</label>
                        <input type="text" name="gelar_depan" id="gelar_depan" class="form-control" placeholder="Contoh: Dr.">
                        <span class="text-danger small error-text gelar_depan_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6 field-group gelar-field" style="display: none;">
                        <label for="gelar_belakang" class="form-label fw-semibold small mb-1">Gelar Belakang</label>
                        <input type="text" name="gelar_belakang" id="gelar_belakang" class="form-control" placeholder="Contoh: S.Kom., M.T.">
                        <span class="text-danger small error-text gelar_belakang_error d-block mt-1"></span>
                    </div>

                    <!-- Prodi (For Mahasiswa, Dosen, PLP) -->
                    <div class="col-12 col-md-6 field-group prodi-field" style="display: none;">
                        <label for="prodi_id" class="form-label fw-semibold small mb-1">Program Studi <span class="text-danger">*</span></label>
                        <select name="prodi_id" id="prodi_id" class="form-select">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text prodi_id_error d-block mt-1"></span>
                    </div>

                    <!-- Jabatan (For Dosen, PLP, Satpam) -->
                    <div class="col-12 col-md-6 field-group jabatan-field" style="display: none;">
                        <label for="jabatan_id" class="form-label fw-semibold small mb-1">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" id="jabatan_id" class="form-select">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach ($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text jabatan_id_error d-block mt-1"></span>
                    </div>
                </div>
            </div>

            <div class="modal-footer px-3 px-sm-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" id="saveUserBtn">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
