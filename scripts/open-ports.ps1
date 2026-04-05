# PowerShell script to open Windows Firewall ports for development servers
# Run this script as Administrator
param(
    [switch]$Public
)

$profile = 'Private'
if ($Public) { $profile = 'Public' }

# Ports and paths - update paths if Node/PHP are installed elsewhere
$nodePath = 'C:\Program Files\nodejs\node.exe'
$phpPaths = @("C:\xampp\php\php.exe", "C:\Program Files\php\php.exe")

function New-RuleIfNotExists {
    param($DisplayName, $Properties)
    $existing = Get-NetFirewallRule -DisplayName $DisplayName -ErrorAction SilentlyContinue
    if ($null -ne $existing) {
        Write-Host "Firewall rule already exists: $DisplayName"
    } else {
        Write-Host "Creating firewall rule: $DisplayName"
        New-NetFirewallRule @Properties | Out-Null
    }
}

# Allow port-based access for Vite and Laravel
New-RuleIfNotExists -DisplayName 'Allow Vite 5173' -Properties @{ DisplayName = 'Allow Vite 5173'; Direction = 'Inbound'; LocalPort = '5173'; Protocol = 'TCP'; Action = 'Allow'; Profile = $profile }
New-RuleIfNotExists -DisplayName 'Allow Laravel 8000' -Properties @{ DisplayName = 'Allow Laravel 8000'; Direction = 'Inbound'; LocalPort = '8000'; Protocol = 'TCP'; Action = 'Allow'; Profile = $profile }

# Allow node.exe and php.exe programmatically
New-RuleIfNotExists -DisplayName 'Allow node.exe' -Properties @{ DisplayName = 'Allow node.exe'; Direction = 'Inbound'; Program = $nodePath; Action = 'Allow'; Profile = $profile }
foreach ($p in $phpPaths) {
    if (Test-Path $p) {
        New-RuleIfNotExists -DisplayName "Allow php.exe ($p)" -Properties @{ DisplayName = "Allow php.exe ($p)"; Direction = 'Inbound'; Program = $p; Action = 'Allow'; Profile = $profile }
    }
}

Write-Host "Firewall rules verified/created. Profile used: $profile"
