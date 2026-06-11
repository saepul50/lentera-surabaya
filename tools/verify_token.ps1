$r = Invoke-RestMethod -Uri 'http://localhost:8080/api/auth.php' -Method Post -Body (@{id='u_test'; nama='Test'; role='warga'} | ConvertTo-Json) -ContentType 'application/json'
$tok = $r.token
Write-Host "Generated token: $tok"
$res = Invoke-RestMethod -Uri 'http://localhost:3000/api/auth/token' -Method Post -Body (@{token=$tok} | ConvertTo-Json) -ContentType 'application/json'
Write-Host "Node verification result:`n" ($res | ConvertTo-Json -Depth 5)
