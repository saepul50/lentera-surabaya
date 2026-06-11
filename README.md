Lentera Surabaya — Minimal scaffold

Modules:
- modul-a-php: Modul Manajemen Surat (PHP)
- modul-b-nodejs: Modul Chat (Node.js + MongoDB)

Quick start (Windows / PowerShell)

1) Modul B (Node.js)

```powershell
cd finalproject\lentera-surabaya\modul-b-nodejs
npm install
node server.js
# health check:
# curl http://localhost:3000/api/health
# run socket test (requires server running):
# npm run test-socket
```

2) Modul A (PHP)

```powershell
cd finalproject\lentera-surabaya\modul-a-php
php -S localhost:8080 -t .
# open http://localhost:8080/
```

3) Start both (Windows PowerShell)

```powershell
cd finalproject\lentera-surabaya
.\start-all.ps1
```

Notes:
- Modul B expects MongoDB on `mongodb://127.0.0.1:27017` by default. You can override via `.env` or `MONGO_URI` env var.
- Modul A database config template is in `modul-a-php/config/database.php` — adjust credentials or set environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
- This scaffold includes basic persistence for chat messages and room creation in Modul B; expand per `planning_lentera_surabaya.md` for full features.
