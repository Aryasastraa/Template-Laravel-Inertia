# Requirement Keamanan

| ID | Requirement | Prioritas |
| :- | :---------- | :-------- |
| SEC-01 | Autentikasi untuk seluruh endpoint non-publik | Wajib |
| SEC-02 | Otorisasi per aksi via Policy + Spatie Permission (`{module}.{ability}`) | Wajib |
| SEC-03 | Anti-IDOR: akses data divalidasi server-side (kepemilikan/tenant) | Wajib |
| SEC-04 | Validasi input via FormRequest; tidak ada SQL mentah dari input | Wajib |
| SEC-05 | Secret hanya di `.env`/secret manager | Wajib |
| SEC-06 | Berkas sensitif di private disk + signed URL | Wajib bila ada upload |
| SEC-07 | Audit trail untuk perubahan data sensitif | Wajib bila ada data personal |
| SEC-08 | Rate limit pada login dan endpoint sensitif | Wajib |
| SEC-09 | Kepatuhan regulasi data pribadi yang berlaku (mis. UU PDP) | Sesuai proyek |
