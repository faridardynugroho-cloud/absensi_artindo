@extends('layouts.admin_layout')

@section('title', 'Dashboard Admin')

@section('page')

    @php
        $badgeMap = [
            'hadir' => 'badge-hadir',
            'sakit' => 'badge-sakit',
            'izin' => 'badge-izin',
            'alpha' => 'badge-alpha',
            'pending' => 'badge-pending',
            'ditolak' => 'badge-ditolak',
        ];
    @endphp

    <div class="topbar mb-2">

        <h1 class="mb-4 text-info fw-semibold">Dashboard</h1>
    </div>

    <h2 class="mb-4">Selamat Datang, {{ $user->name }}</h2>

    {{-- ================= 3 STAT CARDS ================= --}}
    <div class="d-flex gap-3 mb-4">

        <div class="stat-card">
            <div class="stat-icon stat-icon-blue">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $totalKaryawan ?? 32 }}</div>
                <div class="stat-label">Karyawan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $hadirHariIni ?? 28 }}</div>
                <div class="stat-label">Hadir Hari Ini</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon stat-icon-orange">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $belumAbsen ?? 4 }}</div>
                <div class="stat-label">Belum Absen</div>
            </div>
        </div>

    </div>


    {{-- ================= ABSENSI HARI INI ================= --}}
    <div class="report-card mb-4">

        <div class="report-header d-flex justify-content-between align-items-center">
            <div class="report-title">Absensi Hari Ini</div>
            <a href="{{ route('admin.kelola_absensi.index') }}" class="btn btn-custom">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Nama Karyawan</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Jenis Pengajuan</th>
                        <th class="text-end">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensiHariIni as $absensi)
                        @php
                            $badgeClass = $badgeMap[$absensi->status] ?? null;
                            $statusLabel =
                                $absensi->status === 'belum_absen' ? 'Belum Absen' : ucfirst($absensi->status);
                        @endphp
                        <tr>
                            <td>{{ $absensi->nama }}</td>
                            <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                            <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                            <td>{{ $absensi->jenis_pengajuan ? ucfirst($absensi->jenis_pengajuan) : '-' }}</td>
                            <td>
                                @if ($badgeClass)
                                    <span class="{{ $badgeClass }}">{{ $statusLabel }}</span>
                                @else
                                    <span class="text-secondary">{{ $statusLabel }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div>
                Menampilkan {{ $absensiHariIni->firstItem() ?? 0 }} - {{ $absensiHariIni->lastItem() ?? 0 }}
                dari {{ $absensiHariIni->total() }} data
            </div>
            <div class="pagination-custom">
                {{ $absensiHariIni->onEachSide(1)->links() }}
            </div>
        </div>

    </div>

    {{-- ================= JADWAL HARI INI ================= --}}
    <div class="report-card mb-4">

        <div class="report-header d-flex justify-content-between align-items-center">
            <div class="report-title">Jadwal Hari Ini</div>
            <a href="{{ route('admin.kelola_kegiatan.index') }}" class="btn btn-custom">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table custom-table">
                <thead>
                    <tr>
                        <th>Nama Kegiatan</th>
                        <th>Waktu</th>
                        <th>Progres</th>
                        <th>Karyawan</th>
                        <th>Status</th>
                        <th class="text-end">Ketepatan Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalHariIni as $kegiatan)
                        @php
                            $totalPeserta = $kegiatan->kegiatanUsers->count();
                            $selesaiCount = $kegiatan->kegiatanUsers->whereNotNull('completed_at')->count();

                            $tampil = $kegiatan->kegiatanUsers->take(3);
                            $sisa = $kegiatan->kegiatanUsers->count() - $tampil->count();
                        @endphp
                        <tr>
                            <td>{{ $kegiatan->judul }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }}
                                -
                                {{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}
                            </td>
                            <td>
                                @if ($totalPeserta === 0)
                                    <span class="text-secondary">Belum ditugaskan</span>
                                @else
                                    <span
                                        class="badge rounded-pill bg-primary-subtle text-info border border-info px-3 py-2">
                                        {{ $selesaiCount }}/{{ $totalPeserta }} Selesai
                                    </span>
                                @endif
                            </td>

                            {{-- KOLOM KARYAWAN --}}
                            <td>
                                @forelse ($tampil as $ku)
                                    <div class="mb-1">
                                        <span class="text-white">{{ $ku->user->name }}</span>
                                    </div>
                                @empty
                                    <span class="text-secondary">Belum ada</span>
                                @endforelse

                                @if ($sisa > 0)
                                    <div class="text-secondary small mt-1">
                                        +{{ $sisa }} lainnya
                                    </div>
                                @endif
                            </td>

                            {{-- KOLOM STATUS --}}
                            <td>
                                @forelse ($tampil as $ku)
                                    @php
                                        $badgeClass = match ($ku->status) {
                                            'Selesai' => 'status-badge-green',
                                            'Berjalan' => 'status-badge-orange',
                                            default => 'status-badge-secondary',
                                        };
                                    @endphp
                                    <div class="mb-1">
                                        <span class="status-badge {{ $badgeClass }}">{{ $ku->status }}</span>
                                    </div>
                                @empty
                                    <span class="text-secondary">-</span>
                                @endforelse
                            </td>

                            {{-- KOLOM KETEPATAN WAKTU --}}
                            <td class="text-end">
                                @forelse ($tampil as $ku)
                                    @php
                                        $ketepatanClass = match (true) {
                                            $ku->ketepatan === null => 'text-secondary',
                                            $ku->ketepatan === 'Tepat Waktu' => 'badge-tepat-waktu',
                                            default => 'badge-terlambat',
                                        };
                                    @endphp
                                    <div class="mb-1">
                                        <span class="{{ $ketepatanClass }}">{{ $ku->ketepatan ?? '-' }}</span>
                                    </div>
                                @empty
                                    <span class="text-secondary">-</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Tidak ada jadwal kegiatan hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div>
                Menampilkan {{ $jadwalHariIni->firstItem() ?? 0 }} - {{ $jadwalHariIni->lastItem() ?? 0 }}
                dari {{ $jadwalHariIni->total() }} data
            </div>
            <div class="pagination-custom">
                {{ $jadwalHariIni->onEachSide(1)->links() }}
            </div>
        </div>

    </div>

@endsection
@push('styles')
    <style>
        .status-badge-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: #a9b4c9;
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

        /* ================= PAGINATION ================= */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-custom {
            display: flex;
            gap: 6px;
        }

        .pagination-custom a,
        .pagination-custom span {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #9aa4bf;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .pagination-custom a:hover {
            border-color: rgba(66, 200, 255, 0.4);
            color: #fff;
        }

        .pagination-custom .active span {
            background: rgba(66, 200, 255, 0.15);
            border-color: #42c8ff;
            color: #42c8ff;
            font-weight: 600;
        }

        .table-responsive {
            overflow-x: auto;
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

        .custom-table {
            width: auto;
            min-width: 100%;
        }

        .custom-table th,
        .custom-table td {
            white-space: nowrap;
        }

        .badge-hadir {
            background: rgba(46, 204, 113, 0.15);
            color: #2ecc71;
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-sakit {
            background: rgba(243, 156, 18, 0.15);
            color: #f39c12;
            border: 1px solid rgba(243, 156, 18, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-izin {
            background: rgba(66, 200, 255, 0.15);
            color: #42c8ff;
            border: 1px solid rgba(66, 200, 255, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-alpha {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-pending {
            background: rgba(154, 164, 191, 0.15);
            color: #9aa4bf;
            border: 1px solid rgba(154, 164, 191, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }

        .badge-ditolak {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
        }
    </style>
@endpush
