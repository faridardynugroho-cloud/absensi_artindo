# Artindo — Sistem Absensi dan Manajemen Kegiatan Karyawan

Aplikasi web untuk mencatat kehadiran karyawan, memproses pengajuan izin atau sakit, dan mengatur jadwal kegiatan, lengkap dengan laporan PDF dan Excel untuk admin.

## Latar Belakang

Pencatatan absensi manual sulit direkap dan rawan salah. Artindo memusatkan proses itu di satu aplikasi: karyawan absen atau mengajukan izin sendiri, admin menyetujui dan memantau, dan rekap bisa diunduh kapan saja.

## Tentang Project

Project yang saya kerjakan sendiri dari awal sampai akhir: perancangan database, backend, tampilan, hingga fitur export laporan.

## Fitur

### Karyawan
- Absen hadir, atau ajukan izin/sakit disertai alasan
- Ringkasan kehadiran bulan berjalan (hadir, sakit, izin, alpha)
- Riwayat absensi dengan paginasi
- Jadwal kegiatan yang ditugaskan, dengan penanda kegiatan selesai
- Reset password mandiri (satu kali)

### Admin
- **Dashboard:** kartu statistik, tabel absensi hari ini, dan kegiatan terdekat
- **Kelola Karyawan:** tambah, ubah, hapus, pencarian, nonaktifkan akun, dan reset password ke default
- **Kelola Absensi:** filter tanggal, karyawan, dan status (termasuk "belum absen"), detail, setujui atau tolak pengajuan, export PDF dan Excel
- **Kelola Kegiatan:** buat jadwal, tugaskan ke semua karyawan atau yang dipilih, export PDF dan Excel

## Aturan Bisnis

| Area | Ketentuan |
|---|---|
| Batas absen | Absen hanya bisa sampai pukul 17.00 |
| Jam kerja | Jam masuk dan pulang tercatat tetap (08.00 dan 17.00), bukan dari waktu klik |
| Satu hari satu catatan | Setiap karyawan hanya punya satu catatan absensi per tanggal |
| Izin/sakit | Berstatus `pending` sampai admin memutuskan |
| Penolakan | Pengajuan yang ditolak dihapus, sehingga karyawan dapat mengajukan ulang untuk tanggal yang sama |
| Alpha | Dicatat otomatis saat karyawan membuka halaman absensi setelah pukul 17.00 tanpa catatan |
| Persetujuan | Admin tidak dapat menyetujui atau menolak pengajuan miliknya sendiri |
| Akun nonaktif | Tidak dapat login, dan sesi yang sedang aktif langsung diakhiri |
| Reset password | Karyawan hanya boleh reset sendiri satu kali; selanjutnya lewat admin |

## Peran Pengguna

| Peran | Akses |
|---|---|
| `admin` | Dashboard, kelola karyawan, absensi, kegiatan, serta absensi pribadi |
| `karyawan` | Dashboard, absensi, dan jadwal kegiatan |

Akses dibatasi middleware berlapis: `auth`, `active` (akun aktif), `role`, dan `prevent-back-history` (mencegah halaman lama tampil lewat tombol kembali setelah logout).

## Struktur Data

```mermaid
erDiagram
    USERS ||--o{ ABSENSIS : mencatat
    USERS ||--o{ KEGIATANS : membuat
    USERS ||--o{ KEGIATAN_USERS : ditugaskan
    KEGIATANS ||--o{ KEGIATAN_USERS : memiliki

    USERS {
        bigint id PK
        string email UK
        enum role "admin, karyawan"
        enum status "aktif, nonaktif"
        boolean reset_password
    }
    ABSENSIS {
        bigint id PK
        bigint user_id FK
        date tanggal
        enum status "hadir, pending, izin, sakit, alpha, ditolak"
        enum jenis_pengajuan "izin, sakit"
        bigint approved_by FK
    }
    KEGIATANS {
        bigint id PK
        string judul
        date tanggal
        enum assign_type "semua, pilih"
        bigint dibuat_oleh FK
    }
    KEGIATAN_USERS {
        bigint kegiatan_id FK
        bigint user_id FK
        timestamp completed_at
    }
```

Kombinasi `user_id` + `tanggal` pada `absensis` dan `kegiatan_id` + `user_id` pada `kegiatan_users` dijaga unik di level database.

## Teknologi

| Kebutuhan | Teknologi |
|---|---|
| Framework | Laravel 11, PHP 8.2+ |
| Tampilan | Blade, Bootstrap |
| Database | MySQL |
| Export PDF | barryvdh/laravel-dompdf |
| Export Excel | maatwebsite/excel |
| Build aset | Vite |

## Struktur Kode

```
app/
├── Exports/                 export Excel
├── Http/
│   ├── Controllers/
│   │   ├── Admin/           dashboard, karyawan, absensi, kegiatan
│   │   ├── Karyawan/        dashboard, absensi, jadwal kegiatan
│   │   └── Auth/            login
│   └── Middleware/          role, status aktif, anti-cache
└── Models/                  User, Absensi, Kegiatan, KegiatanUser
resources/views/
├── admin/                   halaman admin
├── karyawan/                halaman karyawan
├── layouts/                 layout per peran
└── sidebar/                 navigasi per peran
```

## Menjalankan Project

Kebutuhan: PHP 8.2+, Composer, Node.js, dan MySQL.

```bash
git clone https://github.com/faridardynugroho-cloud/absensi_artindo.git
cd absensi_artindo
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `project_absensi` (atau sesuaikan `DB_DATABASE` di `.env`), lalu:

```bash
php artisan migrate
php artisan db:seed --class=UserSeeder
npm run build
php artisan serve
```

Buka `http://localhost:8000/login`. Akun admin awal ada di `database/seeders/UserSeeder.php`; segera ganti passwordnya setelah login pertama.

## Catatan Penggunaan

Tampilan dirancang untuk layar desktop. Pada browser mobile, aplikasi meminta pengguna mengaktifkan mode "Situs Versi Desktop".

## Rencana Pengembangan

- Tampilan responsif untuk perangkat mobile
- Pencatatan jam absen berdasarkan waktu sebenarnya
- Penandaan alpha otomatis lewat scheduler, bukan saat halaman dibuka
- Pengujian otomatis untuk alur absensi dan persetujuan

## Kontak

[ISI nama lengkap] — [ISI email] — [ISI LinkedIn]