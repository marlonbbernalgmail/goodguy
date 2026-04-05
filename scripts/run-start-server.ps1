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

# Update APP_URL in .env file directly
php -r "`$content = file_get_contents('.env'); `$content = preg_replace('/^APP_URL=.*$/m', 'APP_URL=http://$ip:8000', `$content); file_put_contents('.env', `$content);"

# Set environment variable just in case
$env:APP_URL = "http://$ip:8000"

# Clear any cached config
php artisan config:clear

# Build assets
npm run build

# Start Laravel backend accessible on LAN
php artisan serve --host=0.0.0.0 --port=8000
