<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;
    const JAM_MASUK_TETAP = '08:00:00';
    const JAM_PULANG_TETAP = '17:00:00';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'jenis_pengajuan',
        'alasan',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'approved_at' => 'datetime',
        ];
    }

    // ================= Relasi =================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ================= Helper flow =================

    /**
     * Karyawan absen masuk -> status langsung "hadir".
     * Jam masuk & pulang FIXED (08:00 & 17:00), bukan dari waktu klik.
     */
    public static function absenMasuk(int $userId): self
    {
        return static::create([
            'user_id' => $userId,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => self::JAM_MASUK_TETAP,
            'jam_pulang' => self::JAM_PULANG_TETAP,
            'status' => 'hadir',
        ]);
    }

    /**
     * Karyawan ajukan izin/sakit -> status "pending" menunggu admin.
     */
    public static function ajukanPengajuan(int $userId, string $jenis, string $alasan): self
    {
        return static::create([
            'user_id' => $userId,
            'tanggal' => now()->toDateString(),
            'status' => 'pending',
            'jenis_pengajuan' => $jenis, // izin | sakit
            'alasan' => $alasan,
        ]);
    }

    /**
     * Admin approve pengajuan -> status berubah jadi jenis_pengajuan-nya
     * (izin atau sakit).
     */
    public function approve(int $adminId): void
    {
        $this->update([
            'status' => $this->jenis_pengajuan, // izin | sakit
            'approved_by' => $adminId,
            'approved_at' => now(),
        ]);
    }

    /**
     * Admin reject pengajuan -> status "ditolak".
     */
    public function reject(int $adminId): void
    {
        $this->update([
            'status' => 'ditolak',
            'approved_by' => $adminId,
            'approved_at' => now(),
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    // ================= Query Scope untuk halaman Kelola Absensi =================

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['dari_tanggal'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($filters['sampai_tanggal'] ?? null, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->when($filters['user_id'] ?? null, fn ($q, $v) => $q->where('user_id', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v));
    }
}