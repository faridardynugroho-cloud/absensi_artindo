<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KegiatanUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'user_id',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    // ================= Relasi =================

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ================= Status (tidak disimpan di DB) =================

    /**
     * Status kegiatan untuk baris ini:
     * - "Selesai"      jika completed_at != null
     * - "Belum Mulai"  jika sekarang belum sampai jam_mulai kegiatan
     * - "Berjalan"     jika sudah lewat jam_mulai tapi belum completed_at
     */
    public function getStatusAttribute(): string
    {
        if ($this->completed_at !== null) {
            return 'Selesai';
        }

        if (now()->lt($this->kegiatan->waktu_mulai)) {
            return 'Belum Mulai';
        }

        return 'Berjalan';
    }

    /**
     * Ketepatan waktu, hanya relevan jika status == Selesai.
     * Dibandingkan terhadap jam_selesai (deadline) kegiatan.
     *
     * Return null jika belum selesai.
     */
    public function getKetepatanAttribute(): ?string
    {
        if ($this->completed_at === null) {
            return null;
        }

        $deadline = $this->kegiatan->waktu_selesai;

        if ($this->completed_at->lte($deadline)) {
            return 'Tepat Waktu';
        }

        $diff = $deadline->diff($this->completed_at);
        $jam = $diff->h + ($diff->days * 24);
        $menit = $diff->i;

        $bagian = [];
        if ($jam > 0) {
            $bagian[] = "{$jam} jam";
        }
        if ($menit > 0) {
            $bagian[] = "{$menit} menit";
        }

        $durasi = implode(' ', $bagian) ?: '0 menit';

        return "Terlambat {$durasi}";
    }

    /**
     * Tombol "Selesaikan" di dashboard karyawan.
     */
    public function selesaikan(): void
    {
        $this->update(['completed_at' => Carbon::now()]);
    }
}