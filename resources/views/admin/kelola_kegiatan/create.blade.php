@extends('layouts.admin_layout')

@section('title', 'Tambah Jadwal Kegiatan')

@section('page')
<div class="report-card">

    <div class="report-header d-flex justify-content-between align-items-center">
        <h2 class="report-title mb-0">Tambah Jadwal Kegiatan</h2>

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

        <form method="POST" action="{{ route('admin.kelola_kegiatan.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-12">
                    <label class="form-label text-secondary">Nama Kegiatan</label>
                    <input type="text" name="judul" class="form-control custom-input"
                           value="{{ old('judul') }}" placeholder="Contoh: Audit Keamanan Sistem Q3" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control custom-input"
                           value="{{ old('tanggal') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Waktu Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control custom-input"
                           value="{{ old('jam_mulai') }}" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label text-secondary">Waktu Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control custom-input"
                           value="{{ old('jam_selesai') }}" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label text-secondary">Deskripsi</label>
                    <textarea name="deskripsi" rows="4" class="form-control custom-input"
                              placeholder="Deskripsi singkat kegiatan (opsional)">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- ASSIGN KARYAWAN -->
                <div class="col-md-12">
                    <label class="form-label text-secondary d-block">Tugaskan ke</label>

                    <div class="radio-card-group mb-3">
                        <div class="radio-card">
                            <input type="radio" name="assign_type" id="assign_semua"
                                   value="semua" {{ old('assign_type', 'semua') == 'semua' ? 'checked' : '' }}>
                            <label for="assign_semua">
                                <i class="bi bi-people-fill"></i>
                                Semua Karyawan
                            </label>
                        </div>
                        <div class="radio-card">
                            <input type="radio" name="assign_type" id="assign_pilih"
                                   value="pilih" {{ old('assign_type') == 'pilih' ? 'checked' : '' }}>
                            <label for="assign_pilih">
                                <i class="bi bi-person-check-fill"></i>
                                Pilih Karyawan
                            </label>
                        </div>
                    </div>

                    <div id="karyawanCheckboxWrapper" class="checkbox-scroll-list" style="display: none;">
                        @foreach ($karyawanList as $karyawan)
                            <div class="checkbox-card">
                                <input type="checkbox" name="karyawan_ids[]"
                                       value="{{ $karyawan->id }}" id="karyawan_{{ $karyawan->id }}"
                                       {{ in_array($karyawan->id, old('karyawan_ids', [])) ? 'checked' : '' }}>
                                <label for="karyawan_{{ $karyawan->id }}">{{ $karyawan->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.kelola_kegiatan.index') }}" class="btn btn-report">Batal</a>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-1"></i>
                    Simpan Jadwal
                </button>
            </div>

        </form>

    </div>

</div>
@endsection

@push('styles')
<style>
    /* ================= MODERN RADIO CARD ================= */
    .radio-card-group {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .radio-card {
        position: relative;
        flex: 1;
        min-width: 180px;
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

    .radio-card input:checked + label {
        border-color: #42c8ff;
        background: rgba(66, 200, 255, 0.1);
        color: #fff;
    }

    .radio-card input:checked + label::before {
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
        background: transparent;
    }

    .checkbox-card input:checked + label {
        border-color: #42c8ff;
        background: rgba(66, 200, 255, 0.1);
        color: #fff;
    }

    .checkbox-card input:checked + label::before {
        border-color: #42c8ff;
        background-color: #42c8ff;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='white'%3E%3Cpath d='M13.7 4.3a1 1 0 0 1 0 1.4l-6 6a1 1 0 0 1-1.4 0l-3-3a1 1 0 1 1 1.4-1.4L7 9.6l5.3-5.3a1 1 0 0 1 1.4 0z'/%3E%3C/svg%3E");
        background-position: center;
        background-size: 12px;
        background-repeat: no-repeat;
    }
</style>
@endpush

@push('scripts')
<script>
    const wrapper = document.getElementById('karyawanCheckboxWrapper');
    const radios = document.querySelectorAll('input[name="assign_type"]');

    function toggleWrapper() {
        const selected = document.querySelector('input[name="assign_type"]:checked').value;
        wrapper.style.display = selected === 'pilih' ? 'flex' : 'none';
    }

    radios.forEach(r => r.addEventListener('change', toggleWrapper));
    toggleWrapper();
</script>
@endpush