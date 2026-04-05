# Helper script: Start Laravel server and Vite for LAN development
# Usage: Open two PowerShell prompts and run the appropriate lines below, or run this script with -Background option

param(
    [switch]$Background
)

# Resolve the repository root so background launches work from any shell location.
$repoRoot = Split-Path -Parent $PSScriptRoot

# Figure out a suitable IPv4 address
$ip = (Get-NetIPAddress -AddressFamily IPv4 -PrefixOrigin Dhcp | Where-Object {$_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*'} | Select-Object -First 1 -ExpandProperty IPAddress)
if (-not $ip) { $ip = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object {$_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*'} | Select-Object -First 1 -ExpandProperty IPAddress) }
if (-not $ip) { Write-Error 'Unable to determine LAN IPv4 address.'; exit 1 }

Write-Host "Detected LAN IP: $ip"

# Command to start Laravel server
$laravelCmd = "php artisan serve --host=0.0.0.0 --port=8000"
# Command to start vite with HMR host set
$viteCmd = "powershell -NoProfile -ExecutionPolicy Bypass -Command `"`$env:VITE_HMR_HOST='$ip'; `$env:HOST='0.0.0.0'; npm run dev`""

Write-Host 'Start Laravel with (in a new terminal):'
Write-Host $laravelCmd
Write-Host ``
Write-Host 'Then start Vite with (in a new terminal):'
Write-Host $viteCmd

if ($Background) {
    Start-Process -FilePath 'php' -ArgumentList @('artisan', 'serve', '--host=0.0.0.0', '--port=8000') -WorkingDirectory $repoRoot -WindowStyle Hidden
    $env:VITE_HMR_HOST = $ip
    $env:HOST = '0.0.0.0'
    Start-Process -FilePath 'npm.cmd' -ArgumentList @('run', 'dev') -WorkingDirectory $repoRoot -WindowStyle Hidden
    Write-Host 'Servers started in background'
}
