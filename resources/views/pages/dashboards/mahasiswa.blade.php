@extends('layouts.app')

@section('styles')
    @include('pages.dashboards.partials.compact-hero-styles')
    @include('pages.dashboards.partials.mahasiswa.styles')
@endsection

@section('content')
    @php
        $authUser = Auth::user();
        $hasSignatureFile = !empty($authUser->signature_path);
        $signatureStatus = $authUser->signature_status ?? 'none';
        $hasSignature = $authUser->hasApprovedSignature();
        $isSignaturePending = $hasSignatureFile && $signatureStatus === 'pending';
        $isSignatureRejected = $signatureStatus === 'rejected';

        // ---------------------------------------------------------
        // STATUS PEMINJAMAN RUANG LAB
        // ---------------------------------------------------------
        $hasLoan = $jml_pengajuan_mhs > 0;
        $loanStatus = $pinjaman_lab_terakhir ? $pinjaman_lab_terakhir->status : null;
        $isApproved = in_array($loanStatus, ['disetujui', 'selesai']);
        $isPending = in_array($loanStatus, ['pending_plp', 'pending_kalab']);
        $isExpired = $loanStatus === 'kadaluarsa';
        $isRejected = $loanStatus === 'ditolak';
        $isCancelled = in_array($loanStatus, ['dibatalkan', 'dibatalkan_mahasiswa']);

        $presensi = $pinjaman_lab_terakhir && $isApproved ? $pinjaman_lab_terakhir->presensiTerakhir : null;
        $presensiStatus = $presensi ? $presensi->status_presensi : null;

        // Step 1: Upload & Verifikasi TTD
        if ($hasSignature) {
            $step1_status = 'completed';
        } elseif ($isSignatureRejected) {
            $step1_status = 'rejected';
        } else {
            $step1_status = 'active';
        }

        // Step 2: Mengajukan Peminjaman Lab
        if (!$hasSignature) {
            $step2_status = 'waiting';
        } elseif (!$hasLoan) {
            $step2_status = 'active';
        } else {
            $step2_status = 'completed';
        }

        // Step 3: Setuju Lab
        if (!$hasLoan) {
            $step3_status = 'waiting';
        } elseif ($isPending) {
            $step3_status = 'active';
        } elseif ($isApproved) {
            $step3_status = 'completed';
        } elseif ($isRejected) {
            $step3_status = 'rejected';
        } elseif ($isCancelled) {
            $step3_status = 'cancelled';
        } elseif ($isExpired) {
            $step3_status = 'expired';
        } else {
            $step3_status = 'waiting';
        }

        // Step 4: Presensi
        if (!$isApproved) {
            $step4_status = 'waiting';
        } elseif ($presensiStatus == 'belum_hadir' || !$presensi) {
            $step4_status = 'active';
        } else {
            $step4_status = 'completed';
        }

        // Step 5: ACC Satpam
        if (!$presensi || $presensiStatus == 'belum_hadir') {
            $step5_status = 'waiting';
        } elseif (in_array($presensiStatus, ['menunggu_konfirmasi_masuk', 'menunggu_konfirmasi_keluar'])) {
            $step5_status = 'active';
        } else {
            $step5_status = 'completed';
        }

        // Step 6: Meminjam Lab
        if (!$presensi || in_array($presensiStatus, ['belum_hadir', 'menunggu_konfirmasi_masuk'])) {
            $step6_status = 'waiting';
        } elseif ($presensiStatus == 'didalam') {
            $step6_status = 'active';
        } elseif ($presensiStatus == 'selesai') {
            $step6_status = 'completed';
        } else {
            $step6_status = 'waiting';
        }

        // ---------------------------------------------------------
        // STATUS PEMINJAMAN ALAT
        // ---------------------------------------------------------
        $hasToolLoan = $jml_alat_pengajuan_mhs > 0;
        $toolLoanStatus = $pinjaman_alat_terakhir ? $pinjaman_alat_terakhir->status : null;
        $isToolApproved = in_array($toolLoanStatus, ['disetujui', 'sedang_dipinjam', 'selesai']);
        $isToolPending = $toolLoanStatus === 'pending_plp';
        $isToolRejected = $toolLoanStatus === 'ditolak';
        $isToolCancelled = $toolLoanStatus === 'dibatalkan';

        // Tool Step 1: Upload & Verifikasi TTD
        $tool_step1_status = $step1_status;

        // Tool Step 2: Pengajuan Alat
        if (!$hasSignature) {
            $tool_step2_status = 'waiting';
        } elseif (!$hasToolLoan) {
            $tool_step2_status = 'active';
        } else {
            $tool_step2_status = 'completed';
        }

        // Tool Step 3: Persetujuan PLP
        if (!$hasToolLoan) {
            $tool_step3_status = 'waiting';
        } elseif ($isToolPending) {
            $tool_step3_status = 'active';
        } elseif ($isToolApproved) {
            $tool_step3_status = 'completed';
        } elseif ($isToolRejected) {
            $tool_step3_status = 'rejected';
        } elseif ($isToolCancelled) {
            $tool_step3_status = 'cancelled';
        } else {
            $tool_step3_status = 'waiting';
        }

        // Tool Step 4: Ambil Alat di Lab
        if (!$hasToolLoan || $isToolPending || $isToolRejected || $isToolCancelled) {
            $tool_step4_status = 'waiting';
        } elseif ($toolLoanStatus === 'disetujui') {
            $tool_step4_status = 'active';
        } elseif (in_array($toolLoanStatus, ['sedang_dipinjam', 'selesai'])) {
            $tool_step4_status = 'completed';
        } else {
            $tool_step4_status = 'waiting';
        }

        // Tool Step 5: Pengembalian Selesai
        if (!$hasToolLoan || in_array($toolLoanStatus, ['pending_plp', 'disetujui', 'ditolak', 'dibatalkan'])) {
            $tool_step5_status = 'waiting';
        } elseif ($toolLoanStatus === 'sedang_dipinjam') {
            $tool_step5_status = 'active';
        } elseif ($toolLoanStatus === 'selesai') {
            $tool_step5_status = 'completed';
        } else {
            $tool_step5_status = 'waiting';
        }

        // Otomatis aktifkan tab alat jika ada pengajuan alat aktif dan tidak ada peminjaman lab aktif
        $preferToolTab = ($hasToolLoan && in_array($toolLoanStatus, ['pending_plp', 'disetujui', 'sedang_dipinjam']))
            && (!$hasLoan || in_array($loanStatus, ['selesai', 'ditolak', 'kadaluarsa', 'dibatalkan', 'dibatalkan_mahasiswa']));
    @endphp

    @include('pages.dashboards.partials.mahasiswa.hero')
    @include('pages.dashboards.partials.mahasiswa.quick-actions')
    @include('pages.dashboards.partials.mahasiswa.stepper')
    @include('pages.dashboards.partials.mahasiswa.stats-spotlight')
    @include('pages.dashboards.partials.mahasiswa.lab-explorer')
@endsection

@section('scripts')
    @include('pages.dashboards.partials.compact-hero-clock-script')
    @include('pages.dashboards.partials.mahasiswa.scripts')
@endsection
