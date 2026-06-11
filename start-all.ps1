Param()
Push-Location "$PSScriptRoot\modul-b-nodejs"
Write-Host "Starting Modul B (Node.js) in background..."
Start-Process -FilePath node -ArgumentList 'server.js' -WorkingDirectory (Get-Location) -NoNewWindow
Pop-Location

Push-Location "$PSScriptRoot\modul-a-php"
Write-Host "Starting Modul A (PHP built-in) in background..."
Start-Process -FilePath php -ArgumentList '-S localhost:8080 -t .' -WorkingDirectory (Get-Location) -NoNewWindow
Pop-Location

Write-Host "Both processes started. Node: http://localhost:3000  PHP: http://localhost:8080"
