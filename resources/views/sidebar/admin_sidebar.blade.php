<div class="sidebar d-flex flex-column justify-content-between">

    <div>

        <div class="logo">
            ARTINDO
        </div>

        <!-- Dashboard -->
        <a href="/admin/dashboard" class="menu-item {{ request()->is('admin/dashboard') ? 'menu-active' : '' }}">
            <i class="bi bi-calendar-event"></i>
            Dashboard
        </a>

        <!-- Kelola Karyawan -->
        <a href="/admin/kelola-karyawan"
            class="menu-item {{ request()->is('admin/kelola-karyawan') ? 'menu-active' : '' }}">
            <i class="bi bi-grid"></i>
            Kelola Karyawan
        </a>

        <!-- Kelola Kegiatan -->
        <a href="/admin/kelola-kegiatan"
            class="menu-item {{ request()->is('admin/kelola-kegiatan') ? 'menu-active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            Kelola Kegiatan
        </a>

        <!-- Kelola Absensi -->
        <a href="/admin/kelola-absensi"
            class="menu-item {{ request()->is('admin/kelola-absensi') ? 'menu-active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            Kelola Absensi
        </a>

        <hr class="text-secondary my-2">

        <!-- Absensi Saya -->
        <a href="{{ route('karyawan.absensi.index') }}"
            class="menu-item {{ request()->is('absensi') ? 'menu-active' : '' }}">
            <i class="bi bi-check2-square"></i>
            Absensi Saya
        </a>

    </div>

    <!-- Logout + Titik Tiga -->
    <div class="p-3">
        <div class="d-flex align-items-center gap-2">

            <form action="{{ route('logout') }}" method="POST" class="flex-fill">
                @csrf
                <button type="submit" class=" menu-item border-0 bg-transparent w-100 text-start">
                    <i class="bi bi-box-arrow-left"></i>
                    Logout
                </button>
            </form>

            <div class="sidebar-more-wrapper position-relative">
                <button type="button" class="sidebar-more-btn" id="sidebarMoreBtn">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <div class="sidebar-more-menu" id="sidebarMoreMenu">
                    @if (!auth()->user()->reset_password)
                        <button type="button" class="sidebar-more-item" data-bs-toggle="modal"
                            data-bs-target="#resetPasswordAkunModal">
                            <i class="bi bi-shield-lock"></i>
                            Reset Password
                        </button>
                    @else
                        <div class="sidebar-more-item sidebar-more-item-disabled">
                            <i class="bi bi-check2-circle"></i>
                            Sudah Direset
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</div>


<!-- ================= MODAL: RESET PASSWORD AKUN ================= -->
<div class="modal fade" id="resetPasswordAkunModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content custom-modal">

            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="modal-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h5 class="mb-0">Reset Password</h5>
                        <small class="text-secondary">Buat password baru untuk akun Anda</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('profile.reset_password') }}" id="resetPasswordAkunForm">
                @csrf
                <div class="modal-body">

                    <p class="text-secondary small mb-3">
                        Reset password ini hanya bisa dilakukan <strong class="text-white">satu kali</strong>.
                        Pastikan Anda mengingat password baru setelah ini.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger bg-danger-subtle border-0 text-danger small mb-3">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label text-secondary small">Password Baru</label>
                        <input type="password" name="password" id="newPasswordInput" class="form-control filter-input"
                            placeholder="Minimal 8 karakter" required minlength="8">
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-secondary small">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="confirmPasswordInput"
                            class="form-control filter-input" placeholder="Ulangi password baru" required
                            minlength="8">
                    </div>

                    <div class="small text-danger" id="passwordMismatchWarning" style="display:none;">
                        Konfirmasi password tidak cocok.
                    </div>

                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-report" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-save">Simpan Password</button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('styles')
    <style>
        .sidebar-more-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #9aa4bf;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .sidebar-more-btn:hover {
            color: #fff;
            border-color: rgba(66, 200, 255, 0.4);
        }

        .sidebar-more-menu {
            position: absolute;
            bottom: calc(100% + 8px);
            right: 0;
            background: #131a2c;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            min-width: 180px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            padding: 6px;
            display: none;
            z-index: 50;
        }

        .sidebar-more-menu.show {
            display: block;
        }

        .sidebar-more-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            background: transparent;
            border: none;
            color: #cdd3e0;
            font-size: 14px;
            padding: 10px 12px;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s ease;
        }

        .sidebar-more-item:hover {
            background: rgba(66, 200, 255, 0.1);
            color: #fff;
        }

        .sidebar-more-item-disabled {
            color: #4a5164;
            cursor: not-allowed;
        }

        .sidebar-more-item-disabled:hover {
            background: transparent;
            color: #4a5164;
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const moreBtn = document.getElementById('sidebarMoreBtn');
            const moreMenu = document.getElementById('sidebarMoreMenu');

            if (moreBtn && moreMenu) {
                moreBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    moreMenu.classList.toggle('show');
                });

                document.addEventListener('click', function(e) {
                    if (!moreMenu.contains(e.target) && !moreBtn.contains(e.target)) {
                        moreMenu.classList.remove('show');
                    }
                });
            }

            const newPass = document.getElementById('newPasswordInput');
            const confirmPass = document.getElementById('confirmPasswordInput');
            const warning = document.getElementById('passwordMismatchWarning');
            const resetForm = document.getElementById('resetPasswordAkunForm');

            if (resetForm) {
                resetForm.addEventListener('submit', function(e) {
                    if (newPass.value !== confirmPass.value) {
                        e.preventDefault();
                        warning.style.display = 'block';
                    } else {
                        warning.style.display = 'none';
                    }
                });
            }

            @if ($errors->any())
                const resetModalEl = document.getElementById('resetPasswordAkunModal');
                if (resetModalEl) {
                    const resetModal = new bootstrap.Modal(resetModalEl);
                    resetModal.show();
                }
            @endif
        });
    </script>
@endpush
