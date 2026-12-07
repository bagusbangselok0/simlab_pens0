@extends('layouts.app')

@section('title', 'Daftar Inventaris Ruangan (DIR)')

@section('styles')
    @include('pages.partials.mahasiswa-loan-styles')
    <style>
        .dir-cell-val {
            min-width: 0;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .dir-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
        }

        .dir-note-chip {
            display: inline-flex;
            align-items: flex-start;
            gap: 0.3rem;
            padding: 0.25rem 0.55rem;
            border-radius: 8px;
            font-size: 0.75rem;
            line-height: 1.35;
            background-color: rgba(148, 163, 184, 0.14);
            color: #475569;
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        html[data-bs-theme="dark"] .dir-note-chip {
            background-color: rgba(148, 163, 184, 0.16);
            color: #cbd5e1;
        }

        .dir-lab-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            align-items: center;
        }

        .dir-subtle-notice {
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            font-size: 0.82rem;
            background-color: rgba(var(--bs-primary-rgb), 0.06);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.2);
            color: #475569;
        }

        html[data-bs-theme="dark"] .dir-subtle-notice {
            background-color: rgba(var(--bs-primary-rgb), 0.12);
            border-color: rgba(var(--bs-primary-rgb), 0.3);
            color: #cbd5e1;
        }

        .dir-bulk-bar {
            border-radius: 13px;
            padding: 0.72rem 1rem;
            background-color: rgba(var(--bs-primary-rgb), 0.08);
            border: 1px solid rgba(var(--bs-primary-rgb), 0.24);
        }

        html[data-bs-theme="dark"] .dir-bulk-bar {
            background-color: rgba(var(--bs-primary-rgb), 0.15);
            border-color: rgba(var(--bs-primary-rgb), 0.34);
        }

        #dirTable tbody tr.is-row-selected {
            background-color: rgba(var(--bs-primary-rgb), 0.06) !important;
        }

        html[data-bs-theme="dark"] #dirTable tbody tr.is-row-selected {
            background-color: rgba(var(--bs-primary-rgb), 0.14) !important;
        }

        /* Interactive NUP Checkbox Chip Picker */
        .dir-nup-picker {
            border-radius: 12px;
            border: 1px solid rgba(15, 23, 42, 0.12);
            background-color: #f8fafc;
            padding: 0.75rem;
        }

        html[data-bs-theme="dark"] .dir-nup-picker {
            border-color: rgba(255, 255, 255, 0.12);
            background-color: rgba(255, 255, 255, 0.03);
        }

        .dir-nup-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.45rem;
            margin-bottom: 0.55rem;
        }

        .dir-nup-search {
            max-width: 210px;
        }

        .dir-nup-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            max-height: 220px;
            overflow-y: auto;
            padding: 0.25rem 0.1rem;
        }

        .dir-nup-chip {
            position: relative;
            margin: 0;
        }

        .dir-nup-chip-input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .dir-nup-chip-label {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.34rem 0.72rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            background-color: #ffffff;
            color: #334155;
            border: 1px solid rgba(15, 23, 42, 0.16);
            transition: all 0.14s ease;
        }

        .dir-nup-chip-label:hover {
            border-color: var(--bs-primary, #435ebe);
            color: var(--bs-primary, #435ebe);
        }

        .dir-nup-chip-input:checked + .dir-nup-chip-label {
            background-color: var(--bs-primary, #435ebe);
            border-color: var(--bs-primary, #435ebe);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(67, 94, 190, 0.25);
        }

        .dir-nup-chip-input:disabled + .dir-nup-chip-label {
            opacity: 0.85;
            cursor: not-allowed;
        }

        html[data-bs-theme="dark"] .dir-nup-chip-label {
            background-color: rgba(255, 255, 255, 0.06);
            color: #e2e8f0;
            border-color: rgba(255, 255, 255, 0.16);
        }

        html[data-bs-theme="dark"] .dir-nup-chip-input:checked + .dir-nup-chip-label {
            background-color: #4f6ef7;
            border-color: #4f6ef7;
            color: #ffffff;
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
            .loan-panel .table-responsive {
                overflow-x: visible;
            }

            .dir-lab-badges .loan-badge {
                white-space: normal;
                text-align: left;
                line-height: 1.3;
                max-width: 100%;
                font-size: 0.72rem;
            }

            .dir-toolbar {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.45rem;
            }

            .dir-toolbar .dir-btn-full {
                grid-column: 1 / -1;
            }

            .dir-toolbar .btn {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .loan-panel .dataTables_wrapper .row > div {
                text-align: center;
            }

            .loan-panel .dataTables_wrapper .dataTables_info {
                font-size: 0.78rem;
                padding-top: 0.25rem !important;
            }

            .loan-panel .dataTables_wrapper .pagination {
                justify-content: center;
                margin-top: 0.35rem;
            }

            .dir-nup-search {
                max-width: 100%;
                width: 100%;
            }

            .dir-nup-toolbar-actions {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.35rem;
            }

            .dir-nup-toolbar-actions .btn {
                width: 100%;
                justify-content: center;
                display: inline-flex;
                align-items: center;
            }

            .dir-filter-search-group {
                display: flex;
                flex-wrap: wrap;
                gap: 0.4rem;
            }

            .dir-filter-search-group > input.form-control {
                flex: 1 1 100%;
                border-radius: 0.375rem !important;
            }

            .dir-filter-search-group > #btnSearch {
                flex: 1 1 0;
                border-radius: 0.375rem !important;
                margin-left: 0 !important;
            }

            .dir-filter-search-group > #btnResetFilter {
                border-radius: 0.375rem !important;
                margin-left: 0 !important;
            }

            #dirTable.loan-mobile-cards tbody td.dir-col-primary {
                display: block !important;
                text-align: left !important;
                padding: 0.1rem 0 0.65rem 0 !important;
                margin-bottom: 0.2rem !important;
                border-bottom: 1px solid rgba(148, 163, 184, 0.25) !important;
            }

            #dirTable.loan-mobile-cards tbody td.dir-col-primary::before {
                display: none !important;
            }

            #dirTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.dir-col-primary):not(.loan-col-action) {
                align-items: flex-start;
                padding: 0.45rem 0 !important;
            }

            #dirTable.loan-mobile-cards tbody td:not(.dataTables_empty):not(.dir-col-primary):not(.loan-col-action)::before {
                max-width: 36%;
                padding-top: 0.12rem;
            }

            #dirTable.loan-mobile-cards tbody td .dir-cell-val {
                flex: 1 1 0;
                text-align: right;
            }

            #dirTable.loan-mobile-cards tbody td .loan-badge {
                white-space: normal;
                text-align: right;
                line-height: 1.3;
            }

            #dirTable.loan-mobile-cards tbody td.loan-col-action {
                padding-top: 0.7rem !important;
            }

            #dirTable.loan-mobile-cards tbody td.loan-col-action .loan-action-group {
                display: flex;
                width: 100%;
                gap: 0.4rem;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            #dirTable.loan-mobile-cards tbody td.loan-col-action .loan-action-btn {
                min-height: 36px;
                min-width: 40px;
                justify-content: center;
            }

            .dir-bulk-bar {
                flex-direction: column;
                align-items: stretch !important;
                gap: 0.6rem;
            }

            .dir-bulk-actions {
                width: 100%;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.45rem;
            }

            .dir-bulk-actions .dir-bulk-full {
                grid-column: 1 / -1;
            }

            .dir-bulk-actions .btn {
                justify-content: center;
                display: inline-flex;
                align-items: center;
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

    @if ($selectedLab)
        {{-- 4 Compact KPI Stat Cards --}}
        <div class="row row-cols-2 row-cols-lg-4 g-2 g-sm-3 mb-3">
            <div class="col">
                <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                    <div class="loan-stat-body min-w-0">
                        <div class="loan-stat-value" id="statDirTotalUnit">{{ $stats['total_unit'] ?? 0 }}</div>
                        <div class="loan-stat-label text-truncate">Total Unit (<span id="statDirTotalItem">{{ $stats['total_item'] ?? 0 }}</span> Jenis)</div>
                    </div>
                    <div class="loan-stat-icon icon-bg-indigo">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                    <div class="loan-stat-body min-w-0">
                        <div class="loan-stat-value text-success" id="statDirBaik">{{ $stats['baik'] ?? 0 }}</div>
                        <div class="loan-stat-label text-truncate">Kondisi Baik</div>
                    </div>
                    <div class="loan-stat-icon icon-bg-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                    <div class="loan-stat-body min-w-0">
                        <div class="loan-stat-value text-warning" id="statDirRusakRingan">{{ $stats['rusak_ringan'] ?? 0 }}</div>
                        <div class="loan-stat-label text-truncate">Rusak Ringan</div>
                    </div>
                    <div class="loan-stat-icon icon-bg-amber">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="loan-stat-card d-flex align-items-center justify-content-between gap-2">
                    <div class="loan-stat-body min-w-0">
                        <div class="loan-stat-value text-danger" id="statDirRusakBerat">{{ $stats['rusak_berat'] ?? 0 }}</div>
                        <div class="loan-stat-label text-truncate">Rusak Berat</div>
                    </div>
                    <div class="loan-stat-icon icon-bg-red">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Workspace Panel --}}
    <section class="section">
        <div class="card loan-panel">
            <div class="card-header px-3 px-sm-4 py-3">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-start gap-2 gap-sm-3 min-w-0">
                        <div class="loan-icon-box icon-bg-indigo mt-1 mt-sm-0">
                            <i class="bi bi-door-open-fill"></i>
                        </div>
                        <div class="min-w-0">
                            <h5 class="loan-section-title">Daftar Inventaris Ruangan (DIR)</h5>
                            <p class="loan-section-sub">
                                Kelola penempatan aset berdasarkan NUP, kondisi unit, hak pinjam mahasiswa, dan cetak laporan resmi DIR.
                            </p>
                            @if ($selectedLab)
                                <div class="dir-lab-badges mt-2">
                                    <span class="loan-badge is-primary">
                                        <i class="bi bi-building"></i>{{ $selectedLab->nama_lab }} ({{ $selectedLab->kode_lab }})
                                    </span>
                                    @if ($selectedLab->labManager && $selectedLab->labManager->plp)
                                        <span class="loan-badge is-secondary">
                                            <i class="bi bi-person-badge"></i>PLP: {{ $selectedLab->labManager->plp->nama_asli }}
                                        </span>
                                    @endif
                                    @if ($selectedLab->labManager && $selectedLab->labManager->kalab)
                                        <span class="loan-badge is-info">
                                            <i class="bi bi-award"></i>Ka.Lab: {{ $selectedLab->labManager->kalab->nama_asli }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    @if ($selectedLab)
                        <div class="dir-toolbar flex-shrink-0">
                            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-md-none"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#dirFilterCollapse"
                                aria-expanded="false"
                                aria-controls="dirFilterCollapse">
                                <i class="bi bi-funnel me-1"></i>Filter
                            </button>

                            <a href="{{ route('inventaris-ruangan.export-pdf', $selectedLab->id) }}"
                                target="_blank"
                                class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                                <i class="bi bi-file-earmark-pdf-fill me-1"></i>Cetak DIR (PDF)
                            </a>

                            <button type="button"
                                class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold dir-btn-full"
                                data-bs-toggle="modal"
                                data-bs-target="#modalTambah"
                                {{ $masterInventaris->isEmpty() ? 'disabled' : '' }}>
                                <i class="bi bi-plus-circle me-1"></i>Tambah Inventaris
                            </button>
                        </div>
                    @endif
                </div>

                @if ($selectedLab)
                    {{-- Scrollable Quick Condition Filter Pills --}}
                    <div class="scroll-cue-wrapper mt-3">
                        <div class="scroll-cue-list loan-filter-pills" id="dirKondisiPills" role="tablist" aria-label="Filter Kondisi Barang">
                            <button type="button" class="loan-filter-pill active" data-kondisi="">
                                <i class="bi bi-grid-fill me-1"></i>Semua Kondisi
                            </button>
                            <button type="button" class="loan-filter-pill" data-kondisi="baik">
                                <i class="bi bi-check-circle me-1"></i>Baik
                                <span class="badge bg-success rounded-pill ms-1" id="pillDirBaik">{{ $stats['baik'] ?? 0 }}</span>
                            </button>
                            <button type="button" class="loan-filter-pill" data-kondisi="rusak_ringan">
                                <i class="bi bi-exclamation-triangle me-1"></i>Rusak Ringan
                                <span class="badge bg-warning text-dark rounded-pill ms-1" id="pillDirRusakRingan">{{ $stats['rusak_ringan'] ?? 0 }}</span>
                            </button>
                            <button type="button" class="loan-filter-pill" data-kondisi="rusak_berat">
                                <i class="bi bi-x-octagon me-1"></i>Rusak Berat
                                <span class="badge bg-danger rounded-pill ms-1" id="pillDirRusakBerat">{{ $stats['rusak_berat'] ?? 0 }}</span>
                            </button>
                        </div>
                        <span class="scroll-cue-chevron" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                    </div>

                    {{-- Primary Filter + Collapsible Advanced Column Filters --}}
                    <div class="presensi-filter-panel mt-3">
                        <form id="filterForm" onsubmit="return false;">
                            <div class="row g-2 g-sm-3 align-items-end">
                                <div class="col-12 col-md-5">
                                    <label for="filter_lab_id" class="form-label small fw-semibold mb-1">Laboratorium / Ruangan</label>
                                    <select name="lab_id" id="filter_lab_id" class="form-select form-select-sm">
                                        @forelse ($labs as $lab)
                                            <option value="{{ $lab->id }}" {{ ($selectedLab && $selectedLab->id == $lab->id) ? 'selected' : '' }}>
                                                {{ $lab->nama_lab }} ({{ $lab->kode_lab }})
                                            </option>
                                        @empty
                                            <option value="">-- Tidak ada laboratorium --</option>
                                        @endforelse
                                    </select>
                                </div>
                                <div class="col-12 col-md-7">
                                    <label for="filter_search" class="form-label small fw-semibold mb-1">Pencarian Cepat</label>
                                    <div class="input-group input-group-sm dir-filter-search-group">
                                        <input type="text" name="search" id="filter_search" class="form-control"
                                            placeholder="Cari barang, kode, NUP, spesifikasi, catatan...">
                                        <button class="btn btn-primary px-3 fw-semibold" type="button" id="btnSearch">
                                            <i class="bi bi-search me-1"></i>Cari
                                        </button>
                                        <button class="btn btn-outline-secondary px-3 fw-semibold" type="button" id="btnResetFilter" title="Reset semua filter">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="collapse d-md-block mt-2 pt-2 border-top" id="dirFilterCollapse">
                                <div class="row g-2 align-items-end">
                                    <div class="col-6 col-md-2">
                                        <label for="filter_kondisi" class="form-label small text-muted mb-1">Kondisi</label>
                                        <select name="kondisi" id="filter_kondisi" class="form-select form-select-sm">
                                            <option value="">Semua Kondisi</option>
                                            <option value="baik">Baik</option>
                                            <option value="rusak_ringan">Rusak Ringan</option>
                                            <option value="rusak_berat">Rusak Berat</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label for="filter_dapat_dipinjam" class="form-label small text-muted mb-1">Status Pinjam</label>
                                        <select name="filter_dapat_dipinjam" id="filter_dapat_dipinjam" class="form-select form-select-sm">
                                            <option value="">Semua Status</option>
                                            <option value="ya">Dapat Dipinjam</option>
                                            <option value="tidak">Tidak Dipinjam</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label for="filter_kode_barang" class="form-label small text-muted mb-1">Kode Barang</label>
                                        <input type="text" name="filter_kode_barang" id="filter_kode_barang" class="form-control form-control-sm" placeholder="Kode...">
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <label for="filter_nama_barang" class="form-label small text-muted mb-1">Nama Barang</label>
                                        <input type="text" name="filter_nama_barang" id="filter_nama_barang" class="form-control form-control-sm" placeholder="Nama...">
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <label for="filter_spesifikasi_merk_tipe" class="form-label small text-muted mb-1">Spesifikasi / Merk</label>
                                        <input type="text" name="filter_spesifikasi_merk_tipe" id="filter_spesifikasi_merk_tipe" class="form-control form-control-sm" placeholder="Merk / Tipe...">
                                    </div>
                                    <div class="col-4 col-md-1">
                                        <label for="filter_nup" class="form-label small text-muted mb-1">NUP</label>
                                        <input type="text" name="filter_nup" id="filter_nup" class="form-control form-control-sm" placeholder="NUP">
                                    </div>
                                    <div class="col-4 col-md-1">
                                        <label for="filter_tahun_perolehan" class="form-label small text-muted mb-1">Tahun</label>
                                        <input type="text" name="filter_tahun_perolehan" id="filter_tahun_perolehan" class="form-control form-control-sm" placeholder="2024">
                                    </div>
                                    <div class="col-4 d-md-none">
                                        <label for="filter_jumlah" class="form-label small text-muted mb-1">Jumlah</label>
                                        <input type="text" name="filter_jumlah" id="filter_jumlah" class="form-control form-control-sm" placeholder="Jml">
                                    </div>
                                    <div class="col-12 d-md-none d-grid mt-2">
                                        <button type="button" id="btnApplyFilter" class="btn btn-sm btn-outline-primary fw-semibold">
                                            <i class="bi bi-funnel-fill me-1"></i>Terapkan Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            <div class="card-body px-3 px-sm-4 py-3">
                @if ($selectedLab)
                    @if ($masterInventaris->isEmpty())
                        <div class="dir-subtle-notice mb-3">
                            <i class="bi bi-info-circle me-1 text-primary"></i>
                            Semua NUP pada Master Data Inventaris saat ini sudah ditempatkan di ruangan. Tambahkan aset baru di <strong>Master Data Inventaris</strong> jika ingin menambah alat lagi.
                        </div>
                    @endif

                    {{-- Contextual Bulk Action Bar --}}
                    <div class="dir-bulk-bar d-none d-flex justify-content-between align-items-center mb-3" id="dirBulkBar">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="loan-badge is-primary">
                                <i class="bi bi-check2-square"></i><span id="dirSelectedCount">0</span> baris dipilih
                            </span>
                        </div>
                        <div class="dir-bulk-actions d-flex flex-wrap align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" id="btnDirSelectPage">
                                <i class="bi bi-check-all me-1"></i>Pilih Halaman Ini
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" id="btnDirClearSelection">
                                <i class="bi bi-x-circle me-1"></i>Batal
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold" id="btnDirBulkPinjamYa">
                                <i class="bi bi-check-circle me-1"></i>Set Bisa Dipinjam
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" id="btnDirBulkPinjamTidak">
                                <i class="bi bi-dash-circle me-1"></i>Set Tidak Dipinjam
                            </button>
                            <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-semibold dir-bulk-full" id="btnDirBulkDelete">
                                <i class="bi bi-trash-fill me-1"></i>Hapus Terpilih
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover loan-table loan-mobile-cards align-middle w-100" id="dirTable">
                            <thead>
                                <tr>
                                    <th class="d-none d-md-table-cell text-center" style="width: 38px;">
                                        <input type="checkbox" class="form-check-input" id="dirCheckAllDesktop" title="Pilih semua di halaman ini" aria-label="Pilih semua di halaman ini">
                                    </th>
                                    <th>Barang &amp; Spesifikasi</th>
                                    <th>Kode &amp; NUP</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Kondisi</th>
                                    <th class="text-center">Dapat Dipinjam</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="loan-icon-box icon-bg-indigo mx-auto mb-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                            <i class="bi bi-door-closed"></i>
                        </div>
                        <h5 class="fw-bold mb-1">Tidak Ada Laboratorium Terpilih</h5>
                        <p class="text-muted mb-0">Silakan hubungi Administrator untuk mengatur penanggung jawab laboratorium Anda.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($selectedLab)
        <!-- Modal 1: Tambah Inventaris Ruangan -->
        <div class="modal fade loan-modal" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <form action="{{ route('inventaris-ruangan.store') }}" method="POST" id="formTambahDir" class="modal-content loan-modal-content">
                    @csrf
                    <input type="hidden" name="lab_id" value="{{ $selectedLab->id }}">
                    <div class="modal-header px-3 px-sm-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="loan-icon-box icon-bg-indigo" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                                <i class="bi bi-plus-circle-fill"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="modalTambahLabel">Tambah Inventaris ke {{ $selectedLab->nama_lab }}</h5>
                                <small class="text-muted">Pilih aset master dan NUP yang belum ditempatkan di ruangan lain.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-3 px-sm-4 py-3">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="masterBarangGroup" class="form-label small fw-semibold">Pilih Kode dan Nama Barang <span class="text-danger">*</span></label>
                                <select id="masterBarangGroup" class="form-select" required>
                                    <option value="">-- Pilih kode dan nama barang --</option>
                                    @foreach ($groupedMasters as $group)
                                        <option value="{{ $group['key'] }}">{{ $group['label'] }} ({{ count($group['nups']) }} NUP tersedia)</option>
                                    @endforeach
                                    @if (count($groupedMasters) === 0)
                                        <option value="" disabled>Semua NUP sudah ditempatkan</option>
                                    @endif
                                </select>
                            </div>

                            <div class="col-12">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <label class="form-label small fw-semibold mb-0">Pilih NUP Tersedia <span class="text-danger">*</span></label>
                                    <span class="loan-badge is-primary" id="addNupBadgeCount">0 unit terpilih</span>
                                </div>

                                <div class="dir-nup-picker" id="addNupPickerBox">
                                    <div class="dir-nup-toolbar">
                                        <input type="text" class="form-control form-control-sm dir-nup-search" id="addNupSearch" placeholder="Cari nomor NUP..." disabled>
                                        <div class="dir-nup-toolbar-actions d-flex gap-1">
                                            <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 small fw-semibold" id="btnAddNupSelectAll" disabled>
                                                <i class="bi bi-check-all me-1"></i>Pilih Semua
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 small fw-semibold" id="btnAddNupClear" disabled>
                                                Bersihkan
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dir-nup-grid" id="addNupGrid">
                                        <div class="text-muted small py-2">Pilih kode dan nama barang terlebih dahulu untuk melihat daftar NUP.</div>
                                    </div>
                                </div>
                                <small class="text-muted d-block mt-1">Ketuk/klik nomor NUP untuk memilih banyak unit sekaligus. Setiap NUP terhitung 1 unit.</small>
                            </div>

                            <div class="col-6 col-md-4">
                                <label for="jumlahNupTerpilih" class="form-label small fw-semibold">Jumlah Terpilih</label>
                                <input type="number" name="jumlah" id="jumlahNupTerpilih" class="form-control" value="0" min="1" readonly required>
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="add_satuan" class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" id="add_satuan" class="form-control" value="Unit" required>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="add_kondisi" class="form-label small fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select name="kondisi" id="add_kondisi" class="form-select" required>
                                    <option value="baik" selected>Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" name="is_bisa_dipinjam" id="is_bisa_dipinjam_add" value="1">
                                    <label class="form-check-label fw-semibold" for="is_bisa_dipinjam_add">Dapat Dipinjam Mahasiswa</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="add_keterangan" class="form-label small fw-semibold">Keterangan / Catatan</label>
                                <textarea name="keterangan" id="add_keterangan" class="form-control" rows="2" placeholder="Catatan tambahan lokasi rak, kondisi, atau kelengkapan"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer px-3 px-sm-4 py-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" {{ $masterInventaris->isEmpty() ? 'disabled' : '' }}>
                            <i class="bi bi-check2-circle me-1"></i>Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal 2: Edit Inventaris Ruangan (Mendukung Master NUP & Manual Fallback) -->
        <div class="modal fade loan-modal" id="modalEditDir" tabindex="-1" aria-labelledby="modalEditDirLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <form id="formEditDir" action="" method="POST" class="modal-content loan-modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header px-3 px-sm-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="loan-icon-box icon-bg-amber" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                                <i class="bi bi-pencil-square"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="modalEditDirLabel">Edit Inventaris Ruangan</h5>
                                <small class="text-muted">Perbarui alokasi NUP, kondisi, hak pinjam, atau catatan barang.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-3 px-sm-4 py-3">
                        <div id="editLoanWarning" class="alert alert-warning rounded-3 py-2 px-3 small d-none mb-3">
                            <i class="bi bi-lock-fill me-1"></i>
                            <span id="editLoanWarningText">Sebagian atau seluruh unit sedang dalam peminjaman aktif mahasiswa sehingga tidak dapat dilepas atau diset Rusak Berat.</span>
                        </div>

                        <div id="editMasterSection" class="row g-3">
                            <div class="col-12">
                                <label for="editMasterBarangGroup" class="form-label small fw-semibold">Kode dan Nama Barang <span class="text-danger">*</span></label>
                                <select id="editMasterBarangGroup" class="form-select" required>
                                    <option value="">-- Memuat data barang... --</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <label class="form-label small fw-semibold mb-0">Pilih NUP (Tersedia &amp; Dialokasikan) <span class="text-danger">*</span></label>
                                    <span class="loan-badge is-primary" id="editNupBadgeCount">0 unit terpilih</span>
                                </div>
                                <div class="dir-nup-picker">
                                    <div class="dir-nup-toolbar">
                                        <input type="text" class="form-control form-control-sm dir-nup-search" id="editNupSearch" placeholder="Cari nomor NUP...">
                                        <div class="dir-nup-toolbar-actions d-flex gap-1">
                                            <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 small fw-semibold" id="btnEditNupSelectAll">
                                                <i class="bi bi-check-all me-1"></i>Pilih Semua
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 small fw-semibold" id="btnEditNupClear">
                                                Bersihkan
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dir-nup-grid" id="editNupGrid">
                                        <div class="text-muted small py-2">Memuat daftar NUP...</div>
                                    </div>
                                    <div id="editLockedHiddenInputs"></div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="editJumlahNupTerpilih" class="form-label small fw-semibold">Jumlah NUP Terpilih</label>
                                <input type="number" name="jumlah" id="editJumlahNupTerpilih" class="form-control" value="0" min="1" readonly required>
                            </div>
                        </div>

                        <div id="editManualSection" class="row g-3 d-none">
                            <div class="col-12">
                                <div class="dir-subtle-notice">
                                    <i class="bi bi-info-circle me-1 text-primary"></i>
                                    Data inventaris ini belum tertaut ke Master Barang / NUP tunggal, sehingga diedit menggunakan mode manual.
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="edit_manual_kode_barang" class="form-label small fw-semibold">Kode Barang</label>
                                <input type="text" name="kode_barang" id="edit_manual_kode_barang" class="form-control" disabled>
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="edit_manual_nup" class="form-label small fw-semibold">NUP</label>
                                <input type="text" name="nup" id="edit_manual_nup" class="form-control" disabled>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="edit_manual_tahun" class="form-label small fw-semibold">Tahun Perolehan</label>
                                <input type="number" name="tahun_perolehan" id="edit_manual_tahun" class="form-control" min="1900" max="2100" disabled>
                            </div>
                            <div class="col-12 col-md-8">
                                <label for="edit_manual_nama_barang" class="form-label small fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                                <input type="text" name="nama_barang" id="edit_manual_nama_barang" class="form-control" disabled>
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="edit_manual_jumlah" class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" name="jumlah" id="edit_manual_jumlah" class="form-control" min="1" value="1" disabled>
                            </div>
                            <div class="col-12">
                                <label for="edit_manual_spesifikasi" class="form-label small fw-semibold">Spesifikasi / Merk Tipe</label>
                                <input type="text" name="spesifikasi_merk_tipe" id="edit_manual_spesifikasi" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="row g-3 mt-0">
                            <div class="col-6 col-md-4">
                                <label for="edit_satuan" class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                                <input type="text" name="satuan" id="edit_satuan" class="form-control" value="Unit" required>
                            </div>
                            <div class="col-6 col-md-4">
                                <label for="edit_kondisi" class="form-label small fw-semibold">Kondisi <span class="text-danger">*</span></label>
                                <select name="kondisi" id="edit_kondisi" class="form-select" required>
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_bisa_dipinjam" id="edit_is_bisa_dipinjam" value="1">
                                    <label class="form-check-label fw-semibold" for="edit_is_bisa_dipinjam">Bisa Dipinjam</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="edit_keterangan" class="form-label small fw-semibold">Keterangan / Catatan</label>
                                <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="2" placeholder="Catatan tambahan jika ada"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer px-3 px-sm-4 py-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal 3: Pecah / Ubah Kondisi Sebagian NUP -->
        <div class="modal fade loan-modal" id="modalSplitKondisi" tabindex="-1" aria-labelledby="modalSplitKondisiLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                <form id="formSplitKondisi" action="" method="POST" class="modal-content loan-modal-content">
                    @csrf
                    <div class="modal-header px-3 px-sm-4 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="loan-icon-box icon-bg-teal" style="width: 36px; height: 36px; font-size: 1rem; border-radius: 10px;">
                                <i class="bi bi-diagram-2-fill"></i>
                            </span>
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="modalSplitKondisiLabel">Pecah / Ubah Kondisi Sebagian NUP</h5>
                                <small class="text-muted">Pindahkan sebagian NUP ke status kondisi lain tanpa mempengaruhi NUP sisanya.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body px-3 px-sm-4 py-3">
                        <div class="loan-lab-context mb-3" id="splitItemContext">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat info inventaris...
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <label class="form-label small fw-semibold mb-0">Pilih NUP yang Akan Dipindahkan Kondisinya <span class="text-danger">*</span></label>
                                    <span class="loan-badge is-info" id="splitNupBadgeCount">0 NUP dipilih</span>
                                </div>
                                <div class="dir-nup-picker">
                                    <div class="dir-nup-toolbar">
                                        <input type="text" class="form-control form-control-sm dir-nup-search" id="splitNupSearch" placeholder="Cari nomor NUP...">
                                        <div class="dir-nup-toolbar-actions d-flex gap-1">
                                            <button type="button" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 small fw-semibold" id="btnSplitNupSelectAll">
                                                <i class="bi bi-check-all me-1"></i>Pilih Semua
                                            </button>
                                            <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 small fw-semibold" id="btnSplitNupClear">
                                                Bersihkan
                                            </button>
                                        </div>
                                    </div>
                                    <div class="dir-nup-grid" id="splitNupGrid"></div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="split_target_kondisi" class="form-label small fw-semibold">Kondisi Tujuan <span class="text-danger">*</span></label>
                                <select name="target_kondisi" id="split_target_kondisi" class="form-select" required>
                                    <option value="">-- Pilih Kondisi Tujuan --</option>
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_bisa_dipinjam" id="split_is_bisa_dipinjam" value="1">
                                    <label class="form-check-label fw-semibold" for="split_is_bisa_dipinjam">Dapat Dipinjam Mahasiswa</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="split_keterangan" class="form-label small fw-semibold">Catatan Perubahan Kondisi</label>
                                <textarea name="keterangan" id="split_keterangan" class="form-control" rows="2" placeholder="Misal: Layar retak, adaptor hilang, atau sudah selesai diperbaiki"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer px-3 px-sm-4 py-3">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold" id="btnSubmitSplit">
                            <i class="bi bi-diagram-2-fill me-1"></i>Pindahkan NUP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        var tableDir;

        document.addEventListener('DOMContentLoaded', function () {
            const groupedMasters = @json($groupedMasters ?? []);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
            const selectedDirIds = new Set();

            function escapeHtml(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function showToastOrSwal(title, text, icon) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(title, text, icon);
                } else {
                    alert(text);
                }
            }

            // ----------------------------------------------------
            // Reusable NUP Chip Grid Helper
            // ----------------------------------------------------
            function renderNupChipGrid(options) {
                const {
                    container,
                    items,
                    inputName,
                    idPrefix,
                    onCountChange,
                    lockedHiddenContainer = null
                } = options;

                container.innerHTML = '';
                if (lockedHiddenContainer) {
                    lockedHiddenContainer.innerHTML = '';
                }

                if (!items || items.length === 0) {
                    container.innerHTML = '<div class="text-muted small py-2">Tidak ada NUP yang tersedia.</div>';
                    onCountChange(0);
                    return;
                }

                items.forEach(function (item, idx) {
                    const chip = document.createElement('div');
                    chip.className = 'dir-nup-chip';
                    chip.dataset.nupText = String(item.nup || '').toLowerCase();

                    const inputId = `${idPrefix}_${idx}_${escapeHtml(item.value)}`;
                    const disabledAttr = item.locked ? 'disabled' : '';
                    const checkedAttr = item.selected ? 'checked' : '';
                    const lockIcon = item.locked ? '<i class="bi bi-lock-fill ms-1" title="Sedang dipinjam mahasiswa"></i>' : '';

                    chip.innerHTML = `
                        <input type="checkbox" class="dir-nup-chip-input" id="${inputId}" name="${escapeHtml(inputName)}" value="${escapeHtml(item.value)}" ${checkedAttr} ${disabledAttr}>
                        <label class="dir-nup-chip-label" for="${inputId}">
                            <span>NUP ${escapeHtml(item.nup)}</span>${lockIcon}
                        </label>
                    `;

                    if (item.locked && item.selected && lockedHiddenContainer) {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = inputName;
                        hidden.value = item.value;
                        lockedHiddenContainer.appendChild(hidden);
                    }

                    container.appendChild(chip);
                });

                const updateCount = function () {
                    const checkedVisible = container.querySelectorAll('input.dir-nup-chip-input:checked').length;
                    onCountChange(checkedVisible);
                };

                container.querySelectorAll('input.dir-nup-chip-input').forEach(function (cb) {
                    cb.addEventListener('change', updateCount);
                });

                updateCount();
            }

            function bindChipGridControls(config) {
                const { container, searchInput, btnAll, btnClear, onCountChange } = config;

                if (searchInput) {
                    searchInput.addEventListener('input', function () {
                        const q = this.value.trim().toLowerCase();
                        container.querySelectorAll('.dir-nup-chip').forEach(function (chip) {
                            const match = !q || (chip.dataset.nupText || '').includes(q);
                            chip.classList.toggle('d-none', !match);
                        });
                    });
                }

                if (btnAll) {
                    btnAll.addEventListener('click', function () {
                        container.querySelectorAll('.dir-nup-chip:not(.d-none) input.dir-nup-chip-input:not(:disabled)').forEach(function (cb) {
                            cb.checked = true;
                        });
                        onCountChange(container.querySelectorAll('input.dir-nup-chip-input:checked').length);
                    });
                }

                if (btnClear) {
                    btnClear.addEventListener('click', function () {
                        container.querySelectorAll('input.dir-nup-chip-input:not(:disabled)').forEach(function (cb) {
                            cb.checked = false;
                        });
                        onCountChange(container.querySelectorAll('input.dir-nup-chip-input:checked').length);
                    });
                }
            }

            // ----------------------------------------------------
            // Modal Tambah: Master Group -> Interactive NUP Chips
            // ----------------------------------------------------
            const addGroupSelect = document.getElementById('masterBarangGroup');
            const addNupGrid = document.getElementById('addNupGrid');
            const addNupSearch = document.getElementById('addNupSearch');
            const btnAddNupSelectAll = document.getElementById('btnAddNupSelectAll');
            const btnAddNupClear = document.getElementById('btnAddNupClear');
            const addJumlahInput = document.getElementById('jumlahNupTerpilih');
            const addNupBadgeCount = document.getElementById('addNupBadgeCount');
            const formTambahDir = document.getElementById('formTambahDir');

            function updateAddNupCount(count) {
                if (addJumlahInput) addJumlahInput.value = count;
                if (addNupBadgeCount) addNupBadgeCount.textContent = count + ' unit terpilih';
            }

            bindChipGridControls({
                container: addNupGrid,
                searchInput: addNupSearch,
                btnAll: btnAddNupSelectAll,
                btnClear: btnAddNupClear,
                onCountChange: updateAddNupCount
            });

            if (addGroupSelect && addNupGrid) {
                addGroupSelect.addEventListener('change', function () {
                    const selectedKey = this.value;
                    if (addNupSearch) addNupSearch.value = '';

                    if (!selectedKey) {
                        addNupGrid.innerHTML = '<div class="text-muted small py-2">Pilih kode dan nama barang terlebih dahulu untuk melihat daftar NUP.</div>';
                        [addNupSearch, btnAddNupSelectAll, btnAddNupClear].forEach(el => { if (el) el.disabled = true; });
                        updateAddNupCount(0);
                        return;
                    }

                    const group = groupedMasters.find(g => g.key === selectedKey);
                    const items = (group && group.nups ? group.nups : []).map(n => ({
                        value: n.id,
                        nup: n.nup,
                        selected: false,
                        locked: false
                    }));

                    [addNupSearch, btnAddNupSelectAll, btnAddNupClear].forEach(el => { if (el) el.disabled = items.length === 0; });

                    renderNupChipGrid({
                        container: addNupGrid,
                        items: items,
                        inputName: 'inventaris_barang_ids[]',
                        idPrefix: 'add_nup',
                        onCountChange: updateAddNupCount
                    });
                });
            }

            if (formTambahDir) {
                formTambahDir.addEventListener('submit', function (e) {
                    const selectedCount = addNupGrid ? addNupGrid.querySelectorAll('input.dir-nup-chip-input:checked').length : 0;
                    if (selectedCount === 0) {
                        e.preventDefault();
                        showToastOrSwal('NUP Belum Dipilih', 'Pilih minimal 1 nomor NUP sebelum menyimpan data ke ruangan.', 'warning');
                    }
                });
            }

            // ----------------------------------------------------
            // DataTables Initialization & Stats Sync
            // ----------------------------------------------------
            function updateStatsUi(stats) {
                if (!stats) return;
                $('#statDirTotalUnit').text(stats.total_unit ?? 0);
                $('#statDirTotalItem').text(stats.total_item ?? 0);
                $('#statDirBaik').text(stats.baik ?? 0);
                $('#statDirRusakRingan').text(stats.rusak_ringan ?? 0);
                $('#statDirRusakBerat').text(stats.rusak_berat ?? 0);
                $('#pillDirBaik').text(stats.baik ?? 0);
                $('#pillDirRusakRingan').text(stats.rusak_ringan ?? 0);
                $('#pillDirRusakBerat').text(stats.rusak_berat ?? 0);
            }

            @if ($selectedLab)
            tableDir = $('#dirTable').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                searching: false,
                ajax: {
                    url: "{{ route('inventaris-ruangan.index') }}",
                    data: function (d) {
                        d.lab_id = $('#filter_lab_id').val();
                        d.kondisi = $('#filter_kondisi').val();
                        d.search_global = $('#filter_search').val();
                        d.filter_kode_barang = $('#filter_kode_barang').val();
                        d.filter_nup = $('#filter_nup').val();
                        d.filter_nama_barang = $('#filter_nama_barang').val();
                        d.filter_spesifikasi_merk_tipe = $('#filter_spesifikasi_merk_tipe').val();
                        d.filter_tahun_perolehan = $('#filter_tahun_perolehan').val();
                        d.filter_jumlah = $('#filter_jumlah').val();
                        d.filter_dapat_dipinjam = $('#filter_dapat_dipinjam').val();
                    }
                },
                columns: [
                    {
                        data: 'checkbox_select',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'd-none d-md-table-cell text-center align-middle'
                    },
                    {
                        data: 'barang_display',
                        name: 'nama_barang',
                        className: 'dir-col-primary'
                    },
                    {
                        data: 'kode_nup_display',
                        name: 'kode_barang',
                        createdCell: function (td) { $(td).attr('data-label', 'Kode & NUP'); }
                    },
                    {
                        data: 'jumlah_display',
                        name: 'jumlah',
                        className: 'text-center',
                        createdCell: function (td) { $(td).attr('data-label', 'Jumlah'); }
                    },
                    {
                        data: 'kondisi_badge',
                        name: 'kondisi',
                        className: 'text-center',
                        createdCell: function (td) { $(td).attr('data-label', 'Kondisi'); }
                    },
                    {
                        data: 'pinjam_badge',
                        name: 'is_bisa_dipinjam',
                        className: 'text-center',
                        createdCell: function (td) { $(td).attr('data-label', 'Dapat Dipinjam'); }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-end text-nowrap loan-col-action'
                    }
                ],
                order: [[1, 'asc']],
                language: {
                    processing: '<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat data...',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 sampai 0 dari 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ditemukan data yang sesuai',
                    emptyTable: 'Belum ada data inventaris untuk ruangan ini.',
                    paginate: {
                        first: 'Awal',
                        previous: 'Sebelumnya',
                        next: 'Selanjutnya',
                        last: 'Akhir'
                    }
                },
                drawCallback: function () {
                    syncSelectionUi();
                    if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                        document.querySelectorAll('#dirTable [data-bs-toggle="tooltip"]').forEach(function (el) {
                            bootstrap.Tooltip.getOrCreateInstance(el);
                        });
                    }
                }
            });

            tableDir.on('xhr.dt', function (e, settings, json) {
                if (json && json.stats) {
                    updateStatsUi(json.stats);
                }
            });
            @endif

            // ----------------------------------------------------
            // Lab Selector, Quick Pills & Column Filters
            // ----------------------------------------------------
            $('#filter_lab_id').on('change', function () {
                const labId = $(this).val();
                if (labId) {
                    window.location.href = "{{ route('inventaris-ruangan.index') }}?lab_id=" + encodeURIComponent(labId);
                }
            });

            function syncKondisiPills(val) {
                $('#dirKondisiPills .loan-filter-pill').each(function () {
                    $(this).toggleClass('active', ($(this).data('kondisi') || '') === (val || ''));
                });
            }

            $('#dirKondisiPills').on('click', '.loan-filter-pill', function () {
                const kondisi = $(this).data('kondisi') || '';
                $('#filter_kondisi').val(kondisi);
                syncKondisiPills(kondisi);
                if (tableDir) tableDir.ajax.reload();
            });

            $('#filter_kondisi').on('change', function () {
                syncKondisiPills($(this).val());
                if (tableDir) tableDir.ajax.reload();
            });

            $('#filter_dapat_dipinjam').on('change', function () {
                if (tableDir) tableDir.ajax.reload();
            });

            $('#btnSearch, #btnApplyFilter').on('click', function () {
                if (tableDir) tableDir.ajax.reload();
            });

            $('#filterForm input').on('keypress', function (e) {
                if (e.which === 13) {
                    e.preventDefault();
                    if (tableDir) tableDir.ajax.reload();
                }
            });

            $('#btnResetFilter').on('click', function () {
                $('#filter_kondisi').val('');
                syncKondisiPills('');
                $('#filter_search').val('');
                $('#filter_kode_barang').val('');
                $('#filter_nup').val('');
                $('#filter_nama_barang').val('');
                $('#filter_spesifikasi_merk_tipe').val('');
                $('#filter_tahun_perolehan').val('');
                $('#filter_jumlah').val('');
                $('#filter_dapat_dipinjam').val('');
                if (tableDir) tableDir.ajax.reload();
            });

            // ----------------------------------------------------
            // Bulk Selection & Bulk Actions
            // ----------------------------------------------------
            function syncSelectionUi() {
                $('#dirTable .dir-row-check').each(function () {
                    const id = String($(this).data('id'));
                    const checked = selectedDirIds.has(id);
                    $(this).prop('checked', checked);
                    $(this).closest('tr').toggleClass('is-row-selected', checked);
                });

                const count = selectedDirIds.size;
                $('#dirSelectedCount').text(count);
                $('#dirBulkBar').toggleClass('d-none', count === 0);

                const pageCheckboxes = $('#dirTable .dir-row-check:visible');
                const allChecked = pageCheckboxes.length > 0 && pageCheckboxes.filter(':checked').length === pageCheckboxes.length;
                $('#dirCheckAllDesktop').prop('checked', allChecked);
            }

            $(document).on('change', '.dir-row-check', function () {
                const id = String($(this).data('id'));
                if ($(this).is(':checked')) {
                    selectedDirIds.add(id);
                } else {
                    selectedDirIds.delete(id);
                }
                syncSelectionUi();
            });

            $('#dirCheckAllDesktop').on('change', function () {
                const checked = $(this).is(':checked');
                $('#dirTable tbody tr').each(function () {
                    const cb = $(this).find('.dir-row-check').first();
                    if (!cb.length) return;
                    const id = String(cb.data('id'));
                    if (checked) selectedDirIds.add(id);
                    else selectedDirIds.delete(id);
                });
                syncSelectionUi();
            });

            $('#btnDirSelectPage').on('click', function () {
                $('#dirTable tbody .dir-row-check').each(function () {
                    selectedDirIds.add(String($(this).data('id')));
                });
                syncSelectionUi();
            });

            $('#btnDirClearSelection').on('click', function () {
                selectedDirIds.clear();
                syncSelectionUi();
            });

            function executeBulkPinjam(targetStatus) {
                const ids = Array.from(selectedDirIds).map(Number);
                if (ids.length === 0) return;

                const label = targetStatus ? 'Dapat Dipinjam Mahasiswa' : 'Tidak Dipinjam';
                Swal.fire({
                    title: 'Ubah Status Pinjam Massal?',
                    text: `${ids.length} baris inventaris akan diatur menjadi "${label}".`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Terapkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('inventaris-ruangan.bulk-pinjam') }}",
                        type: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        data: { ids: ids, is_bisa_dipinjam: targetStatus ? 1 : 0 },
                        success: function (res) {
                            selectedDirIds.clear();
                            if (tableDir) tableDir.ajax.reload(null, false);
                            showToastOrSwal('Berhasil', res.message || 'Status peminjaman berhasil diperbarui.', 'success');
                        },
                        error: function (xhr) {
                            showToastOrSwal('Gagal', xhr.responseJSON?.message || 'Gagal memperbarui status peminjaman.', 'error');
                        }
                    });
                });
            }

            $('#btnDirBulkPinjamYa').on('click', function () { executeBulkPinjam(true); });
            $('#btnDirBulkPinjamTidak').on('click', function () { executeBulkPinjam(false); });

            $('#btnDirBulkDelete').on('click', function () {
                const ids = Array.from(selectedDirIds).map(Number);
                if (ids.length === 0) return;

                Swal.fire({
                    title: `Hapus ${ids.length} Baris dari Ruangan?`,
                    text: 'Unit yang dihapus dari DIR akan kembali tersedia di daftar Master Data Inventaris. Item yang sedang dipinjam aktif akan dilewati otomatis.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus Terpilih',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('inventaris-ruangan.bulk-destroy') }}",
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        data: { ids: ids },
                        success: function (res) {
                            selectedDirIds.clear();
                            if (tableDir) tableDir.ajax.reload(null, false);
                            showToastOrSwal('Berhasil', res.message || 'Data inventaris berhasil dihapus.', 'success');
                        },
                        error: function (xhr) {
                            showToastOrSwal('Tidak Dapat Menghapus', xhr.responseJSON?.message || 'Gagal menghapus data terpilih.', 'error');
                        }
                    });
                });
            });

            // ----------------------------------------------------
            // Modal Edit Inventaris Ruangan
            // ----------------------------------------------------
            let allEditNups = [];
            const editNupGrid = document.getElementById('editNupGrid');
            const editLockedHidden = document.getElementById('editLockedHiddenInputs');
            const editNupSearch = document.getElementById('editNupSearch');
            const btnEditNupSelectAll = document.getElementById('btnEditNupSelectAll');
            const btnEditNupClear = document.getElementById('btnEditNupClear');
            const editJumlahInput = document.getElementById('editJumlahNupTerpilih');
            const editNupBadgeCount = document.getElementById('editNupBadgeCount');
            const formEditDir = document.getElementById('formEditDir');
            let editIsMasterMode = true;

            function updateEditNupCount(count) {
                if (editJumlahInput) editJumlahInput.value = count;
                if (editNupBadgeCount) editNupBadgeCount.textContent = count + ' unit terpilih';
            }

            bindChipGridControls({
                container: editNupGrid,
                searchInput: editNupSearch,
                btnAll: btnEditNupSelectAll,
                btnClear: btnEditNupClear,
                onCountChange: updateEditNupCount
            });

            function renderEditNupGroup(groupKey, preselectedIds) {
                if (editNupSearch) editNupSearch.value = '';
                if (!groupKey) {
                    renderNupChipGrid({
                        container: editNupGrid,
                        items: [],
                        inputName: 'inventaris_barang_ids[]',
                        idPrefix: 'edit_nup',
                        onCountChange: updateEditNupCount,
                        lockedHiddenContainer: editLockedHidden
                    });
                    return;
                }

                const filtered = allEditNups.filter(n => n.group_key === groupKey).map(n => {
                    const selected = preselectedIds && preselectedIds.length > 0
                        ? preselectedIds.includes(n.id)
                        : !!n.is_selected;
                    return {
                        value: n.id,
                        nup: n.nup,
                        selected: selected,
                        locked: !!n.is_locked
                    };
                });

                renderNupChipGrid({
                    container: editNupGrid,
                    items: filtered,
                    inputName: 'inventaris_barang_ids[]',
                    idPrefix: 'edit_nup',
                    onCountChange: updateEditNupCount,
                    lockedHiddenContainer: editLockedHidden
                });
            }

            function setEditMode(isMaster) {
                editIsMasterMode = isMaster;
                $('#editMasterSection').toggleClass('d-none', !isMaster);
                $('#editManualSection').toggleClass('d-none', isMaster);

                $('#editMasterBarangGroup').prop('disabled', !isMaster).prop('required', isMaster);
                $('#editJumlahNupTerpilih').prop('disabled', !isMaster).prop('required', isMaster);
                if (!isMaster) {
                    editNupGrid.innerHTML = '';
                    editLockedHidden.innerHTML = '';
                }

                $('#editManualSection input').prop('disabled', isMaster);
                $('#edit_manual_nama_barang, #edit_manual_jumlah').prop('required', !isMaster);
            }

            $('#editMasterBarangGroup').on('change', function () {
                renderEditNupGroup($(this).val(), []);
            });

            if (formEditDir) {
                formEditDir.addEventListener('submit', function (e) {
                    if (editIsMasterMode) {
                        const selectedCount = editNupGrid.querySelectorAll('input.dir-nup-chip-input:checked').length;
                        if (selectedCount === 0) {
                            e.preventDefault();
                            showToastOrSwal('NUP Belum Dipilih', 'Pilih minimal 1 NUP pada form edit.', 'warning');
                        }
                    }
                });
            }

            $(document).on('click', '.btnEdit', function () {
                const id = $(this).data('id');
                $('#formEditDir').attr('action', '/inventaris-ruangan/' + encodeURIComponent(id));
                allEditNups = [];
                setEditMode(true);
                $('#editLoanWarning').addClass('d-none');
                $('#editMasterBarangGroup').html('<option value="">Memuat data barang...</option>');
                editNupGrid.innerHTML = '<div class="text-muted small py-2">Memuat daftar NUP...</div>';
                $('#edit_satuan').val('Unit');
                $('#edit_kondisi').val('baik');
                $('#edit_is_bisa_dipinjam').prop('checked', false);
                $('#edit_keterangan').val('');

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditDir')).show();

                $.ajax({
                    url: '/inventaris-ruangan/' + encodeURIComponent(id) + '/detail',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const item = response.data || {};
                        allEditNups = item.nups || [];

                        if (item.has_active_loans) {
                            $('#editLoanWarning').removeClass('d-none');
                        }

                        if (item.is_master_linked) {
                            setEditMode(true);
                            const groupSelect = $('#editMasterBarangGroup').empty();
                            groupSelect.append('<option value="">-- Pilih kode dan nama barang --</option>');
                            (item.groups || []).forEach(function (g) {
                                groupSelect.append(
                                    $('<option></option>')
                                        .val(g.key)
                                        .text(g.label)
                                        .prop('selected', g.key === item.selected_group_key)
                                );
                            });
                            if (item.has_active_loans) {
                                groupSelect.prop('disabled', true);
                            }
                            renderEditNupGroup(item.selected_group_key, item.selected_master_ids || []);
                        } else {
                            setEditMode(false);
                            $('#edit_manual_kode_barang').val(item.kode_barang || '');
                            $('#edit_manual_nup').val(item.nup || '');
                            $('#edit_manual_tahun').val(item.tahun_perolehan || '');
                            $('#edit_manual_nama_barang').val(item.nama_barang || '');
                            $('#edit_manual_jumlah').val(item.jumlah || 1);
                            $('#edit_manual_spesifikasi').val(item.spesifikasi_merk_tipe || '');
                        }

                        $('#edit_satuan').val(item.satuan || 'Unit');
                        $('#edit_kondisi').val(item.kondisi || 'baik');
                        $('#edit_is_bisa_dipinjam').prop('checked', !!item.is_bisa_dipinjam);
                        $('#edit_keterangan').val(item.keterangan || '');
                    },
                    error: function () {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditDir')).hide();
                        showToastOrSwal('Gagal', 'Gagal mengambil data inventaris ruangan untuk diedit.', 'error');
                    }
                });
            });

            // ----------------------------------------------------
            // Modal Pecah / Ubah Kondisi Sebagian NUP
            // ----------------------------------------------------
            const splitNupGrid = document.getElementById('splitNupGrid');
            const splitNupSearch = document.getElementById('splitNupSearch');
            const btnSplitNupSelectAll = document.getElementById('btnSplitNupSelectAll');
            const btnSplitNupClear = document.getElementById('btnSplitNupClear');
            const splitNupBadgeCount = document.getElementById('splitNupBadgeCount');
            let currentSplitId = null;

            function updateSplitNupCount(count) {
                if (splitNupBadgeCount) splitNupBadgeCount.textContent = count + ' NUP dipilih';
            }

            bindChipGridControls({
                container: splitNupGrid,
                searchInput: splitNupSearch,
                btnAll: btnSplitNupSelectAll,
                btnClear: btnSplitNupClear,
                onCountChange: updateSplitNupCount
            });

            $('#split_target_kondisi').on('change', function () {
                if ($(this).val() === 'rusak_berat') {
                    $('#split_is_bisa_dipinjam').prop('checked', false).prop('disabled', true);
                } else {
                    $('#split_is_bisa_dipinjam').prop('disabled', false);
                }
            });

            $(document).on('click', '.btnSplitKondisi', function () {
                currentSplitId = $(this).data('id');
                $('#formSplitKondisi').attr('action', '/inventaris-ruangan/' + encodeURIComponent(currentSplitId) + '/split-kondisi');
                $('#splitItemContext').html('<div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat info inventaris...');
                splitNupGrid.innerHTML = '';
                if (splitNupSearch) splitNupSearch.value = '';
                $('#split_target_kondisi').val('');
                $('#split_target_kondisi option').prop('disabled', false);
                $('#split_is_bisa_dipinjam').prop('checked', false).prop('disabled', false);
                $('#split_keterangan').val('');
                updateSplitNupCount(0);

                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSplitKondisi')).show();

                $.ajax({
                    url: '/inventaris-ruangan/' + encodeURIComponent(currentSplitId) + '/detail',
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        const item = response.data || {};
                        $('#splitItemContext').html(
                            '<strong>' + escapeHtml(item.nama_barang || '-') + '</strong> ' +
                            '<span class="text-muted">(' + escapeHtml(item.jumlah || 0) + ' ' + escapeHtml(item.satuan || 'Unit') + ')</span>' +
                            '<br><small class="text-muted">Kondisi saat ini: <strong>' + escapeHtml(item.kondisi_label || item.kondisi) + '</strong></small>'
                        );

                        $(`#split_target_kondisi option[value="${item.kondisi}"]`).prop('disabled', true);
                        $('#split_is_bisa_dipinjam').prop('checked', !!item.is_bisa_dipinjam);

                        const nups = (item.current_nups || []).map(nup => ({
                            value: nup,
                            nup: nup,
                            selected: false,
                            locked: false
                        }));

                        renderNupChipGrid({
                            container: splitNupGrid,
                            items: nups,
                            inputName: 'split_nups[]',
                            idPrefix: 'split_nup',
                            onCountChange: updateSplitNupCount
                        });
                    },
                    error: function () {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSplitKondisi')).hide();
                        showToastOrSwal('Gagal', 'Gagal mengambil detail unit inventaris.', 'error');
                    }
                });
            });

            $('#formSplitKondisi').on('submit', function (e) {
                e.preventDefault();
                if (!currentSplitId) return;

                const checkedNups = [];
                splitNupGrid.querySelectorAll('input.dir-nup-chip-input:checked').forEach(function (cb) {
                    checkedNups.push(cb.value);
                });

                if (checkedNups.length === 0) {
                    showToastOrSwal('NUP Belum Dipilih', 'Pilih minimal 1 NUP yang akan dipindahkan kondisinya.', 'warning');
                    return;
                }

                const targetKondisi = $('#split_target_kondisi').val();
                if (!targetKondisi) {
                    showToastOrSwal('Kondisi Tujuan Kosong', 'Pilih kondisi tujuan terlebih dahulu.', 'warning');
                    return;
                }

                const btn = $('#btnSubmitSplit');
                btn.prop('disabled', true);

                $.ajax({
                    url: '/inventaris-ruangan/' + encodeURIComponent(currentSplitId) + '/split-kondisi',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    data: {
                        split_nups: checkedNups,
                        target_kondisi: targetKondisi,
                        is_bisa_dipinjam: $('#split_is_bisa_dipinjam').is(':checked') ? 1 : 0,
                        keterangan: $('#split_keterangan').val()
                    },
                    success: function (res) {
                        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalSplitKondisi')).hide();
                        if (tableDir) tableDir.ajax.reload(null, false);
                        showToastOrSwal('Berhasil', res.message || 'Kondisi NUP berhasil diperbarui.', 'success');
                    },
                    error: function (xhr) {
                        showToastOrSwal('Gagal', xhr.responseJSON?.message || 'Gagal memindahkan kondisi NUP.', 'error');
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            });

            // ----------------------------------------------------
            // Single Delete with SweetAlert2
            // ----------------------------------------------------
            $(document).on('click', '.btnDelete', function () {
                const id = $(this).data('id');
                const nama = $(this).data('nama') || 'data inventaris ini';

                Swal.fire({
                    title: 'Hapus Inventaris dari Ruangan?',
                    text: `Item "${nama}" akan dihapus dari DIR dan NUP-nya akan kembali tersedia di Master Inventaris.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: '/inventaris-ruangan/' + encodeURIComponent(id),
                        type: 'DELETE',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        success: function (res) {
                            selectedDirIds.delete(String(id));
                            if (tableDir) tableDir.ajax.reload(null, false);
                            showToastOrSwal('Terhapus', res.message || 'Data inventaris berhasil dihapus dari ruangan.', 'success');
                        },
                        error: function (xhr) {
                            showToastOrSwal('Tidak Dapat Menghapus', xhr.responseJSON?.message || 'Gagal menghapus data inventaris.', 'error');
                        }
                    });
                });
            });
        });
    </script>
@endpush
