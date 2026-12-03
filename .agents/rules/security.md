---
trigger: always_on
---

# 🛡️ Keamanan Sistem (`{{PROJECT_NAME}}`)

## 1. Akses & Anti-IDOR
- Setiap endpoint yang mengakses data entitas WAJIB memverifikasi hak akses lewat Laravel Policy (`$this->authorize(...)`) dan Spatie Permission (`{module}.{ability}`), serta tenant scope bila multi-tenant.
- Dilarang mempercayai ID dari request tanpa validasi server-side.

## 2. Secrets
- Dilarang hardcode password/API key/private key. Baca dari `config()` yang bersumber dari `.env`.
- `.env` dilarang dihapus, ditimpa tanpa konfirmasi, atau di-commit.

## 3. Injeksi & Input
- Validasi lewat `FormRequest` terdedikasi.
- Dilarang SQL mentah dengan penggabungan string; gunakan binding/Eloquent.
- Escape keluaran HTML/teks untuk mencegah XSS.

## 4. Penyimpanan Berkas
- Berkas sensitif di private disk, bukan `public/`. Akses lewat endpoint terproteksi atau temporary signed URL berumur pendek.

## 5. Audit Trail
- Penambahan/perubahan/penghapusan data sensitif atau personal dicatat (siapa, kapan, nilai sebelum/sesudah, IP).
- Jika proyek memproses data pribadi, patuhi regulasi yang berlaku (mis. UU PDP) dan dokumentasikan di `doc/security/`.
