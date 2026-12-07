{{-- Modal Lihat & Ubah Foto Profil --}}
<div class="modal fade loan-modal" id="editPhotoModal" tabindex="-1" aria-labelledby="editPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" enctype="multipart/form-data" class="modal-content loan-modal-content">
            @csrf
            <div class="modal-header px-3 px-sm-4 py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                        <i class="bi bi-camera-fill"></i>
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="editPhotoModalLabel">Ubah Foto Profil</h5>
                        <small class="text-muted">Foto akan otomatis disesuaikan resolusinya.</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body px-3 px-sm-4 py-3 text-center">
                <div class="mb-3">
                    <img id="photoPreview" src="{{ $user->photo_url }}" alt="Pratinjau Foto Profil"
                        class="rounded-circle border shadow-sm"
                        style="width: 140px; height: 140px; object-fit: cover;">
                </div>
                <div class="text-start">
                    <label for="photo" class="form-label fw-semibold small mb-1">
                        Pilih Foto Profil Baru (PNG / JPG / JPEG, maks. 1MB) <span class="text-danger">*</span>
                    </label>
                    <input type="file" class="form-control" id="photo" name="photo" accept=".png,.jpg,.jpeg" required>
                </div>
            </div>

            <div class="modal-footer px-3 px-sm-4 py-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" id="btnSavePhoto" class="btn btn-primary rounded-pill px-4 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i>Simpan Foto
                </button>
            </div>
        </form>
    </div>
</div>
