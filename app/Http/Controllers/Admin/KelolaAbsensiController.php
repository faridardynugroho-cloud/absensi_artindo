<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class KelolaAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'dari_tanggal' => $request->query('dari_tanggal'),
            'sampai_tanggal' => $request->query('sampai_tanggal'),
            'user_id' => $request->query('user_id'),
            'status' => $request->query('status'),
        ];

        if ($filters['status'] === 'belum_absen') {
            $absensiList = $this->buildBelumAbsenList($filters);
        } else {
            $absensiList = Absensi::with('user')
                ->filter($filters)
                ->latest('tanggal')
                ->paginate(10)
                ->withQueryString();
        }

        $karyawanList = User::orderBy('name')->get();

        return view('admin.kelola_absensi.index', compact('absensiList', 'karyawanList', 'filters'));
    }

    private function buildBelumAbsenList(array $filters): LengthAwarePaginator
    {
        $start = $filters['dari_tanggal'] ? Carbon::parse($filters['dari_tanggal']) : Carbon::today();
        $end = $filters['sampai_tanggal'] ? Carbon::parse($filters['sampai_tanggal']) : Carbon::today();

        $karyawanList = User::when($filters['user_id'] ?? null, fn($q, $v) => $q->where('id', $v))
            ->orderBy('name')
            ->get();

        // semua absensi yang sudah ada di range tanggal ini, di-index by "user_id_tanggal"
        $existing = Absensi::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn($a) => $a->user_id . '_' . $a->tanggal->toDateString());

        $rows = collect();
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            foreach ($karyawanList as $karyawan) {
                $key = $karyawan->id . '_' . $date->toDateString();

                if (! isset($existing[$key])) {
                    $rows->push((object) [
                        'id' => null,
                        'user' => $karyawan,
                        'tanggal' => $date->copy(),
                        'jam_masuk' => null,
                        'jam_pulang' => null,
                        'jenis_pengajuan' => null,
                        'alasan' => null,
                        'status' => 'belum_absen',
                    ]);
                }
            }
        }

        $rows = $rows->sortByDesc('tanggal')->values();
        $page = (int) request()->get('page', 1);
        $perPage = 10;

        return new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    }

    /**
     * GET /admin/kelola-absensi/{absensi}
     */
    public function detail(Absensi $absensi)
    {
        $absensi->load(['user', 'admin']);

        return view('admin.kelola_absensi.detail', compact('absensi'));
    }

    /**
     * GET /admin/kelola-absensi/export/pdf
     */
    public function exportPdf(Request $request)
    {
        $filters = [
            'dari_tanggal' => $request->query('dari_tanggal'),
            'sampai_tanggal' => $request->query('sampai_tanggal'),
            'user_id' => $request->query('user_id'),
            'status' => $request->query('status'),
        ];

        $absensiList = Absensi::with('user')
            ->filter($filters)
            ->latest('tanggal')
            ->get();

        $pdf = Pdf::loadView('admin.kelola_absensi.pdf', compact('absensiList'));

        return $pdf->download('rekap-absensi-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * POST /admin/kelola-absensi/{absensi}/approve
     */
    public function approve(Absensi $absensi)
    {
        if ($absensi->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menyetujui pengajuan izin/sakit milik Anda sendiri. Minta admin lain untuk menyetujuinya.');
        }

        $absensi->approve(Auth::id());

        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Absensi $absensi)
    {
        if ($absensi->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa menolak pengajuan izin/sakit milik Anda sendiri. Minta admin lain untuk menolaknya.');
        }

        $absensi->delete(); // reset total, bukan set status "ditolak"

        return back()->with('success', 'Pengajuan ditolak. Karyawan dapat mengajukan absensi baru untuk tanggal tersebut.');
    }
    /**
     * GET /admin/kelola-absensi/export/excel
     */
    public function exportExcel(Request $request)
    {
        $filters = [
            'dari_tanggal' => $request->query('dari_tanggal'),
            'sampai_tanggal' => $request->query('sampai_tanggal'),
            'user_id' => $request->query('user_id'),
            'status' => $request->query('status'),
        ];

        return Excel::download(
            new \App\Exports\AbsensiExport($filters),
            'rekap-absensi-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
