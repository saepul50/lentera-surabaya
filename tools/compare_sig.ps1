$r = Invoke-RestMethod -Uri 'http://localhost:8080/api/auth.php' -Method Post -Body (@{id='u_test'; nama='Test'; role='warga'} | ConvertTo-Json) -ContentType 'application/json'
$tok = $r.token
Write-Host "Token: $tok"
$parts = $tok -split '\.'
$payloadB64 = $parts[0]
$sig = $parts[1]
Write-Host "payloadB64: $payloadB64"
Write-Host "sig: $sig"
$secret = 'change_me'
$hmac = [System.Security.Cryptography.HMACSHA256]::new([System.Text.Encoding]::UTF8.GetBytes($secret))
$computed = $hmac.ComputeHash([System.Text.Encoding]::UTF8.GetBytes($payloadB64))
$hex = ($computed | ForEach-Object { $_.ToString('x2') }) -join ''
Write-Host "computed: $hex"
Write-Host "sig equals computed? " ($hex -eq $sig)
