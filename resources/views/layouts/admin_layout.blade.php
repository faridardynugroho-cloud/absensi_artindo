@extends('layouts.app')

@push('styles')
<style>
    /* ================= FILTER & TASK CARD (Kelola Kegiatan) ================= */

    .filter-btn {
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 15px 40px;
        background: rgba(255, 255, 255, 0.03);
        cursor: pointer;
    }

    .task-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 18px;
        margin-bottom: 15px;
    }

    .time {
        min-width: 110px;
        border-left: 3px solid #65c7ff;
        padding-left: 15px;
    }

    .task-title {
        font-size: 20px;
    }

    .task-action i {
        font-size: 22px;
        margin-left: 15px;
        cursor: pointer;
    }

    /* ================= STAT CARDS (Dashboard) ================= */

    .stat-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 22px 24px;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .stat-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .stat-icon-blue {
        background: rgba(46, 168, 255, 0.15);
        color: #2ea8ff;
    }

    .stat-icon-green {
        background: rgba(64, 214, 148, 0.15);
        color: #40d694;
    }

    .stat-icon-orange {
        background: rgba(255, 176, 66, 0.15);
        color: #ffb042;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
    }

    .stat-label {
        color: #9aa4bf;
        font-size: 14px;
    }

    /* ================= MODAL ================= */

    .custom-modal {
        background: #162544;
        color: white;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .custom-input {
        background: #07132b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: white;
        padding: 14px;
    }

    .custom-input:focus {
        background: #07132b;
        color: white;
        border-color: #3bbcff;
        box-shadow: none;
    }

    .custom-input::placeholder {
        color: #7d8aa5;
    }

    .modal-icon {
        width: 50px;
        height: 50px;
        background: rgba(59, 188, 255, 0.15);
        border: 1px solid #3bbcff;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3bbcff;
        font-size: 22px;
    }

    .btn-save {
        background: #42c8ff;
        color: black;
        border: none;
        padding: 10px 20px;
        font-weight: 600;
        border-radius: 8px;
    }

    .btn-save:hover {
        background: #2fbfff;
    }

    /* ================= SUCCESS MODAL ================= */

    .success-modal {
        background: #2f343d;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: white;
    }

    .success-icon {
        width: 82px;
        height: 82px;
        border-radius: 14px;
        background: rgba(89, 199, 255, 0.08);
        border: 1px solid rgba(89, 199, 255, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: auto;
        font-size: 42px;
        color: #72d0ff;
    }

    .success-title {
        font-size: 20px;
        font-weight: 600;
    }

    .success-text {
        color: #bcc3d1;
        font-size: 15px;
        line-height: 1.7;
    }

    .btn-report {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #d0d7e7;
        padding: 12px;
    }

    .btn-report:hover {
        background: rgba(255, 255, 255, 0.04);
        color: white;
    }

    .btn-add {
        background: #71d0ff;
        color: #07132b;
        border: none;
        padding: 12px;
        font-weight: 600;
    }

    .btn-add:hover {
        background: #58c7ff;
    }

    /* ================= REPORT / TABLE (Laporan Absensi & Jadwal) ================= */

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

    .report-search {
        width: 260px;
        padding-left: 40px;
    }

    .search-icon {
        position: absolute;
        left: 14px;
        top: 11px;
        color: #7f8ca8;
    }

    .filter-input {
        background: #07132b !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: white !important;
        height: 46px;
        min-width: 250px;
        border-radius: 8px;
    }

    .filter-input:focus {
        box-shadow: none !important;
        border-color: #42c8ff !important;
    }

    .btn-download {
        background: #72c8ff;
        color: #07132b;
        border: none;
        font-weight: 600;
        padding: 11px 18px;
        border-radius: 8px;
    }

    .btn-download:hover {
        background: #58c3ff;
    }

    .custom-table {
        color: white;
        --bs-table-bg: transparent;
        --bs-table-color: white;
        margin-bottom: 0;
    }

    .table-responsive {
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        color: white;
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

    .table-footer {
        padding: 20px 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: #7f8ca8;
        font-size: 13px;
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

    /* ================================================================= */
    /* ============ DIAMBIL DARI KARYAWAN_LAYOUT (shared styles) ======== */
    /* ================================================================= */

    .title {
        font-size: 2rem;
        font-weight: 700;
    }

    /* ================= GREETING CARD (Dashboard/Absensi Karyawan) ================= */

    .greeting-card {
        background: linear-gradient(135deg, rgba(46, 168, 255, 0.15), rgba(46, 168, 255, 0.03));
        border: 1px solid rgba(46, 168, 255, 0.2);
        border-radius: 14px;
        padding: 26px 28px;
    }

    .greeting-title {
        font-size: 22px;
        font-weight: 700;
    }

    .greeting-meta {
        color: #9aa4bf;
        font-size: 24px;
    }

    /* ================= STATUS / SUMMARY CARDS ================= */

    .status-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 20px;
        flex: 1;
    }

    .status-card .status-label {
        color: #9aa4bf;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .status-card .status-value {
        font-size: 22px;
        font-weight: 700;
    }

    .btn-absen {
        background: #42c8ff;
        color: #07132b;
        border: none;
        font-weight: 600;
        padding: 12px 22px;
        border-radius: 8px;
    }

    .btn-absen:hover {
        background: #2fbfff;
        color: #07132b;
    }
</style>
@endpush

@section('content')
    @include('sidebar.admin_sidebar')

    <div class="main-content">
        @yield('page')
    </div>
@endsection