# Установка ежедневного автообновления сайта (задача планировщика Windows).
#
#   powershell -ExecutionPolicy Bypass -File scripts\install_autoupdate.ps1
#   powershell -ExecutionPolicy Bypass -File scripts\install_autoupdate.ps1 -Hour 9 -Minute 30

param(
    [int]$Hour = 10,
    [int]$Minute = 0
)

$Root = Split-Path -Parent $PSScriptRoot
$Script = Join-Path $Root "scripts\auto_update.ps1"
$Action = New-ScheduledTaskAction -Execute "powershell.exe" -Argument "-NoProfile -ExecutionPolicy Bypass -File `"$Script`"" -WorkingDirectory $Root
$Trigger = New-ScheduledTaskTrigger -Daily -At ("{0:D2}:{1:D2}" -f $Hour, $Minute)
$Settings = New-ScheduledTaskSettingsSet -StartWhenAvailable -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries

Register-ScheduledTask -TaskName "OG-Lab-AutoUpdate" -Action $Action -Trigger $Trigger -Settings $Settings -Force | Out-Null
Write-Output "Задача OG-Lab-AutoUpdate установлена: ежедневно в $Hour`:$Minute"
Write-Output "Снять:  Unregister-ScheduledTask -TaskName OG-Lab-AutoUpdate -Confirm:`$false"
