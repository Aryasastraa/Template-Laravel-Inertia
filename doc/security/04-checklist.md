# Checklist Keamanan Sebelum Rilis

- [ ] `APP_DEBUG=false`, `APP_KEY` terisi, `.env` tidak ada di repo
- [ ] Semua route non-publik memakai middleware `auth` dan `authorize`/Policy
- [ ] Tidak ada IDOR: akses by-ID dicek kepemilikan/tenant
- [ ] Semua input melalui FormRequest; tidak ada `DB::raw` dari input
- [ ] Rate limit aktif di login & endpoint sensitif
- [ ] Berkas sensitif di private disk, akses via signed URL
- [ ] Audit trail aktif untuk data sensitif
- [ ] `composer audit` bersih (atau risiko diterima & dicatat)
- [ ] Backup terbaru teruji restore
