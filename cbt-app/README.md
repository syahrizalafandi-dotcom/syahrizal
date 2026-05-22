# CBT App (Phase 1 - Core Architecture)

Pondasi awal aplikasi CBT berbasis PHP 8.3 + MySQL 8 dengan pendekatan modular MVC + front controller.

## Struktur Direktori

```text
cbt-app/
├── app/
│   ├── Core/               # Env, Router, Database, Base Controller
│   ├── Controllers/        # Auth/Admin/Teacher/Student
│   ├── Models/
│   ├── Views/
│   ├── Middleware/
│   ├── Services/           # Security, Analytics, Import/Export, WA
│   └── Helpers/
├── bootstrap/              # app bootstrap + DI container sederhana
├── config/
├── public/                 # index.php + .htaccess
├── routes/                 # web route definitions
├── database/
│   ├── migrations/
│   ├── erd/
│   ├── seeds/
│   └── factories/
├── storage/                # logs, sessions, uploads, exports
└── tests/
```

## Cakupan Phase 1

- Database relasional profesional untuk 3 role: admin, teacher, student.
- 19 tabel inti sesuai kebutuhan enterprise CBT.
- Foreign key ketat + referential action aman (`RESTRICT`, `CASCADE`, `SET NULL`).
- Index strategis untuk query kritis: login, scope ujian, sesi, jawaban, pelanggaran, antrean WA.
- Bootstrap aplikasi dasar: env loader, koneksi PDO, router, dan controller awal login.

## Menjalankan Project (XAMPP)

1. Copy `.env.example` ke `.env`.
2. Buat database: `cbt_app`.
3. Jalankan migrasi:
   ```bash
   mysql -u root -p cbt_app < database/migrations/001_init_schema.sql
   ```
4. Arahkan DocumentRoot ke `cbt-app/public`.

## Catatan Desain

- `users` dipisah dari profil `teachers`/`students` untuk autentikasi terpusat.
- `exam_sessions` + `violations` menjadi pondasi anti-cheat dan lock exam otomatis.
- `analytics`, `remedials`, `enrichments` disiapkan untuk Phase 6 (analitik pendidikan).
- `wa_logs` disiapkan untuk queue/retry integrasi WhatsApp di Phase 7.


## Status Kesiapan

- ✅ Sudah siap dipakai sebagai pondasi pengembangan: bisa boot, routing, login, dashboard, logout.
- ✅ Keamanan dasar aktif: PDO prepared statements, password_verify, CSRF token, session timeout, session regeneration.
- ⚠️ Modul fase lanjut (admin panel lengkap, engine ujian realtime, anti-cheat frontend, analitik penuh, WA queue worker) dilanjutkan di Phase 2-8.

## Quick Start

```bash
cp .env.example .env
composer install
mysql -u root -p cbt_app < database/migrations/001_init_schema.sql
```
