<#
.SYNOPSIS
  Pasang Laravel Modular Kit ke project Laravel yang sudah ada.
.EXAMPLE
  .\install.ps1 -Target C:\projects\toko-online -Name "Toko Online"
.EXAMPLE
  .\install.ps1 -Target C:\projects\toko-online -Clean   # + bersihkan contoh bawaan Laravel (dengan konfirmasi)
.EXAMPLE
  .\install.ps1 -Target C:\projects\toko-online -SkillsFor claude   # skill hanya ke .claude\skills (default: both)
.EXAMPLE
  .\install.ps1 -Target C:\projects\toko-online -Force -Clean -Frontend react-inertia -WithAuth   # paket lengkap: login, role, user, sidebar
#>
param(
    [Parameter(Mandatory)][string]$Target,
    [string]$Name,
    [switch]$Force,
    [switch]$SkipSpatie,
    [switch]$Clean,
    [switch]$Yes,
    [ValidateSet('claude', 'antigravity', 'both')][string]$SkillsFor = 'both',
    [ValidateSet('none', 'react-inertia')][string]$Frontend = 'none',
    [switch]$WithAuth
)

$ErrorActionPreference = 'Stop'
$kit = $PSScriptRoot
$Target = (Resolve-Path $Target).Path

if (-not (Test-Path (Join-Path $Target 'artisan'))) {
    throw "[$Target] bukan project Laravel (artisan tidak ditemukan)."
}
if (-not $Name) { $Name = Split-Path $Target -Leaf }

# Kit ini hanya untuk Laravel 13
if ((Get-Content (Join-Path $Target 'composer.json') -Raw) -notmatch '"laravel/framework"\s*:\s*"[^"\d]*13\b') {
    throw 'Kit ini membutuhkan Laravel 13. Buat project dengan: composer create-project laravel/laravel:^13.0 nama-project'
}

if ($WithAuth -and $Frontend -ne 'react-inertia') {
    throw '-WithAuth membutuhkan halaman React: tambahkan -Frontend react-inertia.'
}
if ($WithAuth -and $SkipSpatie) {
    throw '-WithAuth membutuhkan Spatie Permission (role & permission): jangan pakai -SkipSpatie.'
}

# 1. Salin berkas kit (tidak menimpa berkas yang sudah ada kecuali -Force)
$agentsSkipped = $false
$items = @('AGENTS.md', '.agents', 'app\Core', 'doc')
foreach ($item in $items) {
    $src = Join-Path $kit $item
    $files = if ((Get-Item $src).PSIsContainer) { Get-ChildItem $src -Recurse -File } else { Get-Item $src }
    foreach ($file in $files) {
        $rel = $file.FullName.Substring($kit.Length).TrimStart('\')
        if ($rel.StartsWith('.agents\skills\')) { continue } # ditangani di langkah 1b sesuai -SkillsFor
        $dest = Join-Path $Target $rel
        if ((Test-Path $dest) -and -not $Force) {
            $color = 'DarkGray'
            if ($rel -eq 'AGENTS.md') { $color = 'Yellow'; $agentsSkipped = $true }
            Write-Host "  lewati (sudah ada): $rel" -ForegroundColor $color
            continue
        }
        New-Item -ItemType Directory -Force (Split-Path $dest) | Out-Null
        $text = [IO.File]::ReadAllText($file.FullName)
        [IO.File]::WriteAllText($dest, $text.Replace('{{PROJECT_NAME}}', $Name), (New-Object Text.UTF8Encoding $false))
        Write-Host "  salin: $rel"
    }
}

# 1b. Salin skill sesuai -SkillsFor: Claude Code membaca .claude\skills, Antigravity membaca .agents\skills
$skillDirs = @()
if ($SkillsFor -in 'claude', 'both') { $skillDirs += '.claude\skills' }
if ($SkillsFor -in 'antigravity', 'both') { $skillDirs += '.agents\skills' }
$skillsSrc = Join-Path $kit '.agents\skills'
foreach ($skillDir in $skillDirs) {
    $copied = 0; $existing = 0
    foreach ($file in Get-ChildItem $skillsSrc -Recurse -File) {
        $dest = Join-Path $Target ($skillDir + '\' + $file.FullName.Substring($skillsSrc.Length).TrimStart('\'))
        if ((Test-Path $dest) -and -not $Force) { $existing++; continue }
        New-Item -ItemType Directory -Force (Split-Path $dest) | Out-Null
        Copy-Item $file.FullName $dest -Force # byte-per-byte: skill berisi skrip, tanpa penggantian placeholder
        $copied++
    }
    Write-Host "  skill ${skillDir}: $copied disalin, $existing dilewati (sudah ada)"
}

# 2. Daftarkan provider di bootstrap/providers.php
$providers = Join-Path $Target 'bootstrap\providers.php'
function Register-Provider([string]$Class) {
    $line = "$Class::class,"
    $short = $Class.Split('\')[-1]
    if (-not (Test-Path $providers)) {
        Write-Warning "bootstrap/providers.php tidak ada. Daftarkan manual: $line"
    } elseif ((Get-Content $providers -Raw) -notmatch [regex]::Escape($short)) {
        $content = (Get-Content $providers -Raw) -replace '\];\s*$', "    $line`r`n];`r`n"
        [IO.File]::WriteAllText($providers, $content, (New-Object Text.UTF8Encoding $false))
        Write-Host "  terdaftar: $short di bootstrap/providers.php"
    }
}
Register-Provider 'App\Core\Module\ModuleServiceProvider'

# 3. Spatie Permission
if (-not $SkipSpatie) {
    Push-Location $Target
    $ErrorActionPreference = 'Continue' # stderr composer/php bukan error di PS 5.1
    try {
        if ((Get-Content composer.json -Raw) -notmatch 'spatie/laravel-permission') {
            composer require spatie/laravel-permission
            if ($LASTEXITCODE -ne 0) { throw 'composer require spatie/laravel-permission gagal.' }
            php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
            if ($LASTEXITCODE -ne 0) { throw 'vendor:publish spatie gagal.' }
        }
    } finally { Pop-Location; $ErrorActionPreference = 'Stop' }
}

# 3a. Pasang trait HasRoles di model User (hanya jika Spatie terpasang dan baris bawaan Laravel masih utuh)
$userModel = Join-Path $Target 'app\Models\User.php'
if ((Test-Path (Join-Path $Target 'vendor\spatie\laravel-permission')) -and (Test-Path $userModel)) {
    $userCode = Get-Content $userModel -Raw
    if (($userCode -notmatch 'HasRoles') -and ($userCode -match 'use HasFactory, Notifiable;')) {
        $userCode = $userCode -replace 'use HasFactory, Notifiable;', 'use HasFactory, Notifiable, \Spatie\Permission\Traits\HasRoles;'
        [IO.File]::WriteAllText($userModel, $userCode, (New-Object Text.UTF8Encoding $false))
        Write-Host '  trait HasRoles dipasang di app/Models/User.php'
    } elseif ($userCode -notmatch 'HasRoles') {
        Write-Host '  PERHATIAN: tambahkan trait Spatie\Permission\Traits\HasRoles ke model User secara manual.' -ForegroundColor Yellow
    }
}

# 3b. Add-on frontend (React + Inertia): core UI, layout, resolver halaman, middleware Inertia
if ($Frontend -eq 'react-inertia') {
    $feSrc = Join-Path $kit 'frontend\react-inertia'
    $copied = 0; $existing = 0; $defaults = @()
    foreach ($file in Get-ChildItem $feSrc -Recurse -File) {
        $rel = $file.FullName.Substring($feSrc.Length).TrimStart('\')
        $dest = Join-Path $Target $rel
        if ((Test-Path $dest) -and -not $Force) {
            $existing++
            # berkas bawaan Laravel baru yang perlu diganti agar frontend jalan
            if ($rel -in 'vite.config.js', 'resources\css\app.css') { $defaults += $rel }
            continue
        }
        New-Item -ItemType Directory -Force (Split-Path $dest) | Out-Null
        Copy-Item $file.FullName $dest -Force
        $copied++
    }
    Write-Host "  frontend react-inertia: $copied disalin, $existing dilewati (sudah ada)"
    foreach ($d in $defaults) { Write-Host "  PERHATIAN: $d bawaan Laravel tidak diganti. Jalankan ulang dengan -Force agar frontend React berfungsi." -ForegroundColor Yellow }

    Register-Provider 'App\Core\Inertia\InertiaServiceProvider'

    Push-Location $Target
    $ErrorActionPreference = 'Continue'
    try {
        if ((Get-Content composer.json -Raw) -notmatch 'inertiajs/inertia-laravel') {
            composer require inertiajs/inertia-laravel
            if ($LASTEXITCODE -ne 0) { throw 'composer require inertiajs/inertia-laravel gagal.' }
        }
        # Versi dikunci sesuai yang teruji: komponen core memakai @tanstack/react-table v8, plugin-react 6 butuh Vite 8
        npm install react@^19.2.0 react-dom@^19.2.0 @inertiajs/react@^3.0.0 @inertiajs/vite@^3.0.0 @base-ui/react@^1.9.0 @tanstack/react-table@^8.21.3 class-variance-authority clsx tailwind-merge lucide-react tw-animate-css
        if ($LASTEXITCODE -ne 0) { throw 'npm install (dependencies) gagal.' }
        npm install -D vite@^8.0.0 laravel-vite-plugin@^3.1.0 @vitejs/plugin-react@^6.1.1 typescript@^5.7.2 @types/react @types/react-dom @types/node tailwindcss@^4 @tailwindcss/vite@^4
        if ($LASTEXITCODE -ne 0) { throw 'npm install -D (devDependencies) gagal.' }
    } finally { Pop-Location; $ErrorActionPreference = 'Stop' }
}

# 3c. Modul starter: Auth (login/logout), Dashboard, Role (manajemen role & permission), User (+ test)
if ($WithAuth) {
    $authSrc = Join-Path $kit 'starter\auth'
    $copied = 0; $existing = 0
    foreach ($file in Get-ChildItem $authSrc -Recurse -File) {
        $dest = Join-Path $Target $file.FullName.Substring($authSrc.Length).TrimStart('\')
        if ((Test-Path $dest) -and -not $Force) { $existing++; continue }
        New-Item -ItemType Directory -Force (Split-Path $dest) | Out-Null
        Copy-Item $file.FullName $dest -Force
        $copied++
    }
    Write-Host "  modul starter auth/role/user/dashboard: $copied disalin, $existing dilewati (sudah ada)"

    $webRoutes = Join-Path $Target 'routes\web.php'
    if (-not $Clean -and (Test-Path $webRoutes) -and ((Get-Content $webRoutes -Raw) -match "view\('welcome'\)")) {
        Write-Host "  PERHATIAN: routes/web.php masih punya route '/' bawaan yang bentrok dengan modul Dashboard. Jalankan ulang dengan -Clean." -ForegroundColor Yellow
    }
}

# 4. Bersihkan contoh bawaan Laravel (opsional, dengan konfirmasi)
if ($Clean) {
    $web = Join-Path $Target 'routes\web.php'
    $cleanList = @('resources\views\welcome.blade.php', 'tests\Feature\ExampleTest.php', 'tests\Unit\ExampleTest.php')
    if ($Frontend -eq 'react-inertia') { $cleanList += @('resources\js\app.js', 'resources\js\bootstrap.js') } # digantikan app.tsx
    $toDelete = $cleanList | ForEach-Object { Join-Path $Target $_ } | Where-Object { Test-Path $_ }
    $resetWeb = (Test-Path $web) -and ((Get-Content $web -Raw) -match "view\('welcome'\)")

    if (-not $toDelete -and -not $resetWeb) {
        Write-Host "`nClean: tidak ada contoh bawaan yang perlu dibersihkan."
    } else {
        Write-Host "`nClean akan:" -ForegroundColor Yellow
        $toDelete | ForEach-Object { Write-Host "  HAPUS  $($_.Substring($Target.Length).TrimStart('\'))" }
        if ($resetWeb) { Write-Host "  TIMPA  routes\web.php (hapus route '/' ke view welcome; route fitur ada di modul)" }

        if ($Yes -or ((Read-Host "Lanjutkan? Ketik 'ya' untuk menghapus") -eq 'ya')) {
            $toDelete | ForEach-Object { Remove-Item $_ -Force }
            if ($resetWeb) {
                $stub = "<?php`r`n`r`n// Route fitur ada di app/Modules/{Name}/Routes dan dimuat otomatis. Jangan daftarkan di sini.`r`n"
                [IO.File]::WriteAllText($web, $stub, (New-Object Text.UTF8Encoding $false))
            }
            Write-Host 'Clean selesai.' -ForegroundColor Green
        } else {
            Write-Host 'Clean dibatalkan, tidak ada berkas yang diubah.'
        }
    }
}

Write-Host "`nSelesai. Langkah berikutnya:" -ForegroundColor Green
if ($agentsSkipped) { Write-Host "  0. Cek AGENTS.md: jika itu bawaan Laravel, jalankan ulang dengan -Force agar diganti AGENTS.md kit." -ForegroundColor Yellow }
$step = 1
Write-Host "  $step. php artisan migrate"; $step++
Write-Host "  $step. php artisan module:sync-permissions"; $step++
if ($WithAuth) { Write-Host "  $step. php artisan user:create-admin email@anda.com --name=`"Nama Anda`"   (akun Super Admin pertama)"; $step++ }
if ($Frontend -eq 'react-inertia') { Write-Host "  $step. npm run build   (pengembangan: composer dev)"; $step++ }
if ($WithAuth) { Write-Host "  $step. Buka http://localhost:8000/login (php artisan serve)" } else { Write-Host "  $step. php artisan make:module Contoh --type=entity" }
