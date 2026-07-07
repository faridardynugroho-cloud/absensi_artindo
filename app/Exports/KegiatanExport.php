<?php

namespace App\Exports;

use App\Models\Kegiatan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KegiatanExport implements FromCollection, WithHeadings, WithMapping
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Kegiatan::with(['kegiatanUsers.user']);

        if (!empty($this->filters['search'])) {
            $query->where('judul', 'like', '%' . $this->filters['search'] . '%');
        }

        if (!empty($this->filters['dari_tanggal'])) {
            $query->whereDate('tanggal', '>=', $this->filters['dari_tanggal']);
        }

        if (!empty($this->filters['sampai_tanggal'])) {
            $query->whereDate('tanggal', '<=', $this->filters['sampai_tanggal']);
        }

        if (!empty($this->filters['progres'])) {
            if ($this->filters['progres'] === 'belum_selesai') {
                $query->whereHas('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'));
            } elseif ($this->filters['progres'] === 'selesai_semua') {
                $query->whereDoesntHave('kegiatanUsers', fn ($q) => $q->whereNull('completed_at'))
                      ->whereHas('kegiatanUsers');
            }
        }

        return $query->latest('tanggal')->get();
    }

    public function headings(): array
    {
        return ['Nama Kegiatan', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Progres', 'Karyawan'];
    }

    public function map($kegiatan): array
    {
        $total = $kegiatan->kegiatanUsers->count();
        $selesai = $kegiatan->kegiatanUsers->whereNotNull('completed_at')->count();

        $karyawan = $kegiatan->assign_type === 'semua' && $total > 0
            ? "Semua Karyawan ({$total} orang)"
            : ($kegiatan->kegiatanUsers->pluck('user.name')->implode(', ') ?: '-');

        return [
            $kegiatan->judul,
            $kegiatan->tanggal->format('d-m-Y'),
            \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i'),
            \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i'),
            $total > 0 ? "$selesai/$total Selesai" : 'Belum ditugaskan',
            $karyawan,
        ];
    }
}