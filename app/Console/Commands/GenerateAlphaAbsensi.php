<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Console\Command;

class GenerateAlphaAbsensi extends Command
{
    protected $signature = 'absensi:generate-alpha';

    protected $description = 'Insert status alpha untuk semua user (admin & karyawan) yang belum punya absensi hari ini';

    public function handle(): int
    {
        $tanggal = now()->toDateString();

        $userIdsSudahAbsen = Absensi::where('tanggal', $tanggal)
            ->pluck('user_id');

        // Sekarang semua role (admin + karyawan) ikut dicek, bukan cuma karyawan
        $userIdsBelumAbsen = User::whereNotIn('id', $userIdsSudahAbsen)
            ->pluck('id');

        $rows = $userIdsBelumAbsen->map(fn ($userId) => [
            'user_id' => $userId,
            'tanggal' => $tanggal,
            'status' => 'alpha',
            'created_at' => now(),
            'updated_at' => now(),
        ])->all();

        if (! empty($rows)) {
            Absensi::insert($rows);
        }

        $this->info(count($rows) . ' user di-set alpha untuk tanggal ' . $tanggal);

        return self::SUCCESS;
    }
}