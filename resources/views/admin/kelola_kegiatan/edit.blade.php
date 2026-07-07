@extends('layouts.admin_layout')

@section('title', 'Edit Jadwal Kegiatan')

@section('page')
<div class="report-card">

    <div class="report-header d-flex justify-content-between align-items-center">
        <h2 class="report-title mb-0">Edit Jadwal Kegiatan</h2>

        <a href="{{ route('admin.kelola_kegiatan.index') }}" class="btn btn-report">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

    <div class="p-4">

        @if ($errors->any())
            <div class="alert alert-danger bg-danger-subtle border-0 text-danger mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.kelola_kegiatan.update', $kegiatan->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-12">
                    <label class="form-label text-secondary">Nama Kegiatan</label>
                    <input type="text" name="judul" class="form-control custom-input"
                           value="{{ old('judul', $kegiatan->judul) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control custom-input"
                           value="{{ old('tanggal', $kegiatan->tanggal->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Waktu Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control custom-input"
                           value="{{ old('jam_mulai', \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i')) }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Waktu Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control custom-input"
                           value="{{ old('jam_selesai', \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i')) }}" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label text-secondary">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control custom-input">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.kelola_kegiatan.index') }}" class="btn btn-report">Batal</a>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-1"></i>
                    Update Jadwal
                </button>
            </div>

        </form>

        <!-- INFO PROGRES KARYAWAN (read-only, assign lewat modal di halaman index) -->
        <hr class="my-4" style="border-color: rgba(255,255,255,0.08)">

        <h6 class="text-secondary text-uppercase mb-3" style="font-size: 12px; letter-spacing: .5px;">
            Progres Karyawan yang Ditugaskan
        </h6>

        @forelse ($kegiatan->kegiatanUsers as $ku)
            @php
                $badgeClass = match ($ku->status) {
                    'Selesai' => 'status-badge-green',
                    'Berjalan' => 'status-badge-orange',
                    default => 'status-badge-secondary',
                };
            @endphp
            <div class="d-flex align-items-center justify-content-between py-2"
                 style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                <span class="text-white">{{ $ku->user->name }}</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="status-badge {{ $badgeClass }}">{{ $ku->status }}</span>
                    @if ($ku->status === 'Selesai')
                        <small class="text-secondary">{{ $ku->ketepatan }}</small>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-secondary mb-0">
                Belum ada karyawan yang ditugaskan. Gunakan tombol
                <i class="bi bi-people"></i> di halaman daftar kegiatan untuk assign.
            </p>
        @endforelse

    </div>

</div>
@endsection

@push('styles')
<style>
    .status-badge-secondary {
        background: rgba(255, 255, 255, 0.08);
        color: #a9b4c9;
    }
</style>
@endpush