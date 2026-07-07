@extends('layouts.karyawan_layout')

@push('styles')
    <style>
        /* ================= REPORT CARD (disamakan dengan Dashboard Admin) ================= */
        .report-card {
            background: #0b1424;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        .report-header {
            padding: 22px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: #0d1728;
        }

        .report-title {
            font-size: 22px;
            font-weight: 600;
            color: white;
        }

        .btn-custom {
            background: #72c8ff;
            color: #07132b;
            border: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-custom:hover {
            background: #58c3ff;
            color: #07132b;
        }

        .table-footer {
            padding: 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            color: #7f8ca8;
            font-size: 13px;
        }

        /* ================= TABLE ================= */
        .custom-table {
            --bs-table-bg: transparent;
            --bs-table-color: #fff;
            --bs-border-color: rgba(255, 255, 255, 0.08);
            background: transparent;
            color: #fff;
            margin-bottom: 0;
            width: auto;
            /* tambahan */
            min-width: 100%;
        }

        .custom-table th,
        .custom-table td {
            white-space: nowrap;
        }

        .custom-table thead th {
            background: rgba(255, 255, 255, 0.03);
            color: #9aa4bf;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .custom-table tbody td {
            border-color: rgba(255, 255, 255, 0.08);
            vertical-align: middle;
        }

        /* ================= BADGE STATUS (disamakan dengan Kelola Kegiatan / Dashboard Admin) ================= */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge-green {
            background: rgba(64, 214, 148, 0.15);
            color: #40d694;
        }

        .status-badge-orange {
            background: rgba(255, 176, 66, 0.15);
            color: #ffb042;
        }

        .status-badge-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: #a9b4c9;
        }

        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
        }

        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #07132b;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: rgba(66, 200, 255, 0.3);
            border-radius: 8px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: rgba(66, 200, 255, 0.5);
        }

        /* ================= BADGE PENGERJAAN & KETEPATAN ================= */
        .badge-hadir {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-tepat-waktu {
            background: rgba(64, 214, 148, 0.15);
            color: #40d694;
            border: 1px solid rgba(64, 214, 148, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-terlambat {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }
    </style>
@endpush

@section('page')
    @php
        $greetingText = match ($statusHariIni) {
            'hadir' => '✅ Sudah Absen Masuk',
            'sakit' => '🤒 Anda Sedang Sakit, Semoga Lekas Sembuh!',
            'izin' => '📄 Anda Sedang Izin Hari Ini',
            'pending' => '⏳ Pengajuan Menunggu Persetujuan',
            'alpha' => '⚠️ Tidak Absen Hari Ini',
            default => '❌ Belum Absen',
        };
    @endphp

    <div class="title mb-0 fw-semibold">Dashboard</div>

    <div class="container-fluid p-4">

        {{-- Greeting --}}
        <div class="greeting-card d-flex justify-content-between mb-4">
            <div class="greeting-title">Halo, {{ $user->name }} 👋</div>
            <div class="greeting-meta d-flex justify-content-end align-items-center gap-3">
                <div>Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</div>
                <div>Jam&nbsp;&nbsp;&nbsp;&nbsp;: {{ \Carbon\Carbon::now()->format('H:i') }}</div>
            </div>
        </div>

        {{-- Status Absensi --}}
        <div class="d-flex gap-3 mb-4">
            <div class="status-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="status-label">Status Absensi</div>
                    <div class="status-value">{{ $greetingText }}</div>
                </div>
                @if (!$sudahAbsenHariIni)
                    <form action="{{ route('karyawan.absensi.index') }}" method="GET" class="">
                        @csrf
                        <input type="hidden" name="jenis" value="hadir">
                        <button type="submit" class="btn-absen">Pergi Absen</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Riwayat Kehadiran Bulan Ini --}}
        <h5 class="mt-4 mb-3">Riwayat Kehadiran Bulan Ini</h5>
        <div class="d-flex gap-3 mb-4">
            <div class="status-card">
                <div class="status-label">Hadir</div>
                <div class="status-value">{{ $hadir }}</div>
            </div>
            <div class="status-card">
                <div class="status-label">Tidak Hadir</div>
                <div class="status-value">{{ $tidakHadir }}</div>
            </div>
        </div>

        {{-- ================= JADWAL HARI INI (disamakan dengan Dashboard Admin) ================= --}}
        <div class="report-card mb-4">

            <div class="report-header d-flex justify-content-between align-items-center">
                <div class="report-title">Jadwal Hari Ini</div>
                <a href="{{ route('karyawan.jadwal_kegiatan.index') }}" class="btn btn-custom">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>NAMA KEGIATAN</th>
                            <th style="width: 140px;">WAKTU</th>
                            <th>STATUS</th>
                            <th>PENGERJAAN</th>
                            <th class="text-end">KETEPATAN WAKTU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalHariIni as $jadwal)
                            @php
                                $badgeStatus = match ($jadwal->status) {
                                    'Selesai' => 'status-badge-green',
                                    'Berjalan' => 'status-badge-orange',
                                    default => 'status-badge-secondary', // Belum Mulai
                                };
                                $ketepatanClass = match (true) {
                                    $jadwal->ketepatan === null => 'text-secondary',
                                    $jadwal->ketepatan === 'Tepat Waktu' => 'badge-tepat-waktu',
                                    default => 'badge-terlambat',
                                };
                            @endphp
                            <tr>
                                <td>{{ $jadwal->judul }}</td>
                                <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                                <td>
                                    <span class="status-badge {{ $badgeStatus }}">{{ $jadwal->status }}</span>
                                </td>
                                <td>
                                    @if ($jadwal->sudah_absen)
                                        <span class="badge-hadir"><i class="bi bi-check-circle me-1"></i>Sudah
                                            Dikerjakan</span>
                                    @else
                                        <span class="text-secondary">Belum Dikerjakan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <span class="{{ $ketepatanClass }}">{{ $jadwal->ketepatan ?? '-' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    Tidak ada jadwal hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span>Menampilkan jadwal untuk hari ini</span>
            </div>

        </div>

    </div>
@endsection
