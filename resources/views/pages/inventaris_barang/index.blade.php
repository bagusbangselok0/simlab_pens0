@extends('layouts.app')

@section('title', 'Master Data Inventaris')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .inv-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .inv-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
        }

        .inv-code-sample {
            display: block;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            font-size: 0.78rem;
            background-color: #f8fafc;
            border: 1px solid rgba(15, 23, 42, 0.1);
            color: #1e293b;
            overflow-x: auto;
            white-space: nowrap;
        }

        html[data-bs-theme="dark"] .inv-code-sample {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.12);
            color: #e2e8f0;
        }

        .inv-photo-preview-box {
            width: 100%;
            max-width: 240px;
            min-height: 120px;
            border-radius: 12px;
            padding: 0.65rem;
            background-color: #f8fafc;
            border: 1px dashed rgba(15, 23, 42, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        html[data-bs-theme="dark"] .inv-photo-preview-box {
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.15);
        }

        .inv-photo-preview-box img {
            max-width: 100%;
            max-height: 140px;
            object-fit: contain;
            border-radius: 8px;
        }

        /* DataTables Top/Bottom Controls */
        .loan-panel .dataTables_wrapper .dataTables_length label {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.82rem;
            font-weight: 500;
            color: #64748b;
            margin-bottom: 0;
        }

        .loan-panel .dataTables_wrapper .dataTables_length select {
            width: auto !important;
            display: inline-block !important;
            min-width: 68px;
            border-radius: 8px;
        }

        .loan-panel .dataTables_wrapper .pagination {
            flex-wrap: wrap;
            row-gap: 0.35rem;
            margin-bottom: 0;
        }

        @media (max-width: 767.98px) {
            .inv-toolbar {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.45rem;
            }

            .inv-toolbar .inv-btn-full {
                grid-column: 1 / -1;
            }

            .inv-toolbar .btn {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .loan-panel .dataTables_wrapper .dataTables_info {
                font-size: 0.78rem;
                padding-top: 0.25rem !important;
            }

            #inventarisTable.loan-mobile-cards tbody td.inv-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #inventarisTable.loan-mobile-cards tbody td.inv-col-primary::before {
                display: none !important;
            }

            #inventarisTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.inv-col-primary):not(.loan-col-action) {
                align-items: flex-start;
                padding: 0.45rem 0 !important;
            }

            #inventarisTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.inv-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0.12rem;
            }

            #inventarisTable.loan-mobile-cards tbody td .inv-cell-val {
                flex: 1 1 0;
                text-align: right;
            }

            #inventarisTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            #inventarisTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #inventarisTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.4rem;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            #inventarisTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                min-height: 35px;
                min-width: 38px;
                justify-content: center;
            }

            #inventarisTable.loan-mobile-cards tbody td.loan-col-action .btnAssign {
                flex: 1 1 auto;
            }
        }
    </style>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- 3 Summary KPI Cards --}}
    <div class="row row-cols-2 row-cols-md-3 g-2 g-sm-3 mb-3">
        <div class="col col-12 col-md">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statInvTotal">{{ $stats['total_item'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Total Master Aset</div>
                </div>
                <div class="loan-stat-icon icon-bg-indigo">
                    <i class="bi bi-collection-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statInvUnassigned">{{ $stats['unassigned'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Belum Masuk DIR</div>
                </div>
                <div class="loan-stat-icon icon-bg-amber">
                    <i class="bi bi-inbox-fill"></i>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                <div class="loan-stat-body min-w-0">
                    <div class="loan-stat-value" id="statInvAssigned">{{ $stats['assigned'] ?? 0 }}</div>
                    <div class="loan-stat-label text-truncate">Sudah Masuk DIR</div>
                </div>
                <div class="loan-stat-icon icon-bg-green">
                    <i class="bi bi-door-open-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Cohesive Inventory Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-2 gap-sm-3">
                        <div class="loan-icon-box icon-bg-indigo">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div>
                            <h5 class="loan-section-title">Master Data Inventaris</h5>
                            <p class="loan-section-sub">Katalog aset &amp; inventaris pusat sebelum atau sesudah ditempatkan ke ruangan (DIR).</p>
                        </div>
                    </div>

                    <div class="inv-toolbar flex-shrink-0">
                        <button type="button"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                            data-bs-toggle="collapse"
                            data-bs-target="#invFilterCollapse"
                            aria-expanded="false"
                            aria-controls="invFilterCollapse">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>

                        <a href="{{ route('inventaris.template') }}"
                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                            <i class="bi bi-download me-1"></i>Template
                        </a>

                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold"
                            data-bs-toggle="modal" data-bs-target="#modalImportExcel">
                            <i class="bi bi-file-earmark-excel-fill me-1"></i>Import Excel
                        </button>

                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold inv-btn-full"
                            data-bs-toggle="modal" data-bs-target="#modalTambahMaster">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Master Barang
                        </button>
                    </div>
                </div>

                {{-- Scrollable Status Filter Pills --}}
                <div class="scroll-cue-wrapper mt-3">
                    <div class="scroll-cue-list loan-filter-pills" id="invStatusPills" role="tablist" aria-label="Filter Status Penempatan">
                        <button type="button" class="loan-filter-pill active" data-status="">
                            <i class="bi bi-grid-fill me-1"></i>Semua Aset
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="unassigned">
                            <i class="bi bi-inbox me-1"></i>Belum Masuk DIR
                            <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillInvUnassigned">{{ $stats['unassigned'] ?? 0 }}</span>
                        </button>
                        <button type="button" class="loan-filter-pill" data-status="assigned">
                            <i class="bi bi-door-open me-1"></i>Sudah Masuk DIR
                        </button>
                    </div>
                    <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                </div>

                {{-- Primary Quick Search + Collapsible Advanced Column Filters --}}
                <div class="presensi-filter-panel mt-3">
                    <form id="filterForm" onsubmit="return false;">
                        <div class="row g-2 g-sm-3 align-items-end">
                            <div class="col-12 col-md-4">
                                <label for="filter_status" class="form-label small fw-semibold mb-1">Status Penempatan DIR</label>
                                <select name="status" id="filter_status" class="form-select form-select-sm">
                                    <option value="">Semua Status</option>
                                    <option value="unassigned">Belum Masuk DIR</option>
                                    <option value="assigned">Sudah Masuk DIR</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="filter_search" class="form-label small fw-semibold mb-1">Pencarian Cepat</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="search" id="filter_search" class="form-control"
                                        placeholder="Cari nama barang, kode barang, NUP, merk, tipe...">
                                    <button class="btn btn-primary px-3 fw-semibold" type="button" id="btnSearch">
                                        <i class="bi bi-search me-1"></i>Cari
                                    </button>
                                    <button class="btn btn-outline-secondary px-3 fw-semibold" type="button" id="btnResetFilter" title="Reset semua filter">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="collapse d-md-block mt-2 pt-2 border-top" id="invFilterCollapse">
                            <div class="row g-2 align-items-end">
                                <div class="col-6 col-md-2">
                                    <label for="filter_kode_barang" class="form-label small text-muted mb-1">Kode Barang</label>
                                    <input type="text" name="filter_kode_barang" id="filter_kode_barang" class="form-control form-control-sm" placeholder="Kode...">
                                </div>
                                <div class="col-6 col-md-1">
                                    <label for="filter_nup" class="form-label small text-muted mb-1">NUP</label>
                                    <input type="text" name="filter_nup" id="filter_nup" class="form-control form-control-sm" placeholder="NUP">
                                </div>
                                <div class="col-12 col-md-3">
                                    <label for="filter_nama_barang" class="form-label small text-muted mb-1">Nama Barang</label>
                                    <input type="text" name="filter_nama_barang" id="filter_nama_barang" class="form-control form-control-sm" placeholder="Nama barang...">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label for="filter_merk" class="form-label small text-muted mb-1">Merk</label>
                                    <input type="text" name="filter_merk" id="filter_merk" class="form-control form-control-sm" placeholder="Merk...">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label for="filter_tipe" class="form-label small text-muted mb-1">Tipe</label>
                                    <input type="text" name="filter_tipe" id="filter_tipe" class="form-control form-control-sm" placeholder="Tipe...">
                                </div>
                                <div class="col-6 col-md-1">
                                    <label for="filter_tgl_buku_pertama" class="form-label small text-muted mb-1">Tgl Buku</label>
                                    <input type="date" name="filter_tgl_buku_pertama" id="filter_tgl_buku_pertama" class="form-control form-control-sm" title="Filter tanggal buku">
                                </div>
                                <div class="col-6 col-md-1">
                                    <label for="filter_tgl_perolehan" class="form-label small text-muted mb-1">Perolehan</label>
                                    <input type="date" name="filter_tgl_perolehan" id="filter_tgl_perolehan" class="form-control form-control-sm" title="Filter tanggal perolehan">
                                </div>
                                <div class="col-12 d-flex flex-wrap gap-2 mt-2">
                                    <button type="button" id="btnApplyFilter" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                                        <i class="bi bi-funnel me-1"></i>Terapkan Filter Kolom
                                    </button>
                                    <button type="button" id="btnResetAll" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Semua
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                <div class="table-responsive">
                    <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="inventarisTable">
                        <thead>
                            <tr>
                                <th>Barang &amp; Merk</th>
                                <th>Kode &amp; NUP</th>
                                <th>Jenis &amp; Dana</th>
                                <th>Tanggal</th>
                                <th class="text-center">Status DIR</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Shared Modal: Foto Barang -->
    <div class="modal fade loan-modal" id="modalFotoMaster" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content loan-modal-content">
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-image"></i>
                        </span>
                        <h5 class="modal-title fw-bold mb-0" id="modalFotoTitle">Foto Barang</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-center" id="modalFotoBody">
                    <div class="spinner-border text-primary my-4" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Shared Modal: Assign ke Ruangan (DIR) -->
    <div class="modal fade loan-modal" id="modalAssignMaster" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form id="formAssignMaster" action="" method="POST" class="modal-content loan-modal-content">
                @csrf
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-green" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-door-open-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Tempatkan ke Ruangan (DIR)</h5>
                            <small class="text-muted">Alokasikan aset master ini ke laboratorium tertentu.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-start">
                    <div class="loan-lab-context mb-3" id="assignItemInfo">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat info barang...
                    </div>
                    <div class="mb-3">
                        <label for="assign_lab_id" class="form-label fw-semibold small mb-1">Pilih Laboratorium / Ruangan <span class="text-danger">*</span></label>
                        <select name="lab_id" id="assign_lab_id" class="form-select" required>
                            <option value="">-- Pilih Laboratorium --</option>
                            @foreach ($labs as $lab)
                                <option value="{{ $lab->id }}">{{ $lab->nama_lab }} ({{ $lab->kode_lab }})</option>
                            @endforeach
                        </select>
                    </div>
                    <input type="hidden" name="jumlah" value="1">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label for="assign_satuan" class="form-label fw-semibold small mb-1">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" id="assign_satuan" class="form-control" value="Unit" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="assign_kondisi" class="form-label fw-semibold small mb-1">Kondisi Awal <span class="text-danger">*</span></label>
                            <select name="kondisi" id="assign_kondisi" class="form-select" required>
                                <option value="baik" selected>Baik</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_bisa_dipinjam" id="assign_is_bisa_dipinjam" value="1">
                        <label class="form-check-label fw-semibold small" for="assign_is_bisa_dipinjam">Dapat Dipinjam Mahasiswa</label>
                    </div>
                    <div>
                        <label for="assign_keterangan" class="form-label fw-semibold small mb-1">Catatan Penempatan (Opsional)</label>
                        <textarea name="keterangan" id="assign_keterangan" class="form-control" rows="2" placeholder="Posisi meja/rak, dsb"></textarea>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Tempatkan ke Ruangan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Shared Modal: Edit Master -->
    <div class="modal fade loan-modal" id="modalEditMaster" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form id="formEditMaster" action="" method="POST" enctype="multipart/form-data" class="modal-content loan-modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-amber" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Edit Master Inventaris</h5>
                            <small class="text-muted">Perubahan akan otomatis menyinkronkan data DIR terkait.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-start">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_kode_barang" class="form-label fw-semibold small mb-1">Kode Barang (10 digit)</label>
                            <input type="text" name="kode_barang" id="edit_kode_barang" class="form-control" placeholder="Contoh: 3030101033">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_nup" class="form-label fw-semibold small mb-1">NUP</label>
                            <input type="text" name="nup" id="edit_nup" class="form-control" placeholder="Contoh: 1">
                        </div>
                        <div class="col-12">
                            <label for="edit_nama_barang" class="form-label fw-semibold small mb-1">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" id="edit_nama_barang" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_jenis_barang" class="form-label fw-semibold small mb-1">Jenis Barang <span class="text-danger">*</span></label>
                            <select name="jenis_barang" id="edit_jenis_barang" class="form-select" required>
                                <option value="barang_tidak_habis_pakai">Barang Tidak Habis Pakai</option>
                                <option value="barang_habis_pakai">Barang Habis Pakai</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_sumber_dana" class="form-label fw-semibold small mb-1">Sumber Dana</label>
                            <select name="sumber_dana" id="edit_sumber_dana" class="form-select">
                                <option value="">-- Pilih Sumber Dana --</option>
                                <option value="apbn">APBN</option>
                                <option value="apbd">APBD</option>
                                <option value="prodi">Prodi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_merk" class="form-label fw-semibold small mb-1">Merk</label>
                            <input type="text" name="merk" id="edit_merk" class="form-control" placeholder="Contoh: HP, Dell, Panasonic">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_tipe" class="form-label fw-semibold small mb-1">Tipe</label>
                            <input type="text" name="tipe" id="edit_tipe" class="form-control" placeholder="Contoh: Pavilion, Core i5">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_tgl_buku_pertama" class="form-label fw-semibold small mb-1">Tanggal Buku Pertama</label>
                            <input type="date" name="tgl_buku_pertama" id="edit_tgl_buku_pertama" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_tgl_perolehan" class="form-label fw-semibold small mb-1">Tanggal Perolehan</label>
                            <input type="date" name="tgl_perolehan" id="edit_tgl_perolehan" class="form-control">
                        </div>
                        <div class="col-12">
                            <label for="edit_foto_barang" class="form-label fw-semibold small mb-1">Foto Barang</label>
                            <input type="file" name="foto_barang" id="edit_foto_barang" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-1">Opsional, maksimal 5 MB. Upload baru akan menggantikan foto lama.</small>
                            <div id="edit_current_foto" class="mt-2 small text-muted"></div>
                        </div>
                        <div class="col-12">
                            <label for="edit_spesifikasi" class="form-label fw-semibold small mb-1">Spesifikasi / Uraian Teknis</label>
                            <textarea name="spesifikasi" id="edit_spesifikasi" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label for="edit_keterangan" class="form-label fw-semibold small mb-1">Keterangan Tambahan</label>
                            <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Master -->
    <div class="modal fade loan-modal" id="modalTambahMaster" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('inventaris.store') }}" method="POST" enctype="multipart/form-data" class="modal-content loan-modal-content">
                @csrf
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-plus-circle-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Tambah Master Inventaris Baru</h5>
                            <small class="text-muted">Tambahkan data barang baru ke katalog master aset.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-start">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Kode Barang (10 digit)</label>
                            <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: 3030101033">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">NUP</label>
                            <input type="text" name="nup" class="form-control" placeholder="Contoh: 1">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small mb-1">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Personal Computer / Osiloskop" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Jenis Barang <span class="text-danger">*</span></label>
                            <select name="jenis_barang" class="form-select" required>
                                <option value="barang_tidak_habis_pakai" selected>Barang Tidak Habis Pakai</option>
                                <option value="barang_habis_pakai">Barang Habis Pakai</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Sumber Dana</label>
                            <select name="sumber_dana" class="form-select">
                                <option value="" selected>-- Pilih Sumber Dana --</option>
                                <option value="apbn">APBN</option>
                                <option value="apbd">APBD</option>
                                <option value="prodi">Prodi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Merk</label>
                            <input type="text" name="merk" class="form-control" placeholder="Contoh: HP, Dell, Panasonic">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Tipe</label>
                            <input type="text" name="tipe" class="form-control" placeholder="Contoh: Pavilion, Core i5">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Tanggal Buku Pertama</label>
                            <input type="date" name="tgl_buku_pertama" class="form-control">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small mb-1">Tanggal Perolehan</label>
                            <input type="date" name="tgl_perolehan" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <label for="add_foto_barang" class="form-label fw-semibold small mb-1">Foto Barang</label>
                            <input type="file" name="foto_barang" id="add_foto_barang" class="form-control" accept="image/*">
                            <small class="text-muted d-block mt-1">Opsional, maksimal 5 MB.</small>
                            <div id="add_foto_preview_wrap" class="mt-2 d-none">
                                <div class="inv-photo-preview-box">
                                    <img id="add_foto_preview" src="" alt="Pratinjau Foto">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small mb-1">Spesifikasi / Uraian Teknis</label>
                            <textarea name="spesifikasi" class="form-control" rows="2" placeholder="Spesifikasi teknis alat..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small mb-1">Keterangan Tambahan</label>
                            <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan pengadaan/sumber dana..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i>Simpan Master Barang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import Excel -->
    <div class="modal fade loan-modal" id="modalImportExcel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('inventaris.import') }}" method="POST" enctype="multipart/form-data" class="modal-content loan-modal-content">
                @csrf
                <div class="modal-header px-3 px-sm-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="loan-icon-box icon-bg-green" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                        </span>
                        <div>
                            <h5 class="modal-title fw-bold mb-0">Import Master Inventaris</h5>
                            <small class="text-muted">Unggah file spreadsheet (.xlsx, .csv, .txt) maksimal 5 MB.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body px-3 px-sm-4 py-3 text-start">
                    <div class="loan-rules-box mb-3">
                        <div class="fw-bold small text-primary mb-1"><i class="bi bi-info-circle-fill me-1"></i>Urutan Kolom Header</div>
                        <p class="mb-2 small text-muted">Pastikan baris header memiliki kolom berikut:</p>
                        <code class="inv-code-sample">Kode Barang | NUP | Nama Barang | Merk | Tipe | Tanggal Buku Pertama | Tanggal Perolehan</code>
                    </div>
                    <div>
                        <label for="import_file_inventaris" class="form-label fw-semibold small mb-1">
                            Pilih File Spreadsheet / CSV <span class="text-danger">*</span>
                        </label>
                        <input type="file" id="import_file_inventaris" name="file" class="form-control" accept=".xlsx,.csv,.txt" required>
                        <small class="text-muted d-block mt-1">Format didukung: <strong>.xlsx, .csv, .txt</strong> (Maksimal <strong>5 MB</strong>)</small>
                    </div>
                </div>
                <div class="modal-footer px-3 px-sm-4 py-3 d-flex justify-content-between gap-2">
                    <a href="{{ route('inventaris.template') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold">
                        <i class="bi bi-download me-1"></i>Unduh Template
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-upload me-1"></i>Mulai Import
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Hidden Form for Delete -->
    <form id="deleteFormMaster" action="" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
<script>
    var tableInventaris;

    $(document).ready(function () {
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function updateStatsFromResponse(stats) {
            if (!stats) return;
            $('#statInvTotal').text(stats.total_item ?? 0);
            $('#statInvUnassigned').text(stats.unassigned ?? 0);
            $('#statInvAssigned').text(stats.assigned ?? 0);
            $('#pillInvUnassigned').text(stats.unassigned ?? 0);
        }

        tableInventaris = $('#inventarisTable').DataTable({
            responsive: false,
            autoWidth: false,
            processing: true,
            serverSide: true,
            pagingType: 'simple_numbers',
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            searching: false,
            dom: "<'row g-2 align-items-center mb-3'<'col-12 col-sm-6'l><'col-12 col-sm-6'>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row g-2 align-items-center mt-2'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
            ajax: {
                url: "{{ route('inventaris.index') }}",
                data: function (d) {
                    d.status = $('#filter_status').val();
                    d.search_global = $('#filter_search').val();
                    d.filter_kode_barang = $('#filter_kode_barang').val();
                    d.filter_nup = $('#filter_nup').val();
                    d.filter_nama_barang = $('#filter_nama_barang').val();
                    d.filter_merk = $('#filter_merk').val();
                    d.filter_tipe = $('#filter_tipe').val();
                    d.filter_tgl_buku_pertama = $('#filter_tgl_buku_pertama').val();
                    d.filter_tgl_perolehan = $('#filter_tgl_perolehan').val();
                },
                dataSrc: function (json) {
                    updateStatsFromResponse(json.stats);
                    return json.data || [];
                }
            },
            columns: [
                { data: 'barang_display', name: 'nama_barang', orderable: true, className: 'inv-col-primary' },
                { data: 'kode_nup_display', name: 'kode_barang', orderable: true },
                { data: 'jenis_dana_display', name: 'jenis_barang', orderable: true },
                { data: 'tanggal_display', name: 'tgl_perolehan', orderable: true },
                { data: 'status_dir', name: 'status_dir', orderable: false, className: 'text-md-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end loan-col-action' }
            ],
            order: [],
            createdRow: function (row) {
                const labels = ['Barang & Merk', 'Kode & NUP', 'Jenis & Dana', 'Tanggal', 'Status DIR', 'Aksi'];
                $('td', row).each(function (idx) {
                    if (labels[idx]) {
                        $(this).attr('data-label', labels[idx]);
                    }
                });
            },
            language: {
                processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat data...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                infoEmpty: 'Menampilkan 0 data',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Tidak ditemukan data yang sesuai',
                emptyTable: 'Belum ada data master inventaris.',
                paginate: {
                    first: '«',
                    previous: '‹',
                    next: '›',
                    last: '»'
                }
            }
        });

        const setTableColor = () => {
            document.querySelectorAll('.dataTables_paginate .pagination').forEach(dt => {
                dt.classList.add('pagination-primary');
            });
        };
        setTableColor();
        tableInventaris.on('draw', setTableColor);

        function syncStatusPills(statusVal) {
            const current = statusVal || '';
            $('#invStatusPills .loan-filter-pill').removeClass('active');
            $('#invStatusPills .loan-filter-pill[data-status="' + current + '"]').addClass('active');
        }

        $('#invStatusPills .loan-filter-pill').on('click', function () {
            const val = String($(this).data('status') ?? '');
            $('#filter_status').val(val);
            syncStatusPills(val);
            tableInventaris.ajax.reload();
        });

        $('#filter_status').on('change', function () {
            syncStatusPills($(this).val());
            tableInventaris.ajax.reload();
        });

        $('#btnSearch, #btnApplyFilter').on('click', function () {
            tableInventaris.ajax.reload();
        });

        $('#filterForm input').on('keypress', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                tableInventaris.ajax.reload();
            }
        });

        function resetFilters() {
            $('#filter_status').val('');
            $('#filter_search').val('');
            $('#filter_kode_barang').val('');
            $('#filter_nup').val('');
            $('#filter_nama_barang').val('');
            $('#filter_merk').val('');
            $('#filter_tipe').val('');
            $('#filter_tgl_buku_pertama').val('');
            $('#filter_tgl_perolehan').val('');
            syncStatusPills('');
            tableInventaris.ajax.reload();
        }

        $('#btnResetFilter, #btnResetAll').on('click', resetFilters);

        // Live file preview on Add modal
        $('#add_foto_barang').on('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    $('#add_foto_preview').attr('src', ev.target.result);
                    $('#add_foto_preview_wrap').removeClass('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                $('#add_foto_preview_wrap').addClass('d-none');
            }
        });

        // 1. Modal Foto Barang
        $(document).on('click', '.btnFoto', function () {
            const id = $(this).data('id');
            $('#modalFotoTitle').text('Foto Barang');
            $('#modalFotoBody').html('<div class="spinner-border text-primary my-4" role="status"><span class="visually-hidden">Loading...</span></div>');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalFotoMaster')).show();

            $.ajax({
                url: '/inventaris/' + encodeURIComponent(id) + '/detail',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    const item = response.data || {};
                    $('#modalFotoTitle').text('Foto Barang - ' + (item.nama_barang || ''));
                    if (item.foto_barang) {
                        $('#modalFotoBody').html('<img src="' + escapeHtml(item.foto_barang) + '" alt="Foto ' + escapeHtml(item.nama_barang || '') + '" class="img-fluid rounded border" style="max-height: 65vh; object-fit: contain;">');
                    } else {
                        $('#modalFotoBody').html('<div class="text-muted py-5"><i class="bi bi-image fs-1 d-block mb-2"></i>Foto barang belum tersedia.</div>');
                    }
                },
                error: function () {
                    $('#modalFotoBody').html('<div class="alert alert-danger my-3">Gagal memuat foto barang.</div>');
                }
            });
        });

        // 2. Modal Assign ke Ruangan (DIR)
        $(document).on('click', '.btnAssign', function () {
            const id = $(this).data('id');
            $('#formAssignMaster').attr('action', '/inventaris/' + encodeURIComponent(id) + '/assign-ruangan');
            $('#assignItemInfo').html('<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat data barang...');
            $('#assign_lab_id').val('');
            $('#assign_satuan').val('Unit');
            $('#assign_kondisi').val('baik');
            $('#assign_is_bisa_dipinjam').prop('checked', false);
            $('#assign_keterangan').val('');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAssignMaster')).show();

            $.ajax({
                url: '/inventaris/' + encodeURIComponent(id) + '/detail',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    const item = response.data || {};
                    $('#assignItemInfo').html(
                        '<strong>Barang:</strong> ' + escapeHtml(item.nama_barang || '-') +
                        '<br><small class="text-muted">Kode: ' + escapeHtml(item.kode_barang || '-') +
                        ' | NUP: ' + escapeHtml(item.nup || '-') +
                        ' | Merk/Tipe: ' + escapeHtml(item.merk_tipe || '-') + '</small>'
                    );
                    $('#assign_keterangan').val(item.keterangan || '');
                },
                error: function () {
                    $('#assignItemInfo').html('<span class="text-danger">Gagal memuat detail barang.</span>');
                }
            });
        });

        // 3. Modal Edit Master
        $(document).on('click', '.btnEdit', function () {
            const id = $(this).data('id');
            $('#formEditMaster').attr('action', '/inventaris/' + encodeURIComponent(id));
            $('#edit_kode_barang, #edit_nup, #edit_nama_barang, #edit_merk, #edit_tipe, #edit_tgl_buku_pertama, #edit_tgl_perolehan, #edit_spesifikasi, #edit_keterangan, #edit_foto_barang').val('');
            $('#edit_jenis_barang').val('barang_tidak_habis_pakai');
            $('#edit_sumber_dana').val('');
            $('#edit_current_foto').html('');
            bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditMaster')).show();

            $.ajax({
                url: '/inventaris/' + encodeURIComponent(id) + '/detail',
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    const item = response.data || {};
                    $('#edit_kode_barang').val(item.kode_barang || '');
                    $('#edit_nup').val(item.nup || '');
                    $('#edit_nama_barang').val(item.nama_barang || '');
                    $('#edit_jenis_barang').val(item.jenis_barang || 'barang_tidak_habis_pakai');
                    $('#edit_sumber_dana').val(item.sumber_dana || '');
                    $('#edit_merk').val(item.merk || '');
                    $('#edit_tipe').val(item.tipe || '');
                    $('#edit_tgl_buku_pertama').val(item.tgl_buku_pertama || '');
                    $('#edit_tgl_perolehan').val(item.tgl_perolehan || '');
                    $('#edit_spesifikasi').val(item.spesifikasi || '');
                    $('#edit_keterangan').val(item.keterangan || '');
                    if (item.foto_barang) {
                        $('#edit_current_foto').html('Foto saat ini: <a href="' + escapeHtml(item.foto_barang) + '" target="_blank" class="text-primary fw-semibold">Lihat Foto Saat Ini</a>');
                    }
                },
                error: function () {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditMaster')).hide();
                    Swal.fire('Gagal', 'Gagal mengambil data inventaris untuk diedit.', 'error');
                }
            });
        });

        // 4. Delete Confirmation with SweetAlert2
        $(document).on('click', '.btnDelete', function () {
            const id = $(this).data('id');
            const name = $(this).data('name') || 'data master ini';
            const dirLab = $(this).data('dir');

            const warningText = dirLab
                ? `Barang "${name}" saat ini tercatat di DIR (${dirLab}). Menghapus data master dapat memutus keterkaitan dengan data DIR tersebut.`
                : `Data master "${name}" akan dihapus permanen.`;

            Swal.fire({
                title: 'Hapus Master Inventaris?',
                text: warningText,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (!result.isConfirmed) return;
                const form = $('#deleteFormMaster');
                form.attr('action', '/inventaris/' + encodeURIComponent(id));
                form.submit();
            });
        });
    });
</script>
@endpush
