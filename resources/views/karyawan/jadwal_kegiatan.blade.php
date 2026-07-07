@extends('layouts.karyawan_layout')

@push('styles')
    <style>
        /* ================= REPORT CARD (disamakan dengan Kelola Kegiatan Admin) ================= */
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

        .filter-input {
            background: #07132b !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: white !important;
            height: 46px;
            border-radius: 8px;
        }

        .filter-input:focus {
            box-shadow: none !important;
            border-color: #42c8ff !important;
        }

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

        .custom-table thead {
            background: rgba(255, 255, 255, 0.03);
        }

        .custom-table thead th {
            border: none;
            color: #C6C6CD;
            font-size: 12px;
            padding: 18px 16px;
            font-weight: 500;
        }

        .custom-table tbody td {
            padding: 20px 16px;
            border-color: rgba(255, 255, 255, 0.04);
            vertical-align: middle;
        }

        .custom-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }

        .table-responsive {
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 8px;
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

        /* ================= FOOTER / PAGINATION ================= */
        .table-footer {
            padding: 20px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #9aa4bf;
            font-size: 14px;
        }

        .pagination-custom {
            display: flex;
            gap: 6px;
        }

        .pagination-custom button,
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

        /* ================= FILTER TABS ================= */
        .filter-tab {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #9aa4bf;
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .filter-tab:hover {
            border-color: rgba(66, 200, 255, 0.4);
            color: #fff;
        }

        .filter-tab.active {
            background: rgba(66, 200, 255, 0.15);
            border-color: #42c8ff;
            color: #42c8ff;
            font-weight: 600;
        }

        .filter-date-input {
            display: none;
        }

        .filter-date-input.show {
            display: inline-block;
        }

        .filter-date-input.form-control {
            background: #07132b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 14px;
            height: 46px;
        }

        .filter-date-input.form-control:focus {
            background: #07132b;
            border-color: #42c8ff;
            color: #fff;
            box-shadow: none;
        }

        .filter-date-input.form-control::-webkit-calendar-picker-indicator {
            filter: invert(1);
        }

        /* ================= BADGE STATUS (disamakan dengan Kelola Kegiatan Admin) ================= */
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

        /* ================= ICON AKSI ================= */
        .icon-absen {
            color: #42c8ff;
            font-size: 20px;
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .icon-absen:hover {
            transform: scale(1.15);
        }

        .icon-detail {
            color: #9aa4bf;
            font-size: 20px;
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .icon-detail:hover {
            color: #fff;
            transform: scale(1.15);
        }

        .icon-disabled {
            color: #4a5164;
            font-size: 20px;
            cursor: not-allowed;
        }

        /* ================= MODAL DETAIL ================= */
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #9aa4bf;
            font-size: 14px;
        }

        .detail-value {
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            text-align: right;
        }

        /* ================= MODAL: PENGERJAAN (success-modal) ================= */
        .success-modal {
            background: #131a2c;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            color: #fff;
        }

        .success-icon {
            font-size: 42px;
            color: #42c8ff;
        }

        .success-title {
            color: #fff;
            font-weight: 600;
        }

        .success-text {
            color: #9aa4bf;
            font-size: 14px;
        }

        /* ================= MODAL: DETAIL (custom-modal) ================= */
        .custom-modal {
            background: #131a2c;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            color: #fff;
        }

        .modal-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(66, 200, 255, 0.15);
            color: #42c8ff;
            border-radius: 10px;
            font-size: 20px;
        }

        /* ================= TOMBOL MODAL ================= */
        .btn-report {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #9aa4bf;
            font-weight: 500;
        }

        .btn-report:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .btn-save {
            background: #42c8ff;
            border: none;
            color: #07132b;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #2fbfff;
            color: #07132b;
        }
    </style>
@endpush

@section('page')
    {{-- ================= REPORT CARD (disamakan dengan Kelola Kegiatan Admin) ================= --}}
    <div class="report-card">

        <div class="report-header d-flex justify-content-between align-items-center">
            <h2 class="title mb-0 fw-semibold">Jadwal Kegiatan</h2>
        </div>

        <div class="p-4">

            {{-- ================= FILTER TABS ================= --}}
            <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
                <div class="filter-tab active" data-filter="hari-ini">Jadwal Hari Ini</div>
                <div class="filter-tab" data-filter="semua">Semua Jadwal</div>
                <div class="filter-tab" data-filter="tanggal">Berdasarkan Tanggal</div>

                <input type="date" id="filterTanggalInput" class="form-control filter-input filter-date-input">
            </div>

            {{-- ================= TABLE ================= --}}
            <div class="table-responsive">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>NAMA KEGIATAN</th>
                            <th>TANGGAL</th>
                            <th>WAKTU</th>
                            <th>STATUS</th>
                            <th>PENGERJAAN</th>
                            <th>KETEPATAN WAKTU</th>
                            <th class="text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="kegiatanTableBody">
                        @forelse ($kegiatanTerkelompok as $kegiatan)
                            @php
                                $tanggalKey = $kegiatan->tanggal->format('Y-m-d');
                                $badgeStatus = match ($kegiatan->status) {
                                    'Selesai' => 'status-badge-green',
                                    'Berjalan' => 'status-badge-orange',
                                    default => 'status-badge-secondary',
                                };
                                $ketepatanClass = match (true) {
                                    $kegiatan->ketepatan === null => 'text-secondary',
                                    $kegiatan->ketepatan === 'Tepat Waktu' => 'badge-tepat-waktu',
                                    default => 'badge-terlambat',
                                };
                            @endphp
                            <tr class="kegiatan-row" data-tanggal="{{ $tanggalKey }}">
                                <td>{{ $kegiatan->nama }}</td>
                                <td>{{ $kegiatan->tanggal->translatedFormat('d M Y') }}</td>
                                <td>{{ $kegiatan->waktu_mulai }} - {{ $kegiatan->waktu_selesai }}</td>
                                <td>
                                    <span class="status-badge {{ $badgeStatus }}">{{ $kegiatan->status }}</span>
                                </td>
                                <td>
                                    @if ($kegiatan->sudah_absen)
                                        <span class="badge-hadir"><i class="bi bi-check-circle me-1"></i>Sudah
                                            Dikerjakan</span>
                                    @else
                                        <span class="text-secondary">Belum Dikerjakan</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $ketepatanClass }}">{{ $kegiatan->ketepatan ?? '-' }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">

                                        @if (!$kegiatan->sudah_absen && $kegiatan->status == 'Berjalan')
                                            <a href="#" class="icon-absen absen-trigger" data-id="{{ $kegiatan->id }}"
                                                data-nama="{{ $kegiatan->nama }}" data-bs-toggle="modal"
                                                data-bs-target="#absenModal" title="Tandai Selesai Dikerjakan">
                                                <i class="bi bi-check2-square"></i>
                                            </a>
                                        @else
                                            <span class="icon-disabled" title="Tidak bisa ditandai">
                                                <i class="bi bi-check2-square"></i>
                                            </span>
                                        @endif

                                        <a href="#" class="icon-detail detail-trigger" data-bs-toggle="modal"
                                            data-bs-target="#detailModal" data-nama="{{ $kegiatan->nama }}"
                                            data-tanggal="{{ $kegiatan->tanggal->translatedFormat('d M Y') }}"
                                            data-waktu="{{ $kegiatan->waktu_mulai }} - {{ $kegiatan->waktu_selesai }}"
                                            data-status="{{ $kegiatan->status }}"
                                            data-deskripsi="{{ $kegiatan->deskripsi ?? '-' }}" title="Detail Kegiatan">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-4">
                                    Tidak ada jadwal kegiatan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ================= FOOTER / PAGINATION ================= --}}
            <div class="table-footer">
                <div>
                    Menampilkan {{ $kegiatanTerkelompok->firstItem() ?? 0 }} - {{ $kegiatanTerkelompok->lastItem() ?? 0 }}
                    dari {{ $kegiatanTerkelompok->total() }} data
                </div>
                <div class="pagination-custom">
                    {{ $kegiatanTerkelompok->onEachSide(1)->links() }}
                </div>
            </div>

        </div>

    </div>

    {{-- ================= MODAL: PENGERJAAN ================= --}}
    <div class="modal fade" id="absenModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">

                <div class="success-icon mb-3">
                    <i class="bi bi-check2-square"></i>
                </div>

                <h5 class="success-title mb-2">Tandai Kegiatan Selesai?</h5>
                <p class="success-text mb-4">
                    Kamu akan menandai kegiatan
                    <strong id="absenKegiatanNama" class="text-white">-</strong> sebagai selesai dikerjakan.
                </p>

                <form id="absenForm" method="POST" action="" class="d-flex gap-2">
                    @csrf
                    <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save flex-fill">Ya, Selesai</button>
                </form>

            </div>
        </div>
    </div>

    {{-- ================= MODAL: DETAIL KEGIATAN ================= --}}
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">

                <div class="modal-header border-0 pb-0">
                    <div class="d-flex align-items-center gap-3">
                        <div class="modal-icon">
                            <i class="bi bi-calendar-event"></i>
                        </div>
                        <div>
                            <h5 class="mb-0" id="detailKegiatanNama">-</h5>
                            <small class="text-secondary">Detail Kegiatan</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="detail-row">
                        <span class="detail-label">Tanggal</span>
                        <span class="detail-value" id="detailTanggal">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Waktu</span>
                        <span class="detail-value" id="detailWaktu">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status</span>
                        <span class="detail-value" id="detailStatus">-</span>
                    </div>
                    <div class="detail-row" style="display:block;">
                        <span class="detail-label d-block mb-2">Deskripsi</span>
                        <span class="detail-value text-start d-block" id="detailDeskripsi">-</span>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-report w-100" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const filterTabs = document.querySelectorAll('.filter-tab');
        const dateInput = document.getElementById('filterTanggalInput');
        const kegiatanRows = document.querySelectorAll('.kegiatan-row');

        const todayStr = "{{ \Carbon\Carbon::today()->format('Y-m-d') }}";

        function applyFilter(mode, selectedDate = null) {
            kegiatanRows.forEach(row => {
                const tanggal = row.dataset.tanggal;
                let show = true;

                if (mode === 'hari-ini') show = (tanggal === todayStr);
                if (mode === 'tanggal' && selectedDate) show = (tanggal === selectedDate);

                row.style.display = show ? '' : 'none';
            });
        }

        filterTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const mode = this.dataset.filter;

                if (mode === 'tanggal') {
                    dateInput.classList.add('show');
                    if (dateInput.value) {
                        applyFilter('tanggal', dateInput.value);
                    } else {
                        applyFilter('semua');
                    }
                } else {
                    dateInput.classList.remove('show');
                    applyFilter(mode);
                }
            });
        });

        dateInput.addEventListener('change', function() {
            applyFilter('tanggal', this.value);
        });

        applyFilter('hari-ini');

        document.querySelectorAll('.absen-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const nama = this.dataset.nama;

                document.getElementById('absenKegiatanNama').textContent = nama;
                document.getElementById('absenForm').action = `/karyawan/jadwal-kegiatan/${id}/absen`;
            });
        });

        document.querySelectorAll('.detail-trigger').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('detailKegiatanNama').textContent = this.dataset.nama;
                document.getElementById('detailTanggal').textContent = this.dataset.tanggal;
                document.getElementById('detailWaktu').textContent = this.dataset.waktu;
                document.getElementById('detailStatus').textContent = this.dataset.status;
                document.getElementById('detailDeskripsi').textContent = this.dataset.deskripsi;
            });
        });
    </script>
@endpush
