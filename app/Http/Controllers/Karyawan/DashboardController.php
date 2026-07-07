<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kegiatan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user   = Auth::user();
        $userId = $user->id;
        $today  = Carbon::today();

        // ============ Status Absensi Hari Ini ============
        $absensiHariIni = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        $statusHariIni     = $absensiHariIni->status ?? null;
        $sudahAbsenHariIni = $absensiHariIni !== null;

        // ============ Ringkasan Bulan Ini ============
        $absensiBulanIni = Absensi::where('user_id', $userId)
            ->whereBetween('tanggal', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ])
            ->get();

        $hadir      = $absensiBulanIni->where('status', 'hadir')->count();
        $tidakHadir = $absensiBulanIni->whereIn('status', ['sakit', 'izin', 'alpha'])->count();

        // ============ Jadwal Hari Ini ============
        $kegiatanHariIni = Kegiatan::whereHas('kegiatanUsers', fn ($q) => $q->where('user_id', $userId))
            ->with(['kegiatanUsers' => fn ($q) => $q->where('user_id', $userId)])
            ->whereDate('tanggal', $today)
            ->get();

        $jadwalHariIni = $kegiatanHariIni->map(function ($k) {
            $ku = $k->kegiatanUsers->first();
            $ku->setRelation('kegiatan', $k);

            return (object) [
                'id'             => $k->id,
                'jam_mulai'      => \Carbon\Carbon::parse($k->jam_mulai)->format('H:i'),
                'jam_selesai'    => \Carbon\Carbon::parse($k->jam_selesai)->format('H:i'),
                'jam_mulai_raw'  => $k->jam_mulai,
                'judul'          => $k->judul,
                'status'         => $ku->status,
                'ketepatan'      => $ku->ketepatan,
                'sudah_absen'    => $ku->completed_at !== null,
            ];
        })->sortBy(function ($item) use ($today) {
            $sudahSelesai = $item->status === 'Selesai' ? 1 : 0;
            $waktuMulai   = Carbon::parse($today->toDateString() . ' ' . $item->jam_mulai_raw);
            $selisihDetik = abs(now()->diffInSeconds($waktuMulai));

            return [$sudahSelesai, $selisihDetik];
        })->values();

        return view('karyawan.dashboard_karyawan', compact(
            'user',
            'sudahAbsenHariIni',
            'statusHariIni',
            'hadir',
            'tidakHadir',
            'jadwalHariIni'
        ));
    }
}