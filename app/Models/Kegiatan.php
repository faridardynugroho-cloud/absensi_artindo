<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'dibuat_oleh',
        'assign_type',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    // ================= Relasi =================

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function kegiatanUsers(): HasMany
    {
        return $this->hasMany(KegiatanUser::class);
    }

    // ================= Helper =================

    /**
     * Datetime gabungan tanggal + jam_mulai, dipakai untuk menentukan
     * apakah kegiatan sudah "Berjalan" atau belum.
     */
    public function getWaktuMulaiAttribute(): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_mulai);
    }

    /**
     * Datetime gabungan tanggal + jam_selesai, dipakai sebagai deadline
     * untuk perhitungan ketepatan waktu.
     */
    public function getWaktuSelesaiAttribute(): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse($this->tanggal->format('Y-m-d') . ' ' . $this->jam_selesai);
    }

    /**
     * Bantu proses "Buat Kegiatan" -> assign ke semua karyawan
     * atau ke user_ids tertentu, insert ke kegiatan_users.
     */
    public function assignKe(array $userIds): void
    {
        $rows = collect($userIds)->map(fn ($userId) => [
            'kegiatan_id' => $this->id,
            'user_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        KegiatanUser::insert($rows);
    }
}