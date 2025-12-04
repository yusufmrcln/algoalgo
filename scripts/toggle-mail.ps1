<#
Toggle development mail settings for this Laravel project.

Usage:
  # Set MAIL_MAILER to log (emails written to storage/logs/laravel.log)
  .\toggle-mail.ps1 -Mode log

  # Set MAIL_MAILER to mailtrap with provided credentials
  .\toggle-mail.ps1 -Mode mailtrap -Host "smtp.mailtrap.io" -Port 2525 -User "xxx" -Pass "yyy" -Encryption null

This script edits the local `.env` file in the project root. It will create a backup `.env.bak` before modifying.
#>

param(
    [Parameter(Mandatory=$true)]
    [ValidateSet('log','mailtrap')]
    [string]$Mode,

    [string]$Host,
    [int]$Port,
    [string]$User,
    [string]$Pass,
    [string]$Encryption = 'null'
)

$envPath = Join-Path (Get-Location) '.env'
if (-not (Test-Path $envPath)) {
    Write-Error ".env file not found in $(Get-Location). Jalankan skrip dari root proyek.`n"
    exit 1
}

Copy-Item $envPath ($envPath + '.bak') -Force
Write-Host "Backup .env dibuat: $($envPath + '.bak')"

$content = Get-Content $envPath -Raw

function Set-Or-Add([string]$key, [string]$value) {
    if ($content -match "(?m)^$([regex]::Escape($key))=") {
        $script:content = [regex]::Replace($script:content, "(?m)^$([regex]::Escape($key))=.*$", "$key=$value")
    } else {
        $script:content += "`n$key=$value"
    }
}

if ($Mode -eq 'log') {
    Set-Or-Add 'MAIL_MAILER' 'log'
    Write-Host "Set MAIL_MAILER=log"
} elseif ($Mode -eq 'mailtrap') {
    if (-not $Host -or -not $Port -or -not $User -or -not $Pass) {
        Write-Error "Untuk mode 'mailtrap', berikan -Host -Port -User -Pass"
        exit 1
    }
    Set-Or-Add 'MAIL_MAILER' 'smtp'
    Set-Or-Add 'MAIL_HOST' $Host
    Set-Or-Add 'MAIL_PORT' $Port
    Set-Or-Add 'MAIL_USERNAME' $User
    Set-Or-Add 'MAIL_PASSWORD' $Pass
    Set-Or-Add 'MAIL_ENCRYPTION' $Encryption
    Write-Host "Set MAIL_* untuk Mailtrap (host=$Host port=$Port)"
}

Set-Content -Path $envPath -Value $content -Force
Write-Host ".env berhasil diperbarui. Ingat untuk restart server jika perlu."
