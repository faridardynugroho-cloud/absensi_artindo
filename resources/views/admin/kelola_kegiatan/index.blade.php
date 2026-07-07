@extends('layouts.admin_layout')

@section('title', 'Kelola Kegiatan')

@section('page')
    <div class="report-card">

        <!-- HEADER -->
        <div class="report-header d-flex justify-content-between align-items-center">

            <h2 class="text-info mb-0 fw-semibold">
                Kelola Kegiatan
            </h2>

            <div class="d-flex align-items-center gap-3">

                <form method="GET" action="{{ route('admin.kelola_kegiatan.index') }}" class="position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" name="search" class="form-control search-box report-search"
                        placeholder="Cari kegiatan..." value="{{ request('search') }}">
                </form>

                <a href="{{ route('admin.kelola_kegiatan.create') }}" class="btn btn-add d-flex align-items-center">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Jadwal
                </a>

            </div>

        </div>

        <!-- BODY -->
        <div class="p-4">

            @if (session('success'))
                <div class="toast-notif" id="toastSuccess">
                    <div class="toast-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div class="toast-message">{{ session('success') }}</div>
                    <button type="button" class="toast-close" onclick="closeToast()">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            @endif

            <!-- FILTER -->
            <form method="GET" action="{{ route('admin.kelola_kegiatan.index') }}"
                class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="d-flex gap-2 flex-wrap">
                    <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}"
                        class="form-control filter-input" onchange="this.form.submit()">
                    <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}"
                        class="form-control filter-input" onchange="this.form.submit()">

                    <select name="progres" class="form-select filter-input" onchange="this.form.submit()">
                        <option value="">Semua Progres</option>
                        <option value="belum_selesai" {{ request('progres') == 'belum_selesai' ? 'selected' : '' }}>
                            Belum Selesai
                        </option>
                        <option value="selesai_semua" {{ request('progres') == 'selesai_semua' ? 'selected' : '' }}>
                            Sudah Selesai
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.kelola_kegiatan.pdf', request()->query()) }}" class="btn btn-download">
                        <i class="bi bi-file-earmark-pdf me-2"></i>
                        Export PDF
                    </a>

                    <a href="{{ route('admin.kelola_kegiatan.excel', request()->query()) }}" class="btn btn-download">
                        <i class="bi bi-file-earmark-excel me-2"></i>
                        Export Excel
                    </a>
                </div>

            </form>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table custom-table align-middle">

                    <thead>
                        <tr>
                            <th>NAMA KEGIATAN</th>
                            <th>TANGGAL</th>
                            <th>WAKTU</th>
                            <th>PROGRES</th>
                            <th>KARYAWAN YANG DITUGASKAN</th>
                            <th>STATUS</th>
                            <th>KETEPATAN WAKTU</th>
                            <th class="text-end">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($kegiatanList as $kegiatan)
                            @php
                                $totalKaryawan = $kegiatan->kegiatanUsers->count();
                                $selesaiCount = $kegiatan->kegiatanUsers->whereNotNull('completed_at')->count();
                                $semuaSelesai = $totalKaryawan > 0 && $selesaiCount === $totalKaryawan;
                            @endphp
                            <tr>
                                <td>{{ $kegiatan->judul }}</td>
                                <td>{{ $kegiatan->tanggal->translatedFormat('d M Y') }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}
                                </td>
                                <td>
                                    @if ($totalKaryawan === 0)
                                        <span class="text-secondary">Belum ditugaskan</span>
                                    @else
                                        <span
                                            class="badge rounded-pill bg-primary-subtle text-info border border-info px-3 py-2">
                                            {{ $selesaiCount }}/{{ $totalKaryawan }} Selesai
                                        </span>
                                    @endif
                                </td>

                                {{-- KOLOM KARYAWAN: diringkas kalau assign_type = semua --}}
                                <td>
                                    @if ($kegiatan->assign_type === 'semua' && $totalKaryawan > 0)
                                        <span class="badge-semua-karyawan">
                                            <i class="bi bi-people-fill"></i>
                                            Semua Karyawan ({{ $totalKaryawan }} orang)
                                        </span>
                                    @else
                                        @forelse ($kegiatan->kegiatanUsers as $ku)
                                            <div class="mb-1">
                                                <span class="text-white">{{ $ku->user->name }}</span>
                                            </div>
                                        @empty
                                            <span class="text-secondary">Belum ada</span>
                                        @endforelse
                                    @endif
                                </td>

                                {{-- KOLOM STATUS --}}
                                <td>
                                    @forelse ($kegiatan->kegiatanUsers as $ku)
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
                                <td>
                                    @forelse ($kegiatan->kegiatanUsers as $ku)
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

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">

                                        @if ($semuaSelesai)
                                            <span class="icon-disabled" title="Kegiatan sudah selesai, tidak bisa diubah">
                                                <i class="bi bi-people"></i>
                                            </span>
                                        @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#assignModal"
                                                data-id="{{ $kegiatan->id }}" data-nama="{{ $kegiatan->judul }}"
                                                data-assign-type="{{ $kegiatan->assign_type ?? 'pilih' }}"
                                                data-assigned="{{ $kegiatan->kegiatanUsers->pluck('user_id')->implode(',') }}"
                                                class="assign-trigger text-info" title="Assign ke Karyawan">
                                                <i class="bi bi-people"></i>
                                            </a>
                                        @endif

                                        @if ($semuaSelesai)
                                            <span class="icon-disabled" title="Kegiatan sudah selesai, tidak bisa diubah">
                                                <i class="bi bi-pencil-square"></i>
                                            </span>
                                        @else
                                            <a href="{{ route('admin.kelola_kegiatan.edit', $kegiatan->id) }}"
                                                class="text-warning" title="Edit Jadwal">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        @endif

                                        <a href="#" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-id="{{ $kegiatan->id }}" data-nama="{{ $kegiatan->judul }}"
                                            class="delete-trigger text-danger" title="Hapus Jadwal">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">
                                    Belum ada jadwal kegiatan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER -->
            <div class="table-footer">

                <div>
                    Menampilkan {{ $kegiatanList->firstItem() ?? 0 }} - {{ $kegiatanList->lastItem() ?? 0 }}
                    dari {{ $kegiatanList->total() }} data
                </div>

                <div class="pagination-custom">
                    {{ $kegiatanList->onEachSide(1)->links('pagination.custom') }}
                </div>

            </div>

        </div>

    </div>

    <!-- ================= MODAL: ASSIGN KE KARYAWAN ================= -->
    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">

                <form id="assignForm" method="POST" action="">
                    @csrf

                    <div class="modal-header border-0 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <div class="modal-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">Assign ke Karyawan</h5>
                                <small class="text-secondary" id="assignKegiatanNama">-</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <label class="form-label text-secondary mb-2">Tugaskan ke:</label>

                        <div class="radio-card-group mb-3">
                            <div class="radio-card">
                                <input type="radio" name="assign_type" id="modal_assign_semua" value="semua">
                                <label for="modal_assign_semua">
                                    <i class="bi bi-people-fill"></i>
                                    Semua Karyawan
                                </label>
                            </div>
                            <div class="radio-card">
                                <input type="radio" name="assign_type" id="modal_assign_pilih" value="pilih">
                                <label for="modal_assign_pilih">
                                    <i class="bi bi-person-check-fill"></i>
                                    Pilih Karyawan
                                </label>
                            </div>
                        </div>

                        <p class="text-secondary small mb-3">
                            Karyawan yang sudah menandai "Selesai" tetap dianggap selesai walau dicentang ulang di sini.
                        </p>

                        <div id="modalKaryawanCheckboxWrapper" class="checkbox-scroll-list">
                            @foreach ($karyawanList as $karyawan)
                                <div class="checkbox-card">
                                    <input class="assign-checkbox" type="checkbox" name="karyawan_ids[]"
                                        value="{{ $karyawan->id }}" id="modal_karyawan_{{ $karyawan->id }}">
                                    <label for="modal_karyawan_{{ $karyawan->id }}">{{ $karyawan->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-report" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-save">Simpan</button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- ================= MODAL: HAPUS JADWAL ================= -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">

                <div class="success-icon mb-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

                <h5 class="success-title mb-2">Hapus Jadwal?</h5>
                <p class="success-text mb-4">
                    Kegiatan <strong id="deleteKegiatanNama" class="text-white">-</strong> akan dihapus permanen dan tidak
                    bisa dikembalikan.
                </p>

                <form id="deleteForm" method="POST" action="" class="d-flex gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save flex-fill" style="background:#ff5c5c;color:white;">
                        Ya, Hapus
                    </button>
                </form>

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

        .badge-semua-karyawan {
            background: rgba(66, 200, 255, 0.15);
            color: #42c8ff;
            border: 1px solid rgba(66, 200, 255, 0.3);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .icon-disabled {
            color: #4a5164;
            font-size: 20px;
            cursor: not-allowed;
        }

        /* ================= MODERN RADIO CARD ================= */
        .radio-card-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .radio-card {
            position: relative;
            flex: 1;
            min-width: 160px;
        }

        .radio-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .radio-card label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 0;
            color: #9aa4bf;
            font-weight: 500;
        }

        .radio-card label:hover {
            border-color: rgba(66, 200, 255, 0.4);
            color: #fff;
        }

        .radio-card label::before {
            content: '';
            width: 20px;
            height: 20px;
            min-width: 20px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.25);
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .radio-card input:checked+label {
            border-color: #42c8ff;
            background: rgba(66, 200, 255, 0.1);
            color: #fff;
        }

        .radio-card input:checked+label::before {
            border-color: #42c8ff;
            border-width: 6px;
            background: #42c8ff;
        }

        /* ================= MODERN CHECKBOX LIST (scrollable) ================= */
        .checkbox-scroll-list {
            max-height: 260px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-right: 6px;
        }

        .checkbox-scroll-list::-webkit-scrollbar {
            width: 6px;
        }

        .checkbox-scroll-list::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
        }

        .checkbox-scroll-list::-webkit-scrollbar-thumb {
            background: rgba(66, 200, 255, 0.3);
            border-radius: 10px;
        }

        .checkbox-scroll-list::-webkit-scrollbar-thumb:hover {
            background: rgba(66, 200, 255, 0.5);
        }

        .checkbox-card {
            position: relative;
        }

        .checkbox-card input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .checkbox-card label {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1.5px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 0;
            color: #cdd3e0;
        }

        .checkbox-card label:hover {
            border-color: rgba(66, 200, 255, 0.4);
            color: #fff;
        }

        .checkbox-card label::before {
            content: '';
            width: 18px;
            height: 18px;
            min-width: 18px;
            border-radius: 5px;
            border: 2px solid rgba(255, 255, 255, 0.25);
            transition: all 0.2s ease;
            box-sizing: border-box;
            background-color: transparent;
        }

        .checkbox-card input:checked+label {
            border-color: #42c8ff;
            background: rgba(66, 200, 255, 0.1);
            color: #fff;
        }

        .checkbox-card input:checked+label::before {
            border-color: #42c8ff;
            background-color: #42c8ff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3E%3Cpath d='M13.7 4.3a1 1 0 0 1 0 1.4l-6 6a1 1 0 0 1-1.4 0l-3-3a1 1 0 1 1 1.4-1.4L7 9.6l5.3-5.3a1 1 0 0 1 1.4 0z'/%3E%3C/svg%3E");
            background-position: center;
            background-size: 12px;
            background-repeat: no-repeat;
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

        .toast-notif.toast-hide {
            animation: toastSlideOut 0.4s ease forwards;
        }

        .toast-icon {
            font-size: 22px;
            color: #40d694;
            flex-shrink: 0;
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
        const modalWrapper = document.getElementById('modalKaryawanCheckboxWrapper');

        document.querySelectorAll('.assign-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;
                const assignType = this.dataset.assignType || 'pilih';
                const assigned = this.dataset.assigned ? this.dataset.assigned.split(',') : [];

                document.getElementById('assignKegiatanNama').textContent = nama;
                document.getElementById('assignForm').action = `/admin/kelola-kegiatan/${id}/assign`;

                const semuaRadio = document.getElementById('modal_assign_semua');
                const pilihRadio = document.getElementById('modal_assign_pilih');

                if (assignType === 'semua') {
                    semuaRadio.checked = true;
                    modalWrapper.style.display = 'none';
                } else {
                    pilihRadio.checked = true;
                    modalWrapper.style.display = 'flex';
                }

                document.querySelectorAll('.assign-checkbox').forEach(function(cb) {
                    cb.checked = assigned.includes(cb.value);
                });
            });
        });

        document.querySelectorAll('#assignModal input[name="assign_type"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                modalWrapper.style.display = this.value === 'pilih' ? 'flex' : 'none';
            });
        });

        document.querySelectorAll('.delete-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                document.getElementById('deleteKegiatanNama').textContent = nama;
                document.getElementById('deleteForm').action = `/admin/kelola-kegiatan/${id}`;
            });
        });

        function closeToast() {
            const toast = document.getElementById('toastSuccess');
            if (toast) {
                toast.classList.add('toast-hide');
                setTimeout(() => toast.remove(), 400);
            }
        }

        const toastEl = document.getElementById('toastSuccess');
        if (toastEl) {
            setTimeout(closeToast, 3000);
        }
    </script>
@endpush
