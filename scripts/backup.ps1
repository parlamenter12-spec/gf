param(
    [string]$BackupDir = "$(Split-Path -Parent $PSScriptRoot)\backups"
)

$projectPath = Split-Path -Parent $PSScriptRoot
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$backupFile = Join-Path $BackupDir "backup_$timestamp.zip"

if (-not (Test-Path $BackupDir)) {
    New-Item -ItemType Directory -Path $BackupDir | Out-Null
}

Write-Host "Creating backup: $backupFile"
Compress-Archive -Path "$projectPath\*" -DestinationPath $backupFile -Force -Update
Write-Host "Backup saved to $backupFile"
