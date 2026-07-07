<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    const JAM_BATAS_ABSEN = '17:00';

    public function index()
    {
        $userId = Auth::id();
        $today = Carbon::today();
        $batasAbsen = $today->copy()->setTimeFromTimeString(self::JAM_BATAS_ABSEN);
        $sudahLewatJamKerja = now()->greaterThan($batasAbsen);

        $absensiHariIni = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', $today)
            ->first();

        // Kalau sudah lewat jam kerja dan belum ada row sama sekali,
        // insert row "alpha" beneran ke DB saat itu juga (bukan cuma tampilan).
        if (!$absensiHariIni && $sudahLewatJamKerja) {
            $absensiHariIni = Absensi::create([
                'user_id' => $userId,
                'tanggal' => $today->toDateString(),
                'status'  => 'alpha',
            ]);
        }

        $sudahAbsenHariIni = $absensiHariIni !== null;
        $bisaAbsen = !$sudahAbsenHariIni && !$sudahLewatJamKerja;
        $statusHariIni = $absensiHariIni->status ?? null;
        $jenisPengajuanHariIni = $absensiHariIni->jenis_pengajuan ?? null;


        // ============ Ringkasan Bulan Ini ============
        $absensiBulanIni = Absensi::where('user_id', $userId)
            ->whereBetween('tanggal', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ])
            ->get();

        $ringkasanBulanIni = [
            'hadir' => $absensiBulanIni->where('status', 'hadir')->count(),
            'sakit' => $absensiBulanIni->where('status', 'sakit')->count(),
            'izin'  => $absensiBulanIni->where('status', 'izin')->count(),
            'alpha' => $absensiBulanIni->where('status', 'alpha')->count(),
        ];

        // ============ Riwayat Absensi (murni dari DB) ============
        $riwayatAbsensi = Absensi::where('user_id', $userId)
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        $riwayatAbsensi->getCollection()->transform(function ($item) use ($today) {
            $item->is_today = $item->tanggal->isSameDay($today);
            return $item;
        });

        // Placeholder HANYA dipakai kalau memang belum ada row sama sekali
        // (masih dalam jam kerja, status betul-betul belum ditentukan).
        // Begitu lewat jam kerja, row alpha di atas sudah beneran ada di DB
        // dan otomatis muncul lewat query paginate di atas — gak perlu placeholder lagi.
        if (!$sudahAbsenHariIni && $riwayatAbsensi->currentPage() === 1) {
            $placeholder = (object) [
                'id'          => null,
                'tanggal'     => $today->copy(),
                'jam_masuk'   => null,
                'jam_pulang'  => null,
                'status'      => null,
                'jenis_pengajuan'  => null,
                'alasan'      => null,
                'is_today'    => true,
            ];

            $riwayatAbsensi->setCollection(
                $riwayatAbsensi->getCollection()->prepend($placeholder)
            );
        }

        return view('karyawan.absensi', compact(
            'sudahAbsenHariIni',
            'statusHariIni',
            'jenisPengajuanHariIni',
            'ringkasanBulanIni',
            'riwayatAbsensi',
            'bisaAbsen',
            'sudahLewatJamKerja'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'  => 'required|in:hadir,sakit,izin',
            'alasan' => 'required_if:jenis,sakit,izin|nullable|string|max:500',
        ]);

        $userId = Auth::id();
        $batasAbsen = Carbon::today()->setTimeFromTimeString(self::JAM_BATAS_ABSEN);

        if (now()->greaterThan($batasAbsen)) {
            return back()->with('error', 'Waktu absen hari ini sudah berakhir (lewat jam 17:00).');
        }

        $sudahAda = Absensi::where('user_id', $userId)
            ->whereDate('tanggal', now())
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Kamu sudah melakukan absensi hari ini.');
        }

        if ($validated['jenis'] === 'hadir') {
            Absensi::absenMasuk($userId);
            $pesan = 'Absen hadir berhasil dicatat.';
        } else {
            Absensi::ajukanPengajuan($userId, $validated['jenis'], $validated['alasan']);
            $pesan = 'Pengajuan berhasil dikirim, menunggu persetujuan admin.';
        }

        return back()->with('success', $pesan);
    }
}
