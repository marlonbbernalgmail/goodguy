# This script runs both Laravel (php artisan serve) and Vite for LAN access using PowerShell

# Detect LAN IP
$ip = (Get-NetIPAddress -AddressFamily IPv4 -PrefixOrigin Dhcp -ErrorAction SilentlyContinue | Where-Object { $_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*' } | Select-Object -First 1 -ExpandProperty IPAddress)
if (-not $ip) {
    $ip = (Get-NetIPAddress -AddressFamily IPv4 -ErrorAction SilentlyContinue | Where-Object { $_.IPAddress -notlike '169.*' -and $_.IPAddress -notlike '127.*' } | Select-Object -First 1 -ExpandProperty IPAddress)
}
if (-not $ip) {
    Write-Error "Unable to detect LAN IPv4 address"
    exit 1
}

Write-Host "Detected LAN IP: $ip" -ForegroundColor Green

# Start Laravel backend
Start-Process powershell -ArgumentList 'php artisan serve --host=0.0.0.0 --port=8000' -NoNewWindow

# Start Vite frontend with LAN HMR
$env:VITE_HMR_HOST = $ip
$env:HOST = '0.0.0.0'
Start-Process powershell -ArgumentList 'npx vite' -NoNewWindow
