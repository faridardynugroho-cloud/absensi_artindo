@extends('layouts.admin_layout')

@section('title', 'Detail Absensi')

@section('page')
    <div class="report-card">

        <!-- TOP HEADER -->
        <div class="report-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0 text-info fw-semibold">
                Detail Absensi
            </h4>
        </div>

        <!-- CONTENT -->
        <div class="p-4">

            <!-- TITLE + BACK BUTTON -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="report-title mb-0">
                    Detail Kehadiran
                </h1>

                <a href="{{ route('admin.kelola_absensi.index') }}" class="btn btn-download">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali
                </a>
            </div>

            <!-- DETAIL CARD -->
            <div class="detail-box p-4 mb-4">

                <div class="row">

                    <!-- Kiri: Info Karyawan -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Nama Karyawan</h6>
                        <p class="detail-value">{{ $absensi->user->name }}</p>

                        <h6 class="detail-label">Jabatan</h6>
                        <p class="detail-value">{{ $absensi->user->jabatan ?? '-' }}</p>

                        <h6 class="detail-label">Tanggal</h6>
                        <p class="detail-value">{{ $absensi->tanggal->format('d M Y') }}</p>
                    </div>

                    <!-- Kanan: Info Kehadiran -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Jam Masuk</h6>
                        <p class="detail-value">{{ $absensi->jam_masuk ?? '-' }}</p>

                        <h6 class="detail-label">Jam Pulang</h6>
                        <p class="detail-value">{{ $absensi->jam_pulang ?? '-' }}</p>

                        <h6 class="detail-label">Status</h6>
                        <p class="detail-value">
                            @php
                                $badgeClass = match ($absensi->status) {
                                    'hadir' => 'status-badge-green',
                                    'izin', 'pending' => 'status-badge-orange',
                                    default => 'status-badge-red', // sakit, alpha, ditolak
                                };
                            @endphp
                            <span class="status-badge {{ $badgeClass }}">
                                {{ ucfirst($absensi->status) }}
                            </span>
                        </p>
                    </div>

                </div>

                <hr class="detail-divider my-3">

                <div class="row">

                    <!-- Jenis Pengajuan -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Jenis Pengajuan</h6>
                        <p class="detail-value">
                            {{ $absensi->jenis_pengajuan ? ucfirst($absensi->jenis_pengajuan) : '-' }}
                        </p>
                    </div>

                    <!-- Alasan -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Alasan</h6>
                        <p class="detail-value">{{ $absensi->alasan ?? '-' }}</p>
                    </div>

                </div>

                <div class="row">

                    <!-- Keterangan admin -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Keterangan</h6>
                        <p class="detail-value">{{ $absensi->keterangan ?? '-' }}</p>
                    </div>

                    <!-- Info approval -->
                    <div class="col-md-6 mb-4">
                        <h6 class="detail-label">Disetujui Oleh</h6>
                        <p class="detail-value">
                            {{ $absensi->admin->name ?? '-' }}
                            @if ($absensi->approved_at)
                                <span class="text-muted fw-normal">
                                    ({{ $absensi->approved_at->format('d M Y H:i') }})
                                </span>
                            @endif
                        </p>
                    </div>

                </div>

                @if (!empty($absensi->foto_bukti))
                    <hr class="detail-divider my-3">
                    <div class="mb-2">
                        <h6 class="detail-label mb-2">Bukti Foto</h6>
                        <img src="{{ asset('storage/' . $absensi->foto_bukti) }}" alt="Bukti Absensi" class="detail-photo">
                    </div>
                @endif

                @if ($absensi->status === 'pending')
                    <hr class="detail-divider my-3">
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('admin.kelola_absensi.approve', $absensi->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-check-lg me-1"></i> Approve
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.kelola_absensi.reject', $absensi->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-x-lg me-1"></i> Reject
                            </button>
                        </form>
                    </div>
                @endif

            </div>

        </div>

    </div>
@endsection

@push('styles')
    <style>
        /* ================= DETAIL ABSENSI (mengikuti tema report-card) ================= */

        .detail-box {
            background: #0d1728;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
        }

        .detail-divider {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #7f8ca8;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
            color: white;
            margin-bottom: 0;
        }

        .detail-photo {
            max-width: 320px;
            width: 100%;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .status-badge-red {
            background: rgba(255, 82, 82, 0.15);
            color: #ff5c5c;
        }
    </style>
@endpush