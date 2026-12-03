# Backup & Restore

- **Frekuensi:** harian penuh + sebelum setiap rilis. Simpan minimal 7 harian dan 4 mingguan, di lokasi terpisah dari server aplikasi.
- **Cakupan:** database dan storage (`storage/app/private`).
- **Backup:** `mysqldump --single-transaction --routines <db> | gzip > backup-$(date +%F).sql.gz`
- **Restore (di lingkungan staging dulu):** `gunzip -c backup.sql.gz | mysql <db>`
- **Uji restore** minimal sekali per kuartal dan catat hasilnya di bawah.

| Tanggal | Backup yang diuji | Hasil | Catatan |
| :------ | :---------------- | :---- | :------ |
