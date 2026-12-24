$ErrorActionPreference = 'Stop'
Set-Location -LiteralPath $PSScriptRoot
if (-not (Test-Path -LiteralPath '.env')) {
    Copy-Item -LiteralPath '.env.example' -Destination '.env'
    $settings = Get-Content -LiteralPath '.env' -Raw
    $settings = $settings -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite'
    $settings = $settings -replace 'DB_DATABASE=db_sewa_mobil', 'DB_DATABASE=database/database.sqlite'
    $settings = $settings -replace 'SESSION_DRIVER=database', 'SESSION_DRIVER=file'
    $settings = $settings -replace 'CACHE_STORE=database', 'CACHE_STORE=file'
    Set-Content -LiteralPath '.env' -Value $settings -Encoding utf8NoBOM
    php artisan key:generate
    if ($LASTEXITCODE -ne 0) { throw 'Gagal membuat kunci aplikasi.' }
}
if (-not (Test-Path -LiteralPath 'database/database.sqlite')) {
    $settings = Get-Content -LiteralPath '.env' -Raw
    if ($settings -notmatch '(?m)^DB_CONNECTION=sqlite\s*$' -or $settings -notmatch '(?m)^DB_DATABASE=database/database.sqlite\s*$') {
        throw 'Konfigurasi database sudah diubah. Jalankan migrasi sesuai konfigurasi Anda.'
    }
    New-Item -ItemType File -Path 'database/database.sqlite' | Out-Null
    php artisan migrate --seed
    if ($LASTEXITCODE -ne 0) { throw 'Migrasi gagal.' }
}
Write-Host 'Siap. Jalankan: php artisan serve'


