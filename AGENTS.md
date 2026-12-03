# Guidelines & Code Standards for AI Agents (`{{PROJECT_NAME}}`)

Dokumen ini berisi aturan permanen dan konvensi arsitektur proyek `{{PROJECT_NAME}}`.
**Seluruh AI Agent (Claude Code, Cursor, Copilot, Antigravity, dsb.) WAJIB mematuhi dokumen ini.** Dilarang mengubah arsitektur atau mengembalikan struktur ke gaya lama (`app/Http/Controllers` global, `app/Models` global).

---

## 1. Arsitektur Backend: Modular Monolith (`app/Modules/`)

- **Lokasi Domain:** Seluruh fitur bisnis berada di `app/Modules/{StudlyModuleName}/`.
- **Definisi Modul:** Setiap modul memiliki `Module.php` yang meng-extends `App\Core\Module\Module`.
- **Auto-Discovery:** Modul, route (`Routes/web.php`, `Routes/guest.php`, `Routes/api.php`), migration, policy, listener event, dan artisan command (`Console/*Command.php`) otomatis dimuat oleh `App\Core\Module\ModuleServiceProvider`. **JANGAN mendaftarkan route modul secara manual di root `routes/web.php`!**
- **Skinny Controllers:** Controller (`Http/Controllers/`) harus ramping (< 80 baris), hanya menangani request/response.
- **Service Layer:** Seluruh operasi database kompleks, `DB::transaction`, upload file, dan logika bisnis berada di `app/Modules/{Name}/Services/`.
- **FormRequest:** Validasi input WAJIB menggunakan `FormRequest` terdedikasi (`Http/Requests/`).
- **Lean Directory (Zero Placeholder):** DILARANG membuat atau membiarkan folder kosong tanpa kode aktif.
- **Scaffold:** Buat modul baru dengan `php artisan make:module {Name} --type=entity|flow|aggregator|utility`. Lihat daftar modul dengan `php artisan module:list`.
- **Permission:** Hak akses didefinisikan di `Module::abilities()` dengan format `{module_key}.{ability}`, disinkronkan ke Spatie Permission via `php artisan module:sync-permissions`.

### Matriks Keputusan Struktur Modul (`app/Modules/{Name}/`):

| Tipe Modul                | Contoh                         | `Database/` (`Migrations`, `Factories`) | `Models/`  | `Policies/` | `Services/` | `Http/`    |
| :------------------------ | :----------------------------- | :-------------------------------------: | :--------: | :---------: | :---------: | :--------: |
| **Domain CRUD / Entity**  | `Customer`, `Order`, `Product` | **Gunakan**                             | **Gunakan**| **Gunakan** | **Gunakan** | **Gunakan**|
| **Flow / Action**         | `Auth`                         | **HAPUS** (tabel di core)               | **HAPUS**  | **HAPUS**   | **Gunakan** | **Gunakan**|
| **Aggregator / View**     | `Dashboard`                    | **HAPUS**                               | **HAPUS**  | **HAPUS**   | **Gunakan** | **Gunakan**|
| **Utility / Integration** | `Export`, `Audit`, `Mailer`    | **HAPUS**                               | **HAPUS**  | **HAPUS**   | **Gunakan** | **Gunakan**|

---

## 2. Frontend (opsional, lihat dokumentasi stack frontend proyek)

Kit inti **backend only**. Frontend dipasang opsional lewat `install.ps1 -Frontend react-inertia`. Konvensi (berlaku untuk stack apa pun) sejajar dengan backend:

- Halaman per modul: `resources/js/modules/{kebab-module-key}/pages/`, komponen khusus modul di `components/`. Folder ini dibuat otomatis oleh `make:module` (pengecualian dari aturan *Lean Directory*: `.gitkeep` hanya bila belum ada halaman).
- Layout, komponen UI, dan helper bersama: `resources/js/core/` (layouts, components/ui, table, dsb.). DILARANG membuat `resources/js/Layouts/` atau `resources/js/components/`.
- Resolver Inertia: `Inertia::render('Order/Index')` → `resources/js/modules/order/pages/Index.tsx`.

Jika add-on **React + Inertia** terpasang (ada `resources/js/core/layouts/authenticated-layout.tsx`), WAJIB:

- **Tabel/list:** gunakan `@/core/components/table/data-table` (`<DataTable />`); dilarang `<table>` manual, `useReactTable` inline, atau loop baris di halaman. Aksi baris memakai `<RowActions />` dengan `ConfirmDialog`, bukan `confirm()` JavaScript. Paginasi ditangani `<DataTablePagination />`.
- **Form:** jika `Create.tsx` dan `Edit.tsx` berbagi field, ekstrak ke `modules/{module}/components/{module}-form.tsx`; kedua halaman hanya wrapper tipis (< 35 baris).
- **Komponen UI memakai `@base-ui/react`, bukan Radix.** Untuk tombol tautan pakai `render={<Link href={...} />}` atau prop `href`; DILARANG memakai `asChild`.
- **Tanpa logika bisnis di frontend:** kalkulasi kritis tetap di Service backend (§3). TypeScript tanpa `any`.
- Permission di UI lewat `usePermission()`; otorisasi sebenarnya tetap di Policy backend.

---

## 3. Pemisahan Logika Bisnis & Presentasi (Separation of Concerns)

- **Domain & Bisnis Murni:** `Services/`, `Models/`, `Actions/`, `Jobs/`, dan `Database/` WAJIB steril dari UI, CSS, HTML markup, atau status tampilan.
- **Return Service:** data murni (primitive, DTO, Eloquent Model/Collection, pagination object).
- **Formula Kritis** (uang, pajak, harga, stok, otorisasi bertingkat) WAJIB 100% di Service backend, BUKAN di frontend.
- **Controller** hanya mediator tipis (< 80 baris): delegasi ke Service, kembalikan response. **FormRequest** hanya memvalidasi tipe data dan integritas HTTP request.

---

## 4. Keselamatan Data & Larangan Penghapusan Tanpa Izin (Zero Unauthorized Destruction)

- **DILARANG KERAS** menjalankan `migrate:fresh`, `migrate:reset`, `db:wipe`, `DROP TABLE`, atau `TRUNCATE` tanpa konfirmasi tertulis eksplisit dari pengguna di chat.
- **DILARANG** menghapus berkas kode, migrasi, konfigurasi, atau storage data pengguna tanpa menginformasikan path berkas dan meminta izin terlebih dahulu.
- **Soft Delete:** Model domain yang menyimpan riwayat/relasi penting menggunakan `SoftDeletes`, bukan hard delete.
- **DB Transaction:** Mutasi multi-tabel wajib dibungkus `DB::transaction()`.
- Detail: `.agents/rules/data-safety.md`.

---

## 5. Keamanan Sistem

- **Anti-IDOR:** Akses data sensitif divalidasi server-side via Laravel Policy dan Spatie Permission (plus tenant scope bila multi-tenant).
- **Zero Raw Secrets:** Dilarang menaruh password, API key, atau secret di kode; baca dari `config()` yang bersumber dari `.env`.
- **Private Storage:** Berkas sensitif di private disk, diakses via signed temporary URL.
- **Audit Trail:** Perubahan data sensitif/personal dicatat ke audit log.
- Detail: `.agents/rules/security.md` dan `doc/security/`.

---

## 6. Dokumentasi Proyek (`doc/`)

Satu folder untuk semua dokumentasi non-kode:

| Folder          | Isi                                                                      |
| :-------------- | :----------------------------------------------------------------------- |
| `doc/plan/`     | Rencana, milestone, keputusan desain (ADR ringan)                        |
| `doc/test/`     | Strategi test, skenario/test case, hasil UAT                             |
| `doc/ops/`      | Deploy, backup & restore, monitoring, runbook insiden                    |
| `doc/security/` | Requirement, threat model, arsitektur & checklist keamanan               |

Perubahan fitur yang signifikan WAJIB memperbarui dokumen terkait di `doc/`.

---

## 7. Aturan Arsitektur & Desain (`.agents/architecture/`)

**Wajib dibaca dan dipatuhi** sebelum menulis atau mengubah kode:

| Berkas | Topik |
| :----- | :---- |
| [`01-domain-driven-design.md`](.agents/architecture/01-domain-driven-design.md) | DDD pragmatis: Bounded Context, Aggregate, Value Object, Domain Event |
| [`02-clean-architecture.md`](.agents/architecture/02-clean-architecture.md) | Layer & aturan dependensi |
| [`03-solid.md`](.agents/architecture/03-solid.md) | Prinsip SOLID |
| [`04-dry-kiss-yagni.md`](.agents/architecture/04-dry-kiss-yagni.md) | DRY, KISS, YAGNI |
| [`05-modular-low-coupling.md`](.agents/architecture/05-modular-low-coupling.md) | Modular, cohesion/coupling, Law of Demeter |
| [`06-cqs.md`](.agents/architecture/06-cqs.md) | Command–Query Separation |
| [`07-design-pattern.md`](.agents/architecture/07-design-pattern.md) | Design pattern yang disetujui |
| [`08-clean-code-anti-arrow.md`](.agents/architecture/08-clean-code-anti-arrow.md) | Anti arrow pattern & clean code |
| [`09-checklist.md`](.agents/architecture/09-checklist.md) | Checklist sebelum tugas dinyatakan selesai |

Prioritas jika aturan bertentangan: **Keamanan Data (§4–5) > Struktur (§1–3) > Prinsip Desain (`.agents/architecture/`)**.

---

## 8. Skill Agent (`.agents/skills/`)

Skill yang tersedia: `ponytail`, `karpathy-guidelines`, dan kumpulan `superpowers` (brainstorming, writing-plans, executing-plans, test-driven-development, systematic-debugging, verification-before-completion, code review, dll.). Skill disalin oleh `install.ps1` ke `.claude/skills/` (Claude Code) dan/atau `.agents/skills/` (Antigravity) sesuai `-SkillsFor`. Jika keduanya ada, jaga isinya tetap sama: edit di kit lalu jalankan ulang install dengan `-Force`, jangan edit salinan di project. Gunakan skill yang relevan sebelum menyusun plan atau menulis kode. Skill tidak boleh melanggar aturan §1–5; jika bertentangan, aturan di berkas ini menang.
