# Checklist Sebelum Menyelesaikan Tugas (Wajib bagi AI Agent)

Sebelum menyatakan pekerjaan selesai, pastikan:
- [ ] Mengikuti struktur modul (`AGENTS.md` §1) dan tidak membuat folder kosong.
- [ ] Controller ramping, logika di Service, validasi di FormRequest.
- [ ] Tidak ada akses langsung ke Model/tabel modul lain (`01-domain-driven-design.md`).
- [ ] Tidak ada nested kontrol alur > 2 level; memakai guard clause (`08-clean-code-anti-arrow.md`).
- [ ] Query tidak punya side-effect; Command tidak dicampur dengan Query (`06-cqs.md`).
- [ ] Tidak ada abstraksi/fitur spekulatif (YAGNI) dan tidak ada duplikasi ≥ 3 kali (DRY) (`04-dry-kiss-yagni.md`).
- [ ] Tidak ada magic string/number; nilai domain memakai `enum`/value object.
- [ ] Mutasi multi-tabel dalam `DB::transaction()`; aksi data sensitif tercatat di audit log (`AGENTS.md` §7, §8).
- [ ] Ada test untuk jalur sukses dan gagal; `doc/test/` diperbarui bila ada skenario baru.
- [ ] `doc/plan/` diperbarui bila ada perubahan lingkup/keputusan.
- [ ] Jika aturan bertentangan, utamakan: **Keamanan/Keselamatan Data (§7–8) > Aturan Struktur (§1–6) > Prinsip Desain (folder `.agents/`)**, dan jelaskan trade-off kepada pengguna.
