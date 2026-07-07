@extends('layouts.admin_layout')

@section('title', 'Edit Karyawan')

@section('page')

    <div class="report-card">

        <!-- HEADER -->
        <div class="report-header d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.kelola_karyawan.index') }}" class="text-white">
                    <i class="bi bi-arrow-left fs-4"></i>
                </a>
                <h2 class="report-title mb-0">
                    Edit Karyawan
                </h2>
            </div>

        </div>

        <!-- BODY -->
        <div class="p-4">

            <form method="POST" action="{{ route('admin.kelola_karyawan.update', $karyawan->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control custom-input rounded-3"
                            value="{{ old('name', $karyawan->name) }}">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Email</label>
                        <input type="email" name="email" class="form-control custom-input rounded-3"
                            value="{{ old('email', $karyawan->email) }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">No. HP</label>
                        <input type="text" name="nohp" class="form-control custom-input rounded-3"
                            value="{{ old('nohp', $karyawan->nohp) }}">
                        @error('nohp')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Jabatan</label>
                        <select name="jabatan" class="form-select custom-input rounded-3">
                            <option value="Staff Lapangan" {{ $karyawan->jabatan == 'Staff Lapangan' ? 'selected' : '' }}>
                                Staff Lapangan</option>
                            <option value="Supervisor" {{ $karyawan->jabatan == 'Supervisor' ? 'selected' : '' }}>Supervisor
                            </option>
                            <option value="Staff Gudang" {{ $karyawan->jabatan == 'Staff Gudang' ? 'selected' : '' }}>Staff
                                Gudang</option>
                        </select>
                        @error('jabatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Role</label>
                        <select name="role" class="form-select custom-input rounded-3">
                            <option value="karyawan" {{ $karyawan->role == 'karyawan' ? 'selected' : '' }}>Karyawan
                            </option>
                            <option value="admin" {{ $karyawan->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                        @error('role')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-secondary mb-2">Status</label>
                        <select name="status" class="form-select custom-input rounded-3">
                            <option value="aktif" {{ $karyawan->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ $karyawan->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <small class="text-secondary">
                            <i class="bi bi-info-circle me-1"></i>
                            Gunakan fitur <strong>Reset Password</strong> pada halaman daftar karyawan untuk mengganti
                            password.
                        </small>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.kelola_karyawan.index') }}" class="btn btn-report">Batal</a>
                    <button type="submit" class="btn btn-save">Simpan Perubahan</button>
                </div>

            </form>

        </div>

    </div>

@endsection
