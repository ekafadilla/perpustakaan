$ErrorActionPreference = "Stop"
$project = "D:\laragon\www\perpustakaan"
Set-Location $project
$target = "resources/views/layouts/app.blade.php"
$source = Join-Path $PSScriptRoot "app.blade.php"
if (!(Test-Path $source)) { throw "File app.blade.php paket tidak ditemukan." }
if (!(Test-Path $target)) { throw "Layout proyek tidak ditemukan." }
$backupDir = "backup-layout-rapi-" + (Get-Date -Format "yyyyMMdd-HHmmss")
New-Item -ItemType Directory -Path $backupDir -Force | Out-Null
Copy-Item $target (Join-Path $backupDir "app.blade.php") -Force
$encoding = New-Object System.Text.UTF8Encoding($false)
$content = [System.IO.File]::ReadAllText($source)
[System.IO.File]::WriteAllText((Join-Path (Get-Location) $target), $content, $encoding)
Write-Host "Layout diganti. Backup tersimpan di $backupDir" -ForegroundColor Green
php artisan optimize:clear
if ($LASTEXITCODE -ne 0) { throw "Optimize clear gagal." }
php artisan view:cache
if ($LASTEXITCODE -ne 0) { throw "View cache gagal." }
Write-Host "Selesai. Buka http://127.0.0.1:8000 lalu tekan CTRL+F5." -ForegroundColor Green
php artisan serve --host=127.0.0.1 --port=8000
