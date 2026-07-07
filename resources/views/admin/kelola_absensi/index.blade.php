@extends('layouts.admin_layout')

@section('title', 'Kelola Absensi')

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

    <div class="report-card">

        <!-- TOP HEADER -->
        <div class="report-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0 text-info fw-semibold">
                Kelola Absensi
            </h4>

        </div>

        <!-- CONTENT -->
        <div class="p-4">

            <!-- TITLE -->
            <h1 class="report-title mb-4">
                Rekap Absensi
            </h1>

            @if (session('success'))
                <div class="toast-notif" id="toastSuccess">
                    <div class="toast-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="toast-message">{{ session('success') }}</div>
                    <button type="button" class="toast-close" onclick="closeToast('toastSuccess')">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="toast-notif toast-error" id="toastError">
                    <div class="toast-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <div class="toast-message">{{ session('error') }}</div>
                    <button type="button" class="toast-close" onclick="closeToast('toastError')">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif
            <!-- FILTER -->
            <form method="GET" action="{{ route('admin.kelola_absensi.index') }}" class="mb-4">

                <div class="d-flex justify-content-center align-items-start flex-wrap gap-3">

                    <!-- Kiri -->
                    <div class="d-flex gap-3 flex-wrap">
                        <input type="date" name="dari_tanggal" value="{{ $filters['dari_tanggal'] ?? '' }}"
                            class="form-control filter-input" placeholder="Dari Tanggal">

                        <input type="date" name="sampai_tanggal" value="{{ $filters['sampai_tanggal'] ?? '' }}"
                            class="form-control filter-input" placeholder="Sampai Tanggal">
                    </div>

                    <!-- Kanan -->
                    <div class="d-flex gap-3 flex-wrap">
                        <select name="user_id" class="form-select filter-input">
                            <option value="">Semua Karyawan</option>
                            @foreach ($karyawanList as $karyawan)
                                <option value="{{ $karyawan->id }}" @selected(($filters['user_id'] ?? null) == $karyawan->id)>
                                    {{ $karyawan->name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="status" class="form-select filter-input">
                            <option value="">Semua Status</option>
                            @foreach (['hadir' => 'Hadir', 'pending' => 'Pending', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha', 'ditolak' => 'Ditolak', 'belum_absen' => 'Belum Absen'] as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? null) == $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <!-- Search + Export -->
                <div class="position-relative mt-4">

                    <!-- Search di tengah -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-download">
                            Search
                        </button>
                    </div>

                    <!-- Export di kanan -->
                    <div class="position-absolute top-50 end-0 translate-middle-y d-flex gap-2">
                        <a href="{{ route('admin.kelola_absensi.pdf', $filters) }}" class="btn btn-download">
                            <i class="bi bi-file-earmark-pdf me-2"></i>
                            Export PDF
                        </a>

                        <a href="{{ route('admin.kelola_absensi.excel', $filters) }}" class="btn btn-download">
                            <i class="bi bi-file-earmark-excel me-2"></i>
                            Export Excel
                        </a>
                    </div>

                </div>

            </form>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table custom-table align-middle">

                    <thead>

                        <tr>
                            <th>NAMA</th>
                            <th>TANGGAL</th>
                            <th>JAM MASUK</th>
                            <th>JAM PULANG</th>
                            <th>JENIS PENGAJUAN</th>
                            <th>ALASAN</th>
                            <th>STATUS</th>
                            <th class="text-end">AKSI</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($absensiList as $absensi)
                            @php
                                $badgeClass = $badgeMap[$absensi->status] ?? null;
                                $statusLabel =
                                    $absensi->status === 'belum_absen' ? 'Belum Absen' : ucfirst($absensi->status);
                            @endphp
                            <tr>
                                <td>{{ $absensi->user->name }}</td>
                                <td>{{ $absensi->tanggal->format('d M Y') }}</td>
                                <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                                <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                                <td>{{ $absensi->jenis_pengajuan ? ucfirst($absensi->jenis_pengajuan) : '-' }}</td>
                                <td>{{ $absensi->alasan ?? '-' }}</td>
                                <td>
                                    @if ($badgeClass)
                                        <span class="{{ $badgeClass }}">{{ $statusLabel }}</span>
                                    @else
                                        <span class="text-secondary">{{ $statusLabel }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">

                                        @if ($absensi->status === 'pending')
                                            @if ($absensi->user_id === Auth::id())
                                                <span class="icon-disabled"
                                                    title="Tidak bisa menyetujui pengajuan milik sendiri, minta admin lain">
                                                    <i class="bi bi-check-circle"></i>
                                                </span>
                                                <span class="icon-disabled"
                                                    title="Tidak bisa menolak pengajuan milik sendiri, minta admin lain">
                                                    <i class="bi bi-x-circle"></i>
                                                </span>
                                            @else
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#approveModal"
                                                    data-id="{{ $absensi->id }}" data-nama="{{ $absensi->user->name }}"
                                                    class="approve-trigger text-success" title="Setujui Pengajuan">
                                                    <i class="bi bi-check-circle"></i>
                                                </a>

                                                <a href="#" data-bs-toggle="modal" data-bs-target="#rejectModal"
                                                    data-id="{{ $absensi->id }}" data-nama="{{ $absensi->user->name }}"
                                                    class="reject-trigger text-danger" title="Tolak Pengajuan">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            @endif
                                        @endif

                                        @if ($absensi->id)
                                            <a href="{{ route('admin.kelola_absensi.detail', $absensi->id) }}"
                                                title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @else
                                            -
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">Belum ada data absensi.</td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER -->
            <div class="table-footer">

                <div>
                    Menampilkan {{ $absensiList->firstItem() ?? 0 }} - {{ $absensiList->lastItem() ?? 0 }}
                    dari {{ $absensiList->total() }} data
                </div>

                <div class="pagination-custom">
                    {{ $absensiList->onEachSide(1)->links() }}
                </div>

            </div>

        </div>

    </div>

    <!-- ================= MODAL: APPROVE ================= -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">
                <div class="success-icon mb-3">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h5 class="success-title mb-2">Setujui Pengajuan?</h5>
                <p class="success-text mb-4">
                    Pengajuan izin/sakit dari <strong id="approveNama" class="text-white">-</strong> akan disetujui.
                </p>
                <form id="approveForm" method="POST" action="" class="d-flex gap-2">
                    @csrf
                    <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save flex-fill">Ya, Setujui</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL: REJECT ================= -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">
                <div class="success-icon mb-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <h5 class="success-title mb-2">Tolak Pengajuan?</h5>
                <p class="success-text mb-4">
                    Pengajuan izin/sakit dari <strong id="rejectNama" class="text-white">-</strong> akan ditolak.
                </p>
                <form id="rejectForm" method="POST" action="" class="d-flex gap-2">
                    @csrf
                    <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save flex-fill" style="background:#ff5c5c;color:white;">
                        Ya, Tolak
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('styles')
    <style>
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

        .icon-disabled {
            color: #4a5164;
            font-size: 20px;
            cursor: not-allowed;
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

        /* ================= TOAST NOTIFICATION ================= */
        .toast-notif {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #0d1728;
            border: 1px solid rgba(64, 214, 148, 0.3);
            border-left: 4px solid #40d694;
            border-radius: 10px;
            padding: 16px 18px;
            min-width: 320px;
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            animation: toastSlideIn 0.4s ease forwards;
        }

        .toast-notif.toast-error {
            border: 1px solid rgba(231, 76, 60, 0.3);
            border-left: 4px solid #e74c3c;
        }

        .toast-notif.toast-hide {
            animation: toastSlideOut 0.4s ease forwards;
        }

        .toast-icon {
            font-size: 22px;
            color: #40d694;
            flex-shrink: 0;
        }

        .toast-error .toast-icon {
            color: #e74c3c;
        }

        .toast-message {
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            flex: 1;
        }

        .toast-close {
            background: none;
            border: none;
            color: #9aa4bf;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            flex-shrink: 0;
            transition: color 0.2s ease;
        }

        .toast-close:hover {
            color: #fff;
        }

        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(120%);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes toastSlideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }

            to {
                opacity: 0;
                transform: translateX(120%);
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.querySelectorAll('.approve-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                document.getElementById('approveNama').textContent = this.dataset.nama;
                document.getElementById('approveForm').action = `/admin/kelola-absensi/${id}/approve`;
            });
        });

        document.querySelectorAll('.reject-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                document.getElementById('rejectNama').textContent = this.dataset.nama;
                document.getElementById('rejectForm').action = `/admin/kelola-absensi/${id}/reject`;
            });
        });

        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.add('toast-hide');
                setTimeout(() => toast.remove(), 400);
            }
        }

        ['toastSuccess', 'toastError'].forEach(function(id) {
            const el = document.getElementById(id);
            if (el) {
                setTimeout(() => closeToast(id), 3000);
            }
        });
    </script>
@endpush
