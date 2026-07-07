@extends('layouts.app')

@push('styles')
<style>
    /* ================= TASK CARD (Jadwal Kegiatan Karyawan) ================= */

        .title {
        font-size: 2rem;
        font-weight: 700;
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

    /* ================= GREETING CARD (Dashboard Karyawan) ================= */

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
    @include('sidebar.karyawan_sidebar')

    <div class="main-content">
        @yield('page')
    </div>
@endsection