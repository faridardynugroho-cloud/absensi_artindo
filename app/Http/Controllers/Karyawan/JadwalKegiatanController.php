<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class JadwalKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $today  = Carbon::today()->toDateString();

        $kegiatanList = Kegiatan::whereHas('kegiatanUsers', fn ($q) => $q->where('user_id', $userId))
            ->with(['kegiatanUsers' => fn ($q) => $q->where('user_id', $userId)])
            ->orderByDesc('tanggal')
            ->get();

        $items = $kegiatanList->map(function ($k) {
            $ku = $k->kegiatanUsers->first();
            $ku->setRelation('kegiatan', $k);

            return (object) [
                'id'             => $k->id,
                'nama'           => $k->judul,
                'tanggal'        => $k->tanggal,
                'jam_mulai_raw'  => $k->jam_mulai,
                'waktu_mulai'    => \Carbon\Carbon::parse($k->jam_mulai)->format('H:i'),
                'waktu_selesai'  => \Carbon\Carbon::parse($k->jam_selesai)->format('H:i'),
                'status'         => $ku->status,
                'ketepatan'      => $ku->ketepatan,
                'deskripsi'      => $k->deskripsi,
                'sudah_absen'    => $ku->completed_at !== null,
            ];
        });

        // Urutkan per grup tanggal (hari ini: jam terdekat dulu & selesai di bawah;
        // hari lain: kronologis biasa), lalu ratakan lagi jadi satu list terurut
        // berdasarkan tanggal terbaru -> terlama, siap di-paginate.
        $itemsTerurut = $items
            ->groupBy(fn ($item) => $item->tanggal->format('Y-m-d'))
            ->sortKeysDesc()
            ->map(function ($group, $tanggal) use ($today) {
                if ($tanggal === $today) {
                    return $group->sortBy(function ($item) use ($tanggal) {
                        $sudahSelesai = $item->status === 'Selesai' ? 1 : 0;
                        $waktuMulai = Carbon::parse($tanggal . ' ' . $item->jam_mulai_raw);
                        $selisihDetik = abs(now()->diffInSeconds($waktuMulai));

                        return [$sudahSelesai, $selisihDetik];
                    })->values();
                }

                return $group->sortBy('jam_mulai_raw')->values();
            })
            ->flatten(1)
            ->values();

        // Paginate manual dari collection yang sudah terurut
        $perPage = 10;
        $page = (int) $request->get('page', 1);

        $kegiatanTerkelompok = new LengthAwarePaginator(
            $itemsTerurut->forPage($page, $perPage)->values(),
            $itemsTerurut->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('karyawan.jadwal_kegiatan', compact('kegiatanTerkelompok'));
    }

    public function selesai(Request $request, $id)
    {
        $ku = KegiatanUser::where('kegiatan_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($ku->completed_at !== null) {
            return back()->with('error', 'Kegiatan ini sudah kamu tandai selesai sebelumnya.');
        }

        $ku->selesaikan();

        return back()->with('success', 'Kegiatan berhasil ditandai selesai.');
    }
}