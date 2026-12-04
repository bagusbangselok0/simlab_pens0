<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanAlat extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_alats';

    protected $fillable = [
        'kode_peminjaman',
        'mahasiswa_id',
        'lab_id',
        'plp_id',
        'keperluan',
        'waktu_pinjam',
        'rencana_kembali',
        'waktu_kembali',
        'status',
        'catatan_penolakan',
        'alasan_batal',
        'ttd_mahasiswa_file',
        'ttd_plp_file',
        'tgl_ttd_plp',
        'kondisi_kembali_catatan',
    ];

    protected $casts = [
        'waktu_pinjam' => 'datetime',
        'rencana_kembali' => 'datetime',
        'waktu_kembali' => 'datetime',
        'tgl_ttd_plp' => 'datetime',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function lab()
    {
        return $this->belongsTo(Lab::class, 'lab_id');
    }

    public function plp()
    {
        return $this->belongsTo(User::class, 'plp_id');
    }

    public function details()
    {
        return $this->hasMany(PeminjamanAlatDetail::class, 'peminjaman_alat_id');
    }

    public function getFullNameAttribute()
    {
        return $this->gelar_depan . ' ' . $this->nama_asli . ', ' . $this->gelar_belakang;
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending_plp' => '<span class="badge rounded-pill bg-warning text-dark px-3 py-2 fw-semibold"><i class="bi bi-hourglass-split me-1"></i>Menunggu PLP</span>',
            'disetujui' => '<span class="badge rounded-pill bg-success px-3 py-2 fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Disetujui</span>',
            'ditolak' => '<span class="badge rounded-pill bg-danger px-3 py-2 fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>Ditolak</span>',
            'sedang_dipinjam' => '<span class="badge rounded-pill bg-primary px-3 py-2 fw-semibold"><i class="bi bi-tools me-1"></i>Sedang Dipinjam</span>',
            'selesai' => '<span class="badge rounded-pill bg-info text-dark px-3 py-2 fw-semibold"><i class="bi bi-patch-check-fill me-1"></i>Selesai / Dikembalikan</span>',
            'dibatalkan' => '<span class="badge rounded-pill bg-secondary px-3 py-2 fw-semibold"><i class="bi bi-slash-circle me-1"></i>Dibatalkan</span>',
            default => '<span class="badge rounded-pill bg-secondary px-3 py-2 fw-semibold">' . e(ucfirst((string) $this->status)) . '</span>',
        };
    }
}
