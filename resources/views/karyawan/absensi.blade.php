@extends(auth()->user()->role === 'admin' ? 'layouts.admin_layout' : 'layouts.karyawan_layout')
@push('styles')
    <style>
        /* ================= REPORT CARD (disamakan dengan Kelola Absensi Admin) ================= */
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

        .table-footer {
            padding: 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #7f8ca8;
            font-size: 13px;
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

        /* ================= BADGE STATUS ABSENSI ================= */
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

        .icon-disabled {
            color: #4a5164;
            font-size: 20px;
            cursor: not-allowed;
        }

        /* ================= MODAL: ABSEN ================= */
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

        .pagination-custom {
            display: flex;
            gap: 8px;
        }

        .pagination-custom button {
            width: 34px;
            height: 34px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: transparent;
            color: white;
        }

        .pagination-custom button.active {
            background: #72c8ff;
            color: #07132b;
            border: none;
        }

        /* ================= JENIS ABSEN (dalam modal) ================= */
        .jenis-absen-option {
            flex: 1;
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #9aa4bf;
            padding: 10px 0;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .jenis-absen-option:hover {
            border-color: rgba(66, 200, 255, 0.4);
            color: #fff;
        }

        .jenis-absen-option.active[data-jenis="hadir"] {
            background: rgba(46, 204, 113, 0.15);
            border-color: #2ecc71;
            color: #2ecc71;
            font-weight: 600;
        }

        .jenis-absen-option.active[data-jenis="sakit"] {
            background: rgba(243, 156, 18, 0.15);
            border-color: #f39c12;
            color: #f39c12;
            font-weight: 600;
        }

        .jenis-absen-option.active[data-jenis="izin"] {
            background: rgba(66, 200, 255, 0.15);
            border-color: #42c8ff;
            color: #42c8ff;
            font-weight: 600;
        }

        .alasan-field {
            display: none;
            text-align: left;
        }

        .alasan-field.show {
            display: block;
        }

        .alasan-field textarea {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 10px;
            font-size: 14px;
            resize: none;
        }

        .alasan-field textarea:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #42c8ff;
            color: #fff;
            box-shadow: none;
        }

        .alasan-field textarea::placeholder {
            color: #6b7488;
        }
    </style>
@endpush

@section('page')
    @php
        $todayStr = \Carbon\Carbon::today()->format('d M Y');

        $badgeMap = [
            'hadir' => 'badge-hadir',
            'sakit' => 'badge-sakit',
            'izin' => 'badge-izin',
            'alpha' => 'badge-alpha',
            'pending' => 'badge-pending',
            'ditolak' => 'badge-ditolak',
        ];

        $greetingText = match ($statusHariIni) {
            'hadir' => '✅ Sudah Absen Hari Ini',
            'sakit' => '🤒 Anda Sedang Sakit, Semoga Lekas Sembuh!',
            'izin' => '📄 Anda Sedang Izin Hari Ini',
            'pending' => '⏳ Pengajuan ' . ucfirst($jenisPengajuanHariIni ?? '') . ' Menunggu Persetujuan Admin',
            'alpha' => '⚠️ Tidak Absen Hari Ini',
            default => '❌ Belum Absen Hari Ini',
        };

    @endphp

    <div class="title mb-0 fw-semibold">Absensi</div>

    <div class="container-fluid p-4">

        {{-- ================= GREETING / STATUS HARI INI ================= --}}
        <div class="greeting-card mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="greeting-title">
                        {{ $greetingText }}
                    </div>
                </div>
                @if (!$sudahAbsenHariIni)
                    @if ($sudahLewatJamKerja)
                        <button type="button" class="btn-absen" disabled title="Waktu absen sudah berakhir (17:00)">
                            Waktu Absen Berakhir
                        </button>
                    @else
                        <button type="button" class="btn-absen" data-bs-toggle="modal" data-bs-target="#absenModal">
                            Absen Sekarang
                        </button>
                    @endif
                @endif
            </div>
        </div>

        {{-- ================= RINGKASAN BULAN INI ================= --}}
        <h5 class="mb-3">Ringkasan Bulan Ini</h5>
        <div class="d-flex gap-3 mb-4">
            <div class="status-card">
                <div class="status-label">Hadir</div>
                <div class="status-value">{{ $ringkasanBulanIni['hadir'] }}</div>
            </div>
            <div class="status-card">
                <div class="status-label">Sakit</div>
                <div class="status-value">{{ $ringkasanBulanIni['sakit'] }}</div>
            </div>
            <div class="status-card">
                <div class="status-label">Izin</div>
                <div class="status-value">{{ $ringkasanBulanIni['izin'] }}</div>
            </div>
            <div class="status-card">
                <div class="status-label">Alpha</div>
                <div class="status-value">{{ $ringkasanBulanIni['alpha'] }}</div>
            </div>
        </div>

        {{-- ================= RIWAYAT ABSENSI (disamakan dengan Kelola Absensi Admin) ================= --}}
        <div class="report-card">

            <div class="report-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0 text-info fw-semibold">Riwayat Absensi</h4>
            </div>

            <div class="p-4">

                {{-- FILTER TABS --}}
                <div class="d-flex gap-2 mb-4 flex-wrap">
                    <div class="filter-tab active" data-filter="semua">Semua</div>
                    <div class="filter-tab" data-filter="hadir">Hadir</div>
                    <div class="filter-tab" data-filter="sakit">Sakit</div>
                    <div class="filter-tab" data-filter="izin">Izin</div>
                    <div class="filter-tab" data-filter="pending">Pending</div>
                    <div class="filter-tab" data-filter="alpha">Alpha</div>
                    <div class="filter-tab" data-filter="ditolak">Ditolak</div>
                </div>

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th>TANGGAL</th>
                                <th>JAM MASUK</th>
                                <th>JAM PULANG</th>
                                <th>JENIS PENGAJUAN</th>
                                <th>ALASAN</th>
                                <th>STATUS</th>
                                <th class="text-end">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="absensiTableBody">
                            @forelse($riwayatAbsensi as $item)
                                <tr class="absensi-row" data-status="{{ $item->status ?? 'belum' }}">
                                    <td>{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                                    <td>{{ $item->jam_masuk ?? '-' }}</td>
                                    <td>{{ $item->jam_pulang ?? '-' }}</td>
                                    <td>{{ $item->jenis_pengajuan ? ucfirst($item->jenis_pengajuan) : '-' }}</td>
                                    <td>{{ $item->alasan ?? '-' }}</td>
                                    <td>
                                        @if ($item->status)
                                            <span class="{{ $badgeMap[$item->status] }}">
                                                {{ ($item->status) }}
                                            </span>
                                        @else
                                            <span class="text-secondary">Belum Absen</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($item->is_today && $bisaAbsen)
                                            <a href="#" class="icon-absen" data-bs-toggle="modal"
                                                data-bs-target="#absenModal" title="Absen Sekarang">
                                                <i class="bi bi-check2-square"></i>
                                            </a>
                                        @else
                                            <span class="icon-disabled" title="Tidak bisa absen">
                                                <i class="bi bi-check2-square"></i>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary py-4">
                                        Belum ada riwayat absensi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- FOOTER / PAGINATION --}}
                <div class="table-footer">
                    <div>
                        Menampilkan {{ $riwayatAbsensi->firstItem() ?? 0 }} - {{ $riwayatAbsensi->lastItem() ?? 0 }}
                        dari {{ $riwayatAbsensi->total() }} data
                    </div>
                    <div class="pagination-custom-wrapper">
                        {{ $riwayatAbsensi->onEachSide(1)->links() }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- ================= MODAL: ABSEN ================= --}}
    <div class="modal fade" id="absenModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content success-modal p-4 text-center">

                <div class="success-icon mb-3">
                    <i class="bi bi-check2-square"></i>
                </div>

                <h5 class="success-title mb-2">Absen Hari Ini</h5>
                <p class="success-text mb-3">
                    <strong class="text-white">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</strong>
                </p>

                <form id="absenForm" method="POST" action="{{ route('absen.masuk') }}">
                    @csrf
                    <input type="hidden" name="jenis" id="jenisAbsenInput" value="hadir">

                    <div class="d-flex gap-2 mb-3" id="jenisAbsenOptions">
                        <div class="jenis-absen-option active" data-jenis="hadir">Hadir</div>
                        <div class="jenis-absen-option" data-jenis="sakit">Sakit</div>
                        <div class="jenis-absen-option" data-jenis="izin">Izin</div>
                    </div>

                    <div class="alasan-field mb-3" id="alasanField">
                        <label class="detail-label d-block mb-2">Alasan</label>
                        <textarea name="alasan" id="alasanInput" class="form-control" rows="3"
                            placeholder="Tulis alasan kamu di sini..."></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-report flex-fill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-save flex-fill">Kirim</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.filter-tab').forEach(function(tab) {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');

                const filter = this.dataset.filter;

                document.querySelectorAll('.absensi-row').forEach(function(row) {
                    const show = (filter === 'semua') || (row.dataset.status === filter);
                    row.style.display = show ? '' : 'none';
                });
            });
        });

        const jenisOptions = document.querySelectorAll('.jenis-absen-option');
        const jenisInput = document.getElementById('jenisAbsenInput');
        const alasanField = document.getElementById('alasanField');
        const alasanInput = document.getElementById('alasanInput');

        const submitBtn = document.querySelector('#absenForm button[type="submit"]');

        jenisOptions.forEach(function(opt) {
            opt.addEventListener('click', function() {
                jenisOptions.forEach(o => o.classList.remove('active'));
                this.classList.add('active');

                const jenis = this.dataset.jenis;
                jenisInput.value = jenis;

                if (jenis === 'sakit' || jenis === 'izin') {
                    alasanField.classList.add('show');
                    alasanInput.setAttribute('required', 'required');
                    submitBtn.textContent = 'Kirim Pengajuan';
                } else {
                    alasanField.classList.remove('show');
                    alasanInput.removeAttribute('required');
                    submitBtn.textContent = 'Ya, Absen';
                }
            });
        });

        document.getElementById('absenModal').addEventListener('show.bs.modal', function() {
            jenisOptions.forEach(o => o.classList.remove('active'));
            document.querySelector('.jenis-absen-option[data-jenis="hadir"]').classList.add('active');
            jenisInput.value = 'hadir';
            alasanField.classList.remove('show');
            alasanInput.value = '';
            alasanInput.removeAttribute('required');
        });
    </script>
@endpush
