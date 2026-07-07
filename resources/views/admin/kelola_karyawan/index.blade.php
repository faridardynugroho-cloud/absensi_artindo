@extends('layouts.admin_layout')

@section('title', 'Kelola Karyawan')

@section('page')

    <div class="report-card">

        <!-- HEADER -->
        <div class="report-header d-flex justify-content-between align-items-center">

            <h2 class=" text-info mb-0 fw-semibold">
                Kelola Karyawan
            </h2>

            <div class="d-flex align-items-center gap-3">

                <form method="GET" action="{{ route('admin.kelola_karyawan.index') }}" class="position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" name="search" class="form-control search-box report-search"
                        placeholder="Cari karyawan..." value="{{ request('search') }}">
                </form>

                <a href="{{ route('admin.kelola_karyawan.create') }}" class="btn btn-add d-flex align-items-center">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Karyawan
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
            <form method="GET" action="{{ route('admin.kelola_karyawan.index') }}"
                class="d-flex justify-content-between align-items-center mb-4">

                @if (request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif

                <div class="d-flex gap-2">
                    <select name="status" class="form-select filter-input" onchange="this.form.submit()">
                        <option value="">Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <select name="jabatan" class="form-select filter-input" onchange="this.form.submit()">
                        <option value="">Jabatan</option>
                        <option value="Staff Lapangan" {{ request('jabatan') == 'Staff Lapangan' ? 'selected' : '' }}>Staff
                            Lapangan</option>
                        <option value="Supervisor" {{ request('jabatan') == 'Supervisor' ? 'selected' : '' }}>Supervisor
                        </option>
                        <option value="Staff Gudang" {{ request('jabatan') == 'Staff Gudang' ? 'selected' : '' }}>Staff
                            Gudang</option>
                    </select>

                    <select name="role" class="form-select filter-input" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        <option value="karyawan" {{ request('role') == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

            </form>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table custom-table align-middle">

                    <thead>
                        <tr>
                            <th>NAMA</th>
                            <th>EMAIL</th>
                            <th>NO. HP</th>
                            <th>JABATAN</th>
                            <th>ROLE</th>
                            <th>STATUS</th>
                            <th class="text-end">AKSI</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($karyawanList as $karyawan)
                            <tr>
                                <td class="text-white">{{ $karyawan->name }}</td>
                                <td>{{ $karyawan->email }}</td>
                                <td>{{ $karyawan->nohp }}</td>
                                <td>{{ $karyawan->jabatan }}</td>
                                <td>
                                    @if ($karyawan->role == 'admin')
                                        <span class="status-badge status-badge-blue">Admin</span>
                                    @else
                                        <span class="status-badge status-badge-secondary">Karyawan</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($karyawan->status == 'aktif')
                                        <span class="status-badge status-badge-green">Aktif</span>
                                    @else
                                        <span class="status-badge status-badge-orange">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">

                                        <!-- Reset Password -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#resetPasswordModal"
                                            data-id="{{ $karyawan->id }}" data-nama="{{ $karyawan->name }}"
                                            class="reset-trigger text-info" title="Reset Password">
                                            <i class="bi bi-key"></i>
                                        </a>

                                        <!-- Edit Karyawan -->
                                        <a href="{{ route('admin.kelola_karyawan.edit', $karyawan->id) }}"
                                            class="text-warning" title="Edit Karyawan">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- Hapus Karyawan -->
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-id="{{ $karyawan->id }}" data-nama="{{ $karyawan->name }}"
                                            class="delete-trigger text-danger" title="Hapus Karyawan">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">
                                    Belum ada data karyawan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- FOOTER -->
            <div class="table-footer">

                <div>
                    Menampilkan {{ $karyawanList->firstItem() ?? 0 }} - {{ $karyawanList->lastItem() ?? 0 }}
                    dari {{ $karyawanList->total() }} data
                </div>

                <div class="pagination-custom">
                    {{ $karyawanList->onEachSide(1)->links('pagination.custom') }}
                </div>

            </div>

        </div>

    </div>

    <!-- ================= MODAL: HAPUS KARYAWAN ================= -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">

                <div class="success-icon mb-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>

                <h5 class="success-title mb-2">Hapus Karyawan?</h5>
                <p class="success-text mb-4">
                    Data karyawan <strong id="deleteKaryawanNama" class="text-white">-</strong> akan dihapus permanen dan
                    tidak bisa dikembalikan.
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

    <!-- ================= MODAL: RESET PASSWORD ================= -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">

                <div class="success-icon mb-3">
                    <i class="bi bi-key"></i>
                </div>

                <h5 class="success-title mb-2">Reset Password?</h5>
                <p class="success-text mb-4">
                    Password karyawan <strong id="resetKaryawanNama" class="text-white">-</strong> akan dikembalikan ke
                    pengaturan awal (default).
                </p>

                <form id="resetPasswordForm" method="POST" action="" class="d-flex gap-2">
                    @csrf
                    <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save flex-fill">
                        Ya, Reset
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
        document.querySelectorAll('.delete-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                document.getElementById('deleteKaryawanNama').textContent = nama;
                document.getElementById('deleteForm').action = `/admin/kelola-karyawan/${id}`;
            });
        });

        document.querySelectorAll('.reset-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                document.getElementById('resetKaryawanNama').textContent = nama;
                document.getElementById('resetPasswordForm').action =
                    `/admin/kelola-karyawan/${id}/reset-password`;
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
