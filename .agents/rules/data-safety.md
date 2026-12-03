---
trigger: always_on
---

# 🛑 Keselamatan Data & Larangan Penghapusan Tanpa Izin (`{{PROJECT_NAME}}`)

## 1. Larangan Mutlak Penghapusan Database
1. **DILARANG KERAS** menjalankan secara sepihak: `php artisan migrate:fresh`, `migrate:reset`, `db:wipe`, SQL `DROP DATABASE`, `DROP TABLE`, `TRUNCATE`, atau `DELETE FROM ...` tanpa filter spesifik.
2. **Prosedur wajib:** beri peringatan tertulis tentang dampak data yang hilang, lalu tunggu konfirmasi tertulis eksplisit dari pengguna.

## 2. Penanganan Berkas
1. **DILARANG** menghapus kode (`app/`, `resources/`, `routes/`, `database/migrations/`, `config/`), storage pengguna, atau `.env` tanpa persetujuan.
2. Jika perlu menghapus berkas, sebutkan daftar path dan alasannya dulu. Jangan memakai perintah hapus rekursif pada direktori root/penting tanpa verifikasi.

## 3. Manipulasi Data Massal
1. Migrasi data, seeding, dan update massal dibungkus `DB::transaction()` dengan rollback otomatis.
2. Entitas yang punya riwayat/relasi penting memakai `SoftDeletes`, bukan hard delete.
