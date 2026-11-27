<#
.SYNOPSIS
    Membuat paket deploy EventSphere untuk InfinityFree (tanpa SSH/terminal).

.DESCRIPTION
    Menjalankan seluruh persiapan di komputer lokal:
      1. Build aset frontend (npm run build)
      2. Salin project ke folder deploy (tanpa node_modules, .git, tests, dll)
      3. composer install --no-dev --optimize-autoloader
      4. Bersihkan cache lokal (bootstrap/cache, storage/framework, storage/logs)
      5. Pastikan .htaccess dan .env tersedia di folder deploy
      6. Zip folder deploy (opsional)

    File .env dan .htaccess di folder deploy TIDAK ditimpa, jadi aman
    diedit dulu sebelum zip dibuat ulang.

.EXAMPLE
    .\scripts\package-infinityfree.ps1

.EXAMPLE
    .\scripts\package-infinityfree.ps1 -NoZip -SkipAssets
#>
[CmdletBinding()]
param(
    [string]$Destination,
    [string]$ZipPath,
    [switch]$SkipAssets,
    [switch]$SkipComposer,
    [switch]$NoZip
)

# Native tools (npm/composer/robocopy/tar) write progress to stderr. Keeping
# 'Continue' here prevents PowerShell 5.1 from treating that output as fatal;
# their exit codes are checked explicitly below.
$ErrorActionPreference = 'Continue'

$projectRoot = Split-Path -Parent $PSScriptRoot
$parentRoot = Split-Path -Parent $projectRoot

if (-not $Destination) {
    $Destination = Join-Path $parentRoot 'EventSphere-deploy'
}

if (-not $ZipPath) {
    $ZipPath = Join-Path $parentRoot 'eventsphere-deploy.zip'
}

if (-not (Test-Path (Join-Path $projectRoot 'artisan'))) {
    throw "Project Laravel tidak ditemukan di $projectRoot"
}

function Clear-DirectoryExceptGitignore {
    param([string]$Path)

    if (-not (Test-Path $Path)) {
        return
    }

    Get-ChildItem -Path $Path -Force |
        Where-Object { $_.Name -ne '.gitignore' } |
        Remove-Item -Recurse -Force -ErrorAction SilentlyContinue
}

# --------------------------------------------------------------------------
# 1. Build aset frontend
# --------------------------------------------------------------------------
if (-not $SkipAssets) {
    Write-Host '>> Build aset frontend'
    Push-Location $projectRoot

    try {
        npm run build
        if ($LASTEXITCODE -ne 0) {
            throw "npm run build gagal (exit $LASTEXITCODE)"
        }
    }
    finally {
        Pop-Location
    }
}
else {
    Write-Host '>> Build aset dilewati (-SkipAssets)'
}

# --------------------------------------------------------------------------
# 2. Salin project ke folder deploy
# --------------------------------------------------------------------------
Write-Host ">> Menyalin project ke $Destination"

$excludeDirectories = @(
    (Join-Path $projectRoot 'node_modules'),
    (Join-Path $projectRoot '.git'),
    (Join-Path $projectRoot '.gitworktrees'),
    (Join-Path $projectRoot 'RPL2_2026_ErrorWeb_EventSphere'),
    (Join-Path $projectRoot '.claude'),
    (Join-Path $projectRoot '.agents'),
    (Join-Path $projectRoot '.codex'),
    (Join-Path $projectRoot '.cursor'),
    (Join-Path $projectRoot '.idea'),
    (Join-Path $projectRoot '.vscode'),
    (Join-Path $projectRoot '.zed'),
    (Join-Path $projectRoot '.phpunit.cache'),
    (Join-Path $projectRoot 'tests'),
    (Join-Path $projectRoot 'scripts'),
    (Join-Path $projectRoot 'public\storage'),
    (Join-Path $projectRoot 'storage\pail')
)

$excludeFiles = @(
    (Join-Path $projectRoot '.env'),
    (Join-Path $projectRoot '.env.backup'),
    (Join-Path $projectRoot '.env.production'),
    (Join-Path $projectRoot '.phpunit.result.cache'),
    (Join-Path $projectRoot 'database\database.sqlite'),
    (Join-Path $projectRoot 'AGENTS.md'),
    (Join-Path $projectRoot 'CLAUDE.md'),
    (Join-Path $projectRoot 'DESIGN.md'),
    (Join-Path $projectRoot 'boost.json'),
    (Join-Path $projectRoot '.mcp.json'),
    (Join-Path $projectRoot 'opencode.json'),
    (Join-Path $projectRoot 'package.json'),
    (Join-Path $projectRoot 'package-lock.json'),
    (Join-Path $projectRoot 'vite.config.js'),
    (Join-Path $projectRoot '.npmrc'),
    (Join-Path $projectRoot '.editorconfig'),
    (Join-Path $projectRoot '.gitignore'),
    (Join-Path $projectRoot 'public\hot')
)

robocopy $projectRoot $Destination /E /NFL /NDL /NJH /NJS /R:1 /W:1 `
    /XD @excludeDirectories /XF @excludeFiles | Out-Null

if ($LASTEXITCODE -ge 8) {
    throw "robocopy gagal (exit $LASTEXITCODE)"
}

# --------------------------------------------------------------------------
# 3. Install dependency produksi
# --------------------------------------------------------------------------
if (-not $SkipComposer) {
    Write-Host '>> composer install --no-dev --optimize-autoloader'
    Push-Location $Destination

    try {
        composer install --no-dev --optimize-autoloader --no-interaction --no-progress
        if ($LASTEXITCODE -ne 0) {
            throw "composer install gagal (exit $LASTEXITCODE)"
        }
    }
    finally {
        Pop-Location
    }
}
else {
    Write-Host '>> composer install dilewati (-SkipComposer)'
}

# --------------------------------------------------------------------------
# 4. Bersihkan cache hasil build lokal
# --------------------------------------------------------------------------
Write-Host '>> Membersihkan cache lokal'

Clear-DirectoryExceptGitignore (Join-Path $Destination 'bootstrap\cache')
Clear-DirectoryExceptGitignore (Join-Path $Destination 'storage\framework\views')
Clear-DirectoryExceptGitignore (Join-Path $Destination 'storage\framework\sessions')
Clear-DirectoryExceptGitignore (Join-Path $Destination 'storage\framework\cache\data')
Clear-DirectoryExceptGitignore (Join-Path $Destination 'storage\logs')

# --------------------------------------------------------------------------
# 5. Pastikan .htaccess dan .env ada
# --------------------------------------------------------------------------
$htaccessPath = Join-Path $Destination '.htaccess'

if (-not (Test-Path $htaccessPath)) {
    Write-Host '>> Membuat .htaccess root untuk InfinityFree'

    @'
# ---------------------------------------------------------------------------
# EventSphere - aturan rewrite untuk InfinityFree
# Letakkan file ini di htdocs/ (satu level di atas folder public/).
# Document root InfinityFree tidak bisa diarahkan ke public/, jadi semua
# request dialihkan ke public/ lewat mod_rewrite.
# ---------------------------------------------------------------------------

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Pengganti `php artisan storage:link` untuk poster event & avatar.
    # /storage/posters/x.jpg -> /storage/app/public/posters/x.jpg
    # Wajib [END] supaya rule catch-all di bawah tidak ikut dijalankan.
    RewriteRule ^storage/(.*)$ storage/app/public/$1 [END]

    # Lewati kalau request sudah menuju /public/ agar tidak rewrite dua kali.
    RewriteCond %{REQUEST_URI} !^/public/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
'@ | Set-Content -Path $htaccessPath -Encoding ASCII
}

$envPath = Join-Path $Destination '.env'
$envTemplatePath = Join-Path $Destination '.env.production'

if (-not (Test-Path $envPath)) {
    if (Test-Path $envTemplatePath) {
        Write-Host '>> Membuat .env dari .env.production (lengkapi kredensial DB!)'
        Copy-Item -Path $envTemplatePath -Destination $envPath
    }
    else {
        Write-Warning "File .env belum ada. Buat dulu dari .env.example sebelum upload."
    }
}

# --------------------------------------------------------------------------
# 6. Zip paket deploy
# --------------------------------------------------------------------------
if ($NoZip) {
    Write-Host '>> Zip dilewati (-NoZip)'
}
else {
    Write-Host ">> Membuat $ZipPath"

    if (Test-Path $ZipPath) {
        Remove-Item -Path $ZipPath -Force
    }

    $tar = Get-Command tar.exe -ErrorAction SilentlyContinue

    if ($tar) {
        & $tar.Source -a -c -f $ZipPath -C $Destination .
    }
    else {
        Compress-Archive -Path (Join-Path $Destination '*') -DestinationPath $ZipPath -CompressionLevel Optimal
    }

    if ($LASTEXITCODE -ge 1 -and $null -ne $LASTEXITCODE) {
        throw "Pembuatan zip gagal (exit $LASTEXITCODE)"
    }
}

$deployFiles = Get-ChildItem -Path $Destination -Recurse -File -Force
$deploySize = ($deployFiles | Measure-Object -Property Length -Sum).Sum / 1MB

Write-Host ''
Write-Host ("Folder deploy : {0} ({1:N0} file, {2:N1} MB)" -f $Destination, $deployFiles.Count, $deploySize)

if (-not $NoZip) {
    $zipSize = (Get-Item $ZipPath).Length / 1MB
    Write-Host ("Zip           : {0} ({1:N1} MB)" -f $ZipPath, $zipSize)
}

Write-Host 'Langkah berikutnya: isi kredensial DB di .env, ekspor database, lalu upload isi folder ke htdocs.'
