# Автообновление сайта: синк контента + релиз (коммит, пуш, деплой).
# Запускается вручную или по расписанию (см. install_autoupdate.ps1).
#
#   powershell -ExecutionPolicy Bypass -File scripts\auto_update.ps1

$ErrorActionPreference = "Continue"
$Root = Split-Path -Parent $PSScriptRoot
$LogDir = Join-Path $Root "logs"
New-Item -ItemType Directory -Force -Path $LogDir | Out-Null
$LogFile = Join-Path $LogDir "autoupdate.log"

function Write-Log([string]$Text) {
    $line = "[{0}] {1}" -f (Get-Date -Format "yyyy-MM-dd HH:mm:ss"), $Text
    Write-Output $line
    Add-Content -Path $LogFile -Value $line -Encoding UTF8
}

Set-Location $Root
Write-Log "Старт автообновления"

Write-Log "Синхронизация Telegram и YouTube..."
& python scripts\build.py 2>&1 | ForEach-Object { Write-Log $_ }
if ($LASTEXITCODE -ne 0) {
    Write-Log "Синхронизация завершилась с ошибкой, релиз пропущен"
    exit 1
}

$changes = & git status --porcelain -- data site/assets/img/tg
if (-not $changes) {
    Write-Log "Изменений контента нет, релиз не нужен"
    exit 0
}

Write-Log "Есть изменения, запускаю релиз..."
$stamp = Get-Date -Format "yyyy-MM-dd HH:mm"
& python scripts\release.py -m "Автообновление контента $stamp" 2>&1 | ForEach-Object { Write-Log $_ }
if ($LASTEXITCODE -ne 0) {
    Write-Log "Релиз завершился с ошибкой"
    exit 1
}

Write-Log "Готово: сайт обновлён на хостинге и GitHub"
