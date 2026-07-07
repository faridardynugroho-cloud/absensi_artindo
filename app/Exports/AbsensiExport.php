<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AbsensiExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected array $filters = [])
    {
    }

    public function collection()
    {
        return Absensi::with('user')
            ->filter($this->filters)
            ->latest('tanggal')
            ->get();
    }

    public function headings(): array
    {
        return ['Nama', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Jenis Pengajuan', 'Alasan', 'Status'];
    }

    public function map($absensi): array
    {
        return [
            $absensi->user->name,
            $absensi->tanggal->format('d M Y'),
            $absensi->jam_masuk ?? '-',
            $absensi->jam_pulang ?? '-',
            $absensi->jenis_pengajuan ? ucfirst($absensi->jenis_pengajuan) : '-',
            $absensi->alasan ?? '-',
            ucfirst($absensi->status),
        ];
    }
}