# Strategi Test

## Piramida
| Level | Alat | Target |
| :---- | :--- | :----- |
| Unit | Pest | Service/formula/value object tanpa HTTP |
| Feature | Pest + `RefreshDatabase` | Endpoint, policy, validasi, transaksi |
| E2E (opsional) | Playwright | Alur kritis end-to-end bila ada frontend |

## Aturan
- Setiap use case baru di `Services/` punya test jalur sukses **dan** jalur gagal utama.
- Formula kritis (uang, pajak, stok, otorisasi) wajib punya test dengan batas nilai (boundary).
- Test otorisasi: pengguna tanpa permission harus ditolak (403), pengguna lain tidak boleh mengakses data milik orang lain (anti-IDOR).
- Gunakan database test terpisah; **jangan** menjalankan test pada database produksi/dev berisi data nyata.
- Data awal lewat Seeder/Factory, bukan Tinker.

## Perintah
```bash
php artisan test                    # semua test
php artisan test --filter=NamaTest  # satu test
./vendor/bin/pint --test            # cek gaya kode
```

## Definition of Done
Test hijau, lint hijau, `doc/test/` dan `doc/plan/` diperbarui, checklist `.agents/architecture/09-checklist.md` terpenuhi.
