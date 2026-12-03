# Deploy

## Prasyarat
- PHP sesuai `composer.json`, ekstensi yang dibutuhkan, database, queue worker, scheduler (cron).
- `.env` produksi diisi dari secret manager; `APP_DEBUG=false`, `APP_ENV=production`.

## Langkah Rilis
1. Backup database (lihat `backup-restore.md`).
2. `composer install --no-dev --optimize-autoloader`
3. `php artisan migrate --force` (**jangan** `migrate:fresh`).
4. `php artisan module:sync-permissions`
5. `php artisan optimize` (config, route, event, view cache)
6. Restart queue worker: `php artisan queue:restart`
7. Smoke test: halaman/endpoint health check.

## Rollback
- Kembalikan release sebelumnya; jalankan `migrate:rollback --step=N` hanya jika migrasi terakhir aman di-rollback, atau restore backup.
