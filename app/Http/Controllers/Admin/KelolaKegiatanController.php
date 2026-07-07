<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class KelolaKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kegiatan::with(['kegiatanUsers.user']);

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('dari_tanggal')) {
            $query->whereDate('tanggal', '>=', $request->dari_tanggal);
        }

        if ($request->filled('sampai_tanggal')) {
            $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
        }

        if ($request->filled('progres')) {
            if ($request->progres === 'belum_selesai') {
                $query->whereHas('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'));
            } elseif ($request->progres === 'selesai_semua') {
                $query->whereDoesntHave('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'))
                      ->whereHas('kegiatanUsers');
            }
        }

         $kegiatanList = $this->buildFilteredQuery($request)
        ->latest('tanggal')
        ->paginate(5)
        ->withQueryString();


        $kegiatanList->getCollection()->transform(function ($kegiatan) {
            $kegiatan->setRelation(
                'kegiatanUsers',
                $kegiatan->kegiatanUsers
                    ->each(fn ($ku) => $ku->setRelation('kegiatan', $kegiatan))
                    ->sortBy(fn ($ku) => $ku->completed_at !== null ? 1 : 0)
                    ->values()
            );

            return $kegiatan;
        });

        $karyawanList = User::where('role', 'karyawan')->orderBy('name')->get();

        return view('admin.kelola_kegiatan.index', compact('kegiatanList', 'karyawanList'));
    }

    public function create()
    {
        $karyawanList = User::where('role', 'karyawan')->orderBy('name')->get();

        return view('admin.kelola_kegiatan.create', compact('karyawanList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'          => 'required|string|max:255',
            'tanggal'        => 'required|date',
            'jam_mulai'      => 'required',
            'jam_selesai'    => 'required|after:jam_mulai',
            'deskripsi'      => 'nullable|string',
            'assign_type'    => 'required|in:semua,pilih',
            'karyawan_ids'   => 'required_if:assign_type,pilih|array',
            'karyawan_ids.*' => 'exists:users,id',
        ]);

        $kegiatan = Kegiatan::create([
            'judul'       => $validated['judul'],
            'tanggal'     => $validated['tanggal'],
            'jam_mulai'   => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'dibuat_oleh' => Auth::id(),
            'assign_type' => $validated['assign_type'],
        ]);

        $userIds = $validated['assign_type'] === 'semua'
            ? User::where('role', 'karyawan')->pluck('id')->all()
            : $validated['karyawan_ids'];

        if (!empty($userIds)) {
            $kegiatan->assignKe($userIds);
        }

        return redirect()
            ->route('admin.kelola_kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::with('kegiatanUsers.user')->findOrFail($id);
        $karyawanList = User::where('role', 'karyawan')->orderBy('name')->get();

        return view('admin.kelola_kegiatan.edit', compact('kegiatan', 'karyawanList'));
    }

    public function update(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $validated = $request->validate([
            'judul'         => 'required|string|max:255',
            'tanggal'       => 'required|date',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required|after:jam_mulai',
            'deskripsi'     => 'nullable|string',
        ]);

        $kegiatan->update($validated);

        return redirect()
            ->route('admin.kelola_kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kegiatan::findOrFail($id)->delete();

        return redirect()
            ->route('admin.kelola_kegiatan.index')
            ->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }

    /**
     * Assign / re-assign karyawan ke kegiatan.
     * Karyawan yang sudah completed_at TIDAK di-reset — hanya baris
     * yang benar-benar ditambah/dihapus yang disentuh.
     */
    public function assign(Request $request, $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $validated = $request->validate([
            'assign_type'    => 'required|in:semua,pilih',
            'karyawan_ids'   => 'required_if:assign_type,pilih|array',
            'karyawan_ids.*' => 'exists:users,id',
        ]);

        $newIds = $validated['assign_type'] === 'semua'
            ? User::where('role', 'karyawan')->pluck('id')
            : collect($validated['karyawan_ids'] ?? [])->map(fn ($v) => (int) $v);

        $existingIds = $kegiatan->kegiatanUsers()->pluck('user_id');

        $toAdd = $newIds->diff($existingIds)->values()->all();
        $toRemove = $existingIds->diff($newIds)->values()->all();

        if (!empty($toAdd)) {
            $kegiatan->assignKe($toAdd);
        }

        if (!empty($toRemove)) {
            $kegiatan->kegiatanUsers()->whereIn('user_id', $toRemove)->delete();
        }

        $kegiatan->update(['assign_type' => $validated['assign_type']]);

        return redirect()
            ->route('admin.kelola_kegiatan.index')
            ->with('success', 'Karyawan berhasil ditugaskan ke kegiatan.');
    }

    private function buildFilteredQuery(Request $request)
{
    $query = Kegiatan::with(['kegiatanUsers.user']);

    if ($request->filled('search')) {
        $query->where('judul', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('dari_tanggal')) {
        $query->whereDate('tanggal', '>=', $request->dari_tanggal);
    }

    if ($request->filled('sampai_tanggal')) {
        $query->whereDate('tanggal', '<=', $request->sampai_tanggal);
    }

    if ($request->filled('progres')) {
        if ($request->progres === 'belum_selesai') {
            $query->whereHas('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'));
        } elseif ($request->progres === 'selesai_semua') {
            $query->whereDoesntHave('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'))
                  ->whereHas('kegiatanUsers');
        }
    }

    return $query;
}

public function exportPdf(Request $request)
{
    $kegiatanList = $this->buildFilteredQuery($request)
        ->latest('tanggal')
        ->get();

    $pdf = Pdf::loadView('admin.kelola_kegiatan.pdf', compact('kegiatanList'));

    return $pdf->download('rekap-kegiatan-' . now()->format('Y-m-d') . '.pdf');
}

public function exportExcel(Request $request)
{
    $filters = [
        'search'         => $request->query('search'),
        'dari_tanggal'   => $request->query('dari_tanggal'),
        'sampai_tanggal' => $request->query('sampai_tanggal'),
        'progres'        => $request->query('progres'),
    ];

    return Excel::download(
        new \App\Exports\KegiatanExport($filters),
        'rekap-kegiatan-' . now()->format('Y-m-d') . '.xlsx'
    );
}
}