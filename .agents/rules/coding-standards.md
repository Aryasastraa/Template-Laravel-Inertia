---
trigger: always_on
---

# Coding Standards (`{{PROJECT_NAME}}`)

1. **Clean Code, DRY & Pemisahan Logika Murni:**
   - Dilarang menduplikasi kode atau query logic (DRY).
   - Gunakan Service Layer (`app/Modules/{Module}/Services/`) untuk transaksi database dan operasi bisnis.
   - Controller hanya menangani input/output HTTP (< 80 baris).
   - **Zero UI in Business Logic:** Dilarang menyelipkan elemen visual (CSS class, HTML, icon, warna) di Model, Service, Job, atau migration.
   - Perhitungan bisnis kritis adalah otoritas Service backend; jangan percayakan hanya pada frontend.
2. **Format Response & Timestamp:** timestamp publik dalam ISO-8601 UTC; URL aset publik via `asset()`.
3. **Testing & Database:** gunakan database yang sama jenisnya dengan produksi untuk test bisnis utama; data awal lewat Seeder, bukan Tinker.
4. **Modul:** gunakan `php artisan make:module`; jangan membuat controller/model di `app/Http` atau `app/Models` untuk fitur bisnis.
