# Run Vite with HMR host set to LAN IP address
# This script auto-detects the host's IPv4 address and configures Vite for LAN access

$ip = (Get-NetIPAddress -AddressFamily IPv4 -PrefixOrigin Dhcp -ErrorAction SilentlyContinue | Where-Object { $_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*' } | Select-Object -First 1 -ExpandProperty IPAddress)

if (-not $ip) {
    $ip = (Get-NetIPAddress -AddressFamily IPv4 -ErrorAction SilentlyContinue | Where-Object { $_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*' } | Select-Object -First 1 -ExpandProperty IPAddress)
}

if (-not $ip) {
    Write-Error "Unable to detect LAN IPv4 address"
    exit 1
}

Write-Host "Detected LAN IP: $ip" -ForegroundColor Green
Write-Host "Starting Vite with HMR host set to $ip..." -ForegroundColor Cyan

$env:VITE_HMR_HOST = $ip
$env:HOST = '0.0.0.0'

& npx vite
