# Arsitektur Keamanan

- **Autentikasi:** (isi: session/Sanctum/Passport, MFA bila ada)
- **Otorisasi:** Spatie Permission; permission dibentuk dari `Module::abilities()` dan disinkronkan via `php artisan module:sync-permissions`. Policy didaftarkan lewat `Module::policies()`.
- **Data at rest:** (isi: enkripsi kolom sensitif, private disk)
- **Data in transit:** HTTPS wajib, HSTS.
- **Audit:** (isi: tabel/paket audit log yang dipakai)
- **Secret & konfigurasi:** `.env` tidak masuk Git; rotasi berkala.
