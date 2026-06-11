Write-Output "Stopping PM2 (if present) and killing node/php processes..."
try { pm2 stop all } catch { }
Get-Process php -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
Get-Process node -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
Write-Output "Done."
Param()
# Stop pm2-managed processes if pm2 exists, otherwise kill node/php processes
if (Get-Command pm2 -ErrorAction SilentlyContinue) {
    Write-Host "Stopping PM2 processes from ecosystem..."
    pm2 stop ecosystem.config.js || pm2 stop ./modul-b-nodejs/ecosystem.config.js
    pm2 delete ecosystem.config.js || pm2 delete ./modul-b-nodejs/ecosystem.config.js
    Write-Host "PM2 stopped.";
} else {
    Write-Host "Killing node and php processes..."
    Get-Process node -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
    Get-Process php -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
    Write-Host "Processes killed.";
}
