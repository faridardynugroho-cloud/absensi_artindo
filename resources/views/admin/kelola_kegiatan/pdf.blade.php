<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Kegiatan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        h2 { margin-bottom: 4px; }
        .meta { color: #555; margin-bottom: 16px; }
    </style>
</head>
<body>
    <h2>Rekap Kegiatan</h2>
    <div class="meta">Dicetak pada {{ now()->format('d M Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Nama Kegiatan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Progres</th>
                <th>Karyawan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kegiatanList as $kegiatan)
                @php
                    $total = $kegiatan->kegiatanUsers->count();
                    $selesai = $kegiatan->kegiatanUsers->whereNotNull('completed_at')->count();
                @endphp
                <tr>
                    <td>{{ $kegiatan->judul }}</td>
                    <td>{{ $kegiatan->tanggal->format('d M Y') }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }}
                        - {{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}
                    </td>
                    <td>{{ $total > 0 ? "$selesai/$total Selesai" : 'Belum ditugaskan' }}</td>
                    <td>
                        @if ($kegiatan->assign_type === 'semua' && $total > 0)
                            Semua Karyawan ({{ $total }} orang)
                        @else
                            {{ $kegiatan->kegiatanUsers->pluck('user.name')->implode(', ') ?: '-' }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>