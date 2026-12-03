# Laravel Modular Kit

Kit untuk memulai project **Laravel 13** dengan arsitektur **Modular Monolith**. Dengan satu perintah, project Laravel baru langsung punya:

- **Struktur modular**: setiap fitur berada di `app/Modules/{Nama}` dan dimuat otomatis.
- **Login, role, dan pengguna** yang siap pakai (modul `Auth`, `Role`, `User`, `Dashboard`, `Setting`), memakai Spatie Permission.
- **Tampilan React + Inertia** dengan sidebar shadcn, tabel data, dan form.
- **Aturan arsitektur untuk AI agent** (`AGENTS.md` + `.agents/`), skill agent, dan folder dokumentasi `doc/` (`plan`, `test`, `ops`, `security`).

## Mulai cepat

Tiga perintah di PowerShell (detail dan penjelasan ada di [bagian 3](#3-pasang-paket-lengkap-disarankan)):

```powershell
composer create-project laravel/laravel:^13.0 toko-online
C:\laravel-modular-kit\install.ps1 -Target .\toko-online -Name "Toko Online" -Force -Clean -Frontend react-inertia -WithAuth
cd toko-online; php artisan migrate; php artisan module:sync-permissions
```

Lalu buat akun admin (`php artisan user:create-admin email@anda.com`), jalankan `npm run build` dan `php artisan serve`, dan buka http://localhost:8000/login.

## Daftar isi

1. [Pilih cara pasang](#1-pilih-cara-pasang)
2. [Prasyarat](#2-prasyarat)
3. [Pasang paket lengkap (disarankan)](#3-pasang-paket-lengkap-disarankan)
4. [Pasang backend saja](#4-pasang-backend-saja)
5. [Memakai aplikasinya](#5-memakai-aplikasinya)
6. [Membuat modul baru](#6-membuat-modul-baru)
7. [Isi modul starter](#7-isi-modul-starter)
8. [Parameter `install.ps1`](#8-parameter-installps1)
9. [Struktur folder](#9-struktur-folder)
10. [Menyesuaikan dan memperbarui kit](#10-menyesuaikan-dan-memperbarui-kit)
11. [Pemecahan masalah](#11-pemecahan-masalah)

---

## 1. Pilih cara pasang

| Saya ingin... | Pakai | Hasil |
| :------------ | :---- | :---- |
| Aplikasi web dengan login, role, pengguna, dan tampilan siap pakai | **Paket lengkap** ([bagian 3](#3-pasang-paket-lengkap-disarankan)) | Login + sidebar + manajemen role & pengguna |
| Hanya API atau backend, tanpa tampilan | **Backend saja** ([bagian 4](#4-pasang-backend-saja)) | Struktur modul + aturan + `doc/` |

---

## 2. Prasyarat

Periksa dulu bahwa semua ini sudah terpasang. Buka **PowerShell** dan jalankan:

```powershell
php -v          # harus 8.3 atau lebih baru
composer -V     # Composer 2.x
node -v         # 20 atau lebih baru (hanya untuk paket lengkap)
npm -v          # (hanya untuk paket lengkap)
```

Jika salah satu belum ada, pasang dulu (PHP + Composer, dan Node.js untuk paket lengkap).

> **Wajib pakai PowerShell, bukan Command Prompt.** Cirinya, baris perintah di PowerShell diawali `PS`, misalnya `PS C:\Projects>`. Jika baris Anda hanya `C:\Projects>`, itu Command Prompt. Di sana mengetik `install.ps1` hanya membuka Notepad. Cara membuka PowerShell di VS Code: panel *Terminal* → tombol **+** → pilih *PowerShell*.

---

## 3. Pasang paket lengkap (disarankan)

Contoh ini membuat project bernama **`toko-online`** di folder `C:\Projects`. Ganti nama dan folder sesuai kebutuhan Anda. Perintah dijalankan satu per satu, dan **tunggu setiap langkah selesai** sebelum lanjut.

### Langkah 1: Buat project Laravel 13

```powershell
cd C:\Projects
composer create-project laravel/laravel:^13.0 toko-online
```

Composer membuat folder `C:\Projects\toko-online` sendiri; Anda tidak perlu membuatnya. Tunggu sampai kembali ke baris perintah (beberapa menit).

### Langkah 2: Pasang kit

```powershell
C:\laravel-modular-kit\install.ps1 -Target C:\Projects\toko-online -Name "Toko Online" -Force -Clean -Frontend react-inertia -WithAuth
```

Arti setiap bagian:

| Bagian | Fungsi |
| :----- | :----- |
| `-Target` | Folder project dari langkah 1 |
| `-Name` | Nama aplikasi (muncul di dokumen dan sidebar) |
| `-Force` | Mengganti berkas bawaan Laravel yang bentrok (`AGENTS.md`, `vite.config.js`, `app.css`) |
| `-Clean` | Membuang contoh bawaan Laravel (halaman welcome, contoh test) |
| `-Frontend react-inertia` | Memasang tampilan React + Inertia + sidebar shadcn |
| `-WithAuth` | Memasang modul login, role, pengguna, dan dashboard |

Yang akan terjadi, berurutan:

1. Skrip menyalin berkas kit ke project.
2. Skrip menjalankan `composer require` (Spatie, Inertia) dan `npm install`. **Ini paling lama dan butuh internet.** Banyak teks akan berjalan di layar; itu normal.
3. Karena ada `-Clean`, skrip menampilkan daftar berkas yang akan dihapus dan bertanya:
   ```
   Lanjutkan? Ketik 'ya' untuk menghapus
   ```
   Ketik `ya`, lalu Enter. (Jawaban lain membatalkan pembersihan; pemasangan lain tetap berjalan.)
4. Selesai ketika muncul tulisan hijau **`Selesai. Langkah berikutnya:`**. Jika tulisan itu belum muncul, jangan lanjut.

### Langkah 3: Siapkan database

```powershell
cd C:\Projects\toko-online
php artisan migrate
php artisan module:sync-permissions
```

- `migrate` membuat tabel. Secara bawaan Laravel 13 memakai SQLite, jadi **tidak perlu menyiapkan database apa pun**. (Untuk MySQL, ubah `DB_*` di `.env` terlebih dahulu.)
- `module:sync-permissions` mendaftarkan hak akses dari semua modul.

### Langkah 4: Buat akun Super Admin pertama

```powershell
php artisan user:create-admin admin@toko.test --name="Admin Utama"
```

Perintah meminta kata sandi. **Ketik kata sandinya lalu Enter; layar tidak menampilkan apa pun saat Anda mengetik, itu disengaja.** Minimal 8 karakter. Tulisan *"Super Admin dibuat"* menandakan berhasil.

> Ketik langsung di prompt. Jangan memasukkan kata sandi lewat pipe (`"..." | php artisan ...`) di PowerShell lama karena karakter tersembunyi bisa ikut tersimpan dan login gagal.

### Langkah 5: Bangun tampilan dan jalankan

```powershell
npm run build
php artisan serve
```

Buka **http://localhost:8000/login** di browser, lalu masuk dengan email dan kata sandi dari langkah 4. Untuk menghentikan server, tekan `Ctrl + C`.

### Langkah 6: Pastikan semuanya benar

Anda seharusnya melihat:

- Halaman **login**, lalu setelah masuk, halaman **Dashboard** dengan sidebar di kiri.
- Sidebar berisi **Dashboard**, **Pengguna**, dan **Role**.
- Menu **Role** menampilkan role `super-admin`. Anda bisa menambah role dan mencentang hak aksesnya.
- Menu **Pengguna** menampilkan akun Anda. Anda bisa menambah pengguna dan memberinya role.

Opsional, jalankan test bawaan: `php artisan test` (harus hijau, 6 test).

Selesai. Lanjut ke [bagian 5](#5-memakai-aplikasinya).

---

## 4. Pasang backend saja

Untuk API atau backend tanpa tampilan. Langkah 1 sama dengan paket lengkap; langkah 2 lebih ringkas:

```powershell
cd C:\Projects
composer create-project laravel/laravel:^13.0 toko-online

C:\laravel-modular-kit\install.ps1 -Target C:\Projects\toko-online -Name "Toko Online" -Force -Clean

cd C:\Projects\toko-online
php artisan migrate
php artisan module:sync-permissions
php artisan make:module Order --type=entity
php artisan migrate
php artisan module:list
```

`module:list` seharusnya menampilkan modul `order`. Tanpa add-on frontend, controller mengembalikan JSON. Node.js tidak diperlukan. Anda bisa menambahkan frontend dan modul login kapan saja dengan menjalankan ulang skrip dengan `-Force -Frontend react-inertia -WithAuth`.

---

## 5. Memakai aplikasinya

### Mengelola role dan hak akses

1. Masuk sebagai Super Admin → menu **Role** → **Tambah Role**.
2. Beri nama (misalnya `kasir`), centang hak akses yang diizinkan, **Simpan**.
3. Menu **Pengguna** → **Tambah Pengguna** → pilih role-nya.

Aturan yang berlaku:

- **Super Admin** otomatis boleh melakukan semuanya dan tidak bisa diubah atau dihapus dari tampilan.
- Role yang masih dipakai pengguna tidak bisa dihapus.
- Menu di sidebar hanya muncul jika pengguna punya hak `view` untuk modul tersebut.
- Hak akses berbentuk `{modul}.{aksi}`, misalnya `role.view`, `user.create`. Daftar hak akses selalu mengikuti modul yang ada: modul baru otomatis muncul di form role setelah menjalankan `php artisan module:sync-permissions`.

### Perintah harian

| Perintah | Fungsi |
| :------- | :----- |
| `php artisan serve` | Menjalankan server lokal di http://localhost:8000 |
| `npm run dev` | Mode pengembangan tampilan (otomatis memuat ulang). Jalankan bersama `php artisan serve` di terminal kedua |
| `npm run build` | Membangun tampilan untuk dipakai (wajib sebelum `serve` jika tidak memakai `npm run dev`) |
| `php artisan test` | Menjalankan semua test |
| `php artisan module:list` | Melihat semua modul |
| `php artisan module:list --permissions` | Melihat semua hak akses per modul |

---

## 6. Membuat modul baru

```powershell
php artisan make:module Order --type=entity
php artisan migrate
php artisan module:sync-permissions
```

Pilihan `--type`:

| Tipe | Dibuat | Cocok untuk |
| :--- | :----- | :---------- |
| `entity` (bawaan) | Module, Route, Controller, Service, Model (soft delete), Policy, Factory, FormRequest, Migration | Data yang disimpan: Customer, Order |
| `flow`, `aggregator`, `utility` | Module, Route, Controller, Service | Proses atau tampilan tanpa tabel: Dashboard, Export |

Opsi lain: `--group="Nama Grup"` (pengelompokan di sidebar) dan `--no-frontend` (lewati folder dan halaman React).

Hasil `make:module Order` (dengan paket lengkap):

```
app/Modules/Order/
├── Module.php                  # nama, grup sidebar, ikon, hak akses
├── Routes/web.php
├── Http/Controllers/OrderController.php
├── Http/Requests/StoreOrderRequest.php
├── Services/OrderService.php   # logika bisnis (query dan command)
├── Models/Order.php
├── Policies/OrderPolicy.php    # memeriksa hak akses order.*
└── Database/{Migrations,Factories}/

resources/js/modules/order/
├── pages/Index.tsx             # halaman daftar + form tambah
└── components/
```

Menu **Order** otomatis muncul di sidebar untuk pengguna yang punya hak `order.view`. Hasil scaffold hanyalah titik awal: ganti kolom `name` di model, migration, dan FormRequest sesuai kebutuhan Anda.

Ikon sidebar diatur lewat `Module::icon()` (nama ikon Lucide). Ikon yang tersedia ada di `resources/js/lib/icons.ts`; tambahkan di sana jika butuh ikon lain.

---

## 7. Isi modul starter

Dipasang oleh `-WithAuth`. Semuanya adalah kode biasa di `app/Modules`, jadi boleh Anda ubah.

| Modul | Tipe | Fungsi |
| :---- | :--- | :----- |
| **Auth** | flow | Halaman login, logout, pembatasan percobaan login (5 kali per menit) |
| **Dashboard** | aggregator | Halaman beranda setelah login (`/` diarahkan ke `/dashboard`) |
| **Role** | entity | Tambah/ubah/hapus role + pilih hak akses; Super Admin melewati semua pemeriksaan hak akses |
| **User** | entity | Daftar, tambah, ubah pengguna + pilih role; perintah `user:create-admin` |
| **Setting** | aggregator | Menu **Tampilan** di sidebar: warna utama (hitam/biru/hijau/ungu/merah muda/oranye), mode terang/gelap, sudut, ukuran teks, keadaan awal sidebar (terbuka/tertutup/ingat terakhir), tombol reset. Disimpan di browser, tanpa tabel |

Catatan:

- **Setting tampilan:** semua warna bawaan (hitam) berasal dari variabel CSS `--primary` di `resources/css/app.css`. Memilih warna biru hanya menambah atribut `data-theme="blue"` di `<html>`, sehingga tombol, menu aktif, dan elemen terpilih ikut berubah. Untuk menambah warna: salin satu blok `[data-theme='...']` di CSS, lalu tambahkan ke `COLOR_OPTIONS` di `resources/js/core/hooks/use-appearance.ts`.
- Pengguna **tidak bisa dihapus** dari tampilan (hanya tambah dan ubah), karena tabel `users` bawaan Laravel belum memakai soft delete. Tambahkan jika dibutuhkan.
- Belum ada fitur "lupa kata sandi" dan registrasi mandiri.
- Test untuk modul-modul ini ada di `tests/Feature/AuthModulesTest.php`.

---

## 8. Parameter `install.ps1`

| Parameter | Bawaan | Fungsi |
| :-------- | :----- | :----- |
| `-Target` | wajib | Folder project Laravel 13 |
| `-Name` | nama folder | Nama project |
| `-Force` | mati | Menimpa berkas yang sudah ada. **Hati-hati**: berkas dokumen dan modul yang sudah Anda ubah ikut tertimpa |
| `-Clean` | mati | Menghapus contoh bawaan Laravel (welcome, `ExampleTest`, dan dengan `-Frontend` juga `app.js`/`bootstrap.js`); selalu meminta konfirmasi |
| `-Yes` | mati | Melewati pertanyaan konfirmasi `-Clean` |
| `-Frontend` | `none` | `react-inertia` memasang tampilan React + Inertia + sidebar shadcn |
| `-WithAuth` | mati | Memasang modul Auth, Dashboard, Role, User, Setting. Wajib dengan `-Frontend react-inertia` |
| `-SkillsFor` | `both` | Folder skill agent: `claude` (`.claude/skills`), `antigravity` (`.agents/skills`), atau `both` |
| `-SkipSpatie` | mati | Lewati pemasangan Spatie Permission (tidak bisa dengan `-WithAuth`) |

Aturan umum: tanpa `-Force`, skrip hanya **menambah** berkas yang belum ada dan tidak menimpa apa pun. Skrip tidak pernah menghapus berkas kecuali yang tercantum di `-Clean` setelah Anda mengetik `ya`. Menjalankan skrip berulang aman.

Skrip juga otomatis memasang trait `HasRoles` (Spatie) di `app/Models/User.php` dan mendaftarkan provider di `bootstrap/providers.php`.

---

## 9. Struktur folder

```
laravel-modular-kit/
├── install.ps1                    # skrip pemasang
├── AGENTS.md                      # aturan untuk AI agent (disalin ke project)
├── .agents/                       # architecture/, rules/, skills/ (17 skill)
├── app/Core/                      # inti modular: Module, ModuleRegistry, ModuleServiceProvider, perintah artisan
├── doc/                           # plan/, test/, ops/, security/
├── frontend/react-inertia/        # add-on tampilan: core UI, layout, sidebar, DataTable, middleware Inertia
└── starter/auth/                  # modul Auth, Dashboard, Role, User, Setting + halaman React + test
```

Di project hasil pemasangan:

```
app/Core/                  inti modular (jangan diubah tanpa alasan)
app/Modules/{Nama}/        satu folder per fitur
resources/js/core/         layout, komponen UI, tabel, hook (dipakai semua modul)
resources/js/modules/{nama-kebab}/pages/    halaman React per modul
doc/                       dokumentasi proyek
```

Resolver halaman: `Inertia::render('OrderItem/Index')` memuat `resources/js/modules/order-item/pages/Index.tsx`.

---

## 10. Menyesuaikan dan memperbarui kit

- **Nama, warna, tampilan**: warna tema ada di `resources/css/app.css` (bagian `:root`); judul di sidebar mengikuti `APP_NAME` di `.env`.
- **Aturan tim**: tambahkan ke `AGENTS.md` dan `.agents/rules/` di project, atau di kit jika berlaku untuk semua project.
- **Mengubah kit untuk semua project berikutnya**: edit di `C:\laravel-modular-kit`, bukan di salinan project.
- **Menerapkan pembaruan kit ke project lama**: commit perubahan Anda dulu, jalankan `install.ps1 -Force` dengan parameter yang sama, lalu tinjau `git diff`. `-Force` menimpa berkas kit yang pernah Anda ubah.
- **Skill agent**: sumber di `.agents/skills`; salinan di `.claude/skills` (Claude Code) dan/atau `.agents/skills` (Antigravity) sesuai `-SkillsFor`. Edit di kit, jangan di salinan project.
- **Template repo GitHub**: push folder kit ke repo, aktifkan *Template repository* di *Settings*. Untuk project baru: clone kit, lalu jalankan `install.ps1` seperti di atas (kit adalah pembawa berkas, bukan skeleton Laravel lengkap).

---

## 11. Pemecahan masalah

| Gejala | Penyebab dan solusi |
| :----- | :------------------ |
| Mengetik `install.ps1` malah membuka Notepad | Terminal Anda Command Prompt. Buka PowerShell (baris diawali `PS`), atau jalankan `powershell -ExecutionPolicy Bypass -File C:\laravel-modular-kit\install.ps1 ...` |
| "running scripts is disabled on this system" | Jalankan: `powershell -ExecutionPolicy Bypass -File C:\laravel-modular-kit\install.ps1 -Target ...` |
| `Kit ini membutuhkan Laravel 13` | Project bukan Laravel 13. Buat dengan `composer create-project laravel/laravel:^13.0 nama` |
| `bukan project Laravel (artisan tidak ditemukan)` | `-Target` salah. Arahkan ke folder yang berisi file `artisan` |
| `-WithAuth membutuhkan halaman React` | Tambahkan `-Frontend react-inertia` |
| `Command "make:module" is not defined` atau `module:list` tidak dikenal | Skrip install belum selesai. Jalankan ulang dan tunggu tulisan hijau `Selesai` |
| Tulisan kuning `PERHATIAN: ... Jalankan ulang dengan -Force` | Berkas bawaan Laravel belum diganti. Jalankan ulang dengan `-Force` |
| Tulisan kuning tentang route `/` yang bentrok | Jalankan ulang dengan `-Clean` |
| Gagal saat `composer require` atau `npm install` | Periksa koneksi internet, lalu jalankan ulang skrip (aman diulang). Error `ERESOLVE` pada npm: hapus folder `node_modules` dan `package-lock.json`, lalu jalankan ulang |
| Halaman putih atau "Vite manifest not found" | Jalankan `npm run build` (atau `npm run dev` di terminal terpisah) |
| Login gagal padahal kata sandi benar | Jika akun dibuat dengan kata sandi yang di-pipe, ulangi: ketik kata sandi di prompt `user:create-admin`, atau ubah lewat menu Pengguna |
| Halaman Role/Pengguna menampilkan 403 | Akun belum punya hak akses. Jalankan `php artisan module:sync-permissions`, lalu beri role yang sesuai (Super Admin tidak butuh ini) |
| Menu modul baru tidak muncul di sidebar | Pengguna belum punya hak `{modul}.view`. Jalankan `module:sync-permissions`, centang hak di Role |
| Role baru tidak punya hak akses modul baru | Jalankan `php artisan module:sync-permissions`, lalu edit role dan centang haknya |
| Ingin ganti `-SkillsFor` | Folder lama tidak dihapus oleh skrip. Hapus folder skill yang tidak dipakai secara manual |
| `Command user:create-admin` bilang email sudah ada | Akun dengan email itu sudah dibuat. Pakai email lain atau ubah dari menu Pengguna |
