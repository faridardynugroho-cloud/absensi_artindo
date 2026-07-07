<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kegiatan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        $semuaUser = User::orderBy('name')->get();
        $totalKaryawan = $semuaUser->count();

        $absensiToday = Absensi::with('user')
            ->whereDate('tanggal', $today)
            ->whereIn('user_id', $semuaUser->pluck('id'))
            ->get();

        $hadirHariIni = $absensiToday->where('status', 'hadir')->count();
        $belumAbsen = $totalKaryawan - $absensiToday->pluck('user_id')->unique()->count();

        $absensiHariIniItems = $absensiToday->map(function ($absensi) {
            return (object) [
                'nama'            => $absensi->user->name,
                'jam_masuk'       => $absensi->jam_masuk,
                'jam_pulang'      => $absensi->jam_pulang,
                'jenis_pengajuan' => $absensi->jenis_pengajuan,
                'status'          => $absensi->status,
            ];
        })->values();

        // Paginate manual untuk tabel "Absensi Hari Ini"
        $absensiPage = (int) $request->get('absensi_page', 1);
        $absensiPerPage = 10;
        $absensiHariIni = new LengthAwarePaginator(
            $absensiHariIniItems->forPage($absensiPage, $absensiPerPage)->values(),
            $absensiHariIniItems->count(),
            $absensiPerPage,
            $absensiPage,
            ['path' => $request->url(), 'query' => $request->query(), 'pageName' => 'absensi_page']
        );

        $jadwalHariIniItems = Kegiatan::with('kegiatanUsers.user')
            ->whereDate('tanggal', $today)
            ->get()
            ->map(function ($kegiatan) {
                $kegiatan->setRelation(
                    'kegiatanUsers',
                    $kegiatan->kegiatanUsers
                        ->each(fn ($ku) => $ku->setRelation('kegiatan', $kegiatan))
                        ->sortBy(fn ($ku) => $ku->completed_at !== null ? 1 : 0)
                        ->values()
                );

                return $kegiatan;
            })
            ->sortBy(function ($kegiatan) use ($today) {
                $totalPeserta = $kegiatan->kegiatanUsers->count();
                $selesaiCount = $kegiatan->kegiatanUsers->whereNotNull('completed_at')->count();
                $semuaSelesai = ($totalPeserta > 0 && $selesaiCount === $totalPeserta) ? 1 : 0;

                $waktuMulai = Carbon::parse($today . ' ' . $kegiatan->jam_mulai);
                $selisihDetik = abs(now()->diffInSeconds($waktuMulai));

                return [$semuaSelesai, $selisihDetik];
            })
            ->values();

        // Paginate manual untuk tabel "Jadwal Hari Ini"
        $jadwalPage = (int) $request->get('jadwal_page', 1);
        $jadwalPerPage = 10;
        $jadwalHariIni = new LengthAwarePaginator(
            $jadwalHariIniItems->forPage($jadwalPage, $jadwalPerPage)->values(),
            $jadwalHariIniItems->count(),
            $jadwalPerPage,
            $jadwalPage,
            ['path' => $request->url(), 'query' => $request->query(), 'pageName' => 'jadwal_page']
        );

        return view('admin.dashboard_admin', compact(
            'user', 'totalKaryawan', 'hadirHariIni', 'belumAbsen', 'absensiHariIni', 'jadwalHariIni'
        ));
    }
}