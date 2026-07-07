<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Absensi</title>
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
    <h2>Rekap Absensi</h2>
    <div class="meta">Dicetak pada {{ now()->format('d M Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Jenis Pengajuan</th>
                <th>Alasan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($absensiList as $absensi)
                <tr>
                    <td>{{ $absensi->user->name }}</td>
                    <td>{{ $absensi->tanggal->format('d M Y') }}</td>
                    <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                    <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                    <td>{{ $absensi->jenis_pengajuan ? ucfirst($absensi->jenis_pengajuan) : '-' }}</td>
                    <td>{{ $absensi->alasan ?? '-' }}</td>
                    <td>{{ ucfirst($absensi->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>