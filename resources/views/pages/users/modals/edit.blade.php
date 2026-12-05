<div class="modal fade loan-modal" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form id="editUserForm" method="POST" action="javascript:void(0);" class="modal-content loan-modal-content">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="edit_id">

            <div class="modal-header px-3 px-sm-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="loan-icon-box icon-bg-amber" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="editUserModalLabel">Edit Data Pengguna</h5>
                        <small class="text-muted">Perbarui informasi profil, role, atau kata sandi pengguna.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-3 px-sm-4 py-3">
                <div class="row g-3">
                    <!-- Role Selection -->
                    <div class="col-12">
                        <label for="edit_role_id" class="form-label fw-semibold small mb-1">Pilih Role <span class="text-danger">*</span></label>
                        <select name="role_id" id="edit_role_id" class="form-select">
                            <option value="">-- Pilih Role Pengguna --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" data-slug="{{ strtolower($role->slug) }}">{{ $role->nama_role }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text edit_role_id_error d-block mt-1"></span>
                    </div>

                    <!-- Common Fields -->
                    <div class="col-12 col-md-6">
                        <label for="edit_nama_asli" class="form-label fw-semibold small mb-1">Nama Lengkap (Tanpa Gelar) <span class="text-danger">*</span></label>
                        <input type="text" name="nama_asli" id="edit_nama_asli" class="form-control">
                        <span class="text-danger small error-text edit_nama_asli_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="edit_email" class="form-label fw-semibold small mb-1">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="edit_email" class="form-control">
                        <span class="text-danger small error-text edit_email_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="edit_no_hp" class="form-label fw-semibold small mb-1">No. HP / WhatsApp <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="text" name="no_hp" id="edit_no_hp" class="form-control" placeholder="Contoh: 081234567890">
                        <span class="text-danger small error-text edit_no_hp_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="edit_password" class="form-label fw-semibold small mb-1">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <div class="input-group">
                            <input type="password" name="password" id="edit_password" class="form-control" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                            <button class="btn btn-outline-secondary btn-toggle-password" type="button" data-target="#edit_password" title="Lihat/Sembunyikan Password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <span class="text-danger small error-text edit_password_error d-block mt-1"></span>
                    </div>

                    <!-- Role Specific Fields -->
                    <!-- NIP (For Dosen, PLP) -->
                    <div class="col-12 col-md-6 edit-field-group edit-nip-field" style="display: none;">
                        <label for="edit_nip" class="form-label fw-semibold small mb-1">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="nip" id="edit_nip" class="form-control">
                        <span class="text-danger small error-text edit_nip_error d-block mt-1"></span>
                    </div>

                    <!-- NRP (For Mahasiswa) -->
                    <div class="col-12 col-md-6 edit-field-group edit-nrp-field" style="display: none;">
                        <label for="edit_nrp" class="form-label fw-semibold small mb-1">NRP <span class="text-danger">*</span></label>
                        <input type="text" name="nrp" id="edit_nrp" class="form-control">
                        <span class="text-danger small error-text edit_nrp_error d-block mt-1"></span>
                    </div>

                    <!-- Gelar (For Dosen, PLP) -->
                    <div class="col-12 col-md-6 edit-field-group edit-gelar-field" style="display: none;">
                        <label for="edit_gelar_depan" class="form-label fw-semibold small mb-1">Gelar Depan</label>
                        <input type="text" name="gelar_depan" id="edit_gelar_depan" class="form-control" placeholder="Contoh: Dr.">
                        <span class="text-danger small error-text edit_gelar_depan_error d-block mt-1"></span>
                    </div>

                    <div class="col-12 col-md-6 edit-field-group edit-gelar-field" style="display: none;">
                        <label for="edit_gelar_belakang" class="form-label fw-semibold small mb-1">Gelar Belakang</label>
                        <input type="text" name="gelar_belakang" id="edit_gelar_belakang" class="form-control" placeholder="Contoh: S.Kom., M.T.">
                        <span class="text-danger small error-text edit_gelar_belakang_error d-block mt-1"></span>
                    </div>

                    <!-- Prodi (For Mahasiswa, Dosen, PLP) -->
                    <div class="col-12 col-md-6 edit-field-group edit-prodi-field" style="display: none;">
                        <label for="edit_prodi_id" class="form-label fw-semibold small mb-1">Program Studi <span class="text-danger">*</span></label>
                        <select name="prodi_id" id="edit_prodi_id" class="form-select">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text edit_prodi_id_error d-block mt-1"></span>
                    </div>

                    <!-- Jabatan (For Dosen, PLP, Satpam) -->
                    <div class="col-12 col-md-6 edit-field-group edit-jabatan-field" style="display: none;">
                        <label for="edit_jabatan_id" class="form-label fw-semibold small mb-1">Jabatan <span class="text-danger">*</span></label>
                        <select name="jabatan_id" id="edit_jabatan_id" class="form-select">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach ($jabatans as $jabatan)
                                <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger small error-text edit_jabatan_id_error d-block mt-1"></span>
                    </div>
                </div>
            </div>

            <div class="modal-footer px-3 px-sm-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" id="updateUserBtn">
                    <i class="bi bi-check2-circle me-1"></i>Perbarui Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
