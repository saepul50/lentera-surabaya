Deployment & Environment — Lentera Surabaya

Overview

This document describes how to set up and run the project locally and recommended production deployment notes.

Contents
- Requirements
- Environment variables
- MySQL (lentera_db) setup
- MongoDB setup
- Run PHP (Modul A)
- Run Node (Modul B)
- Run both (PowerShell)
- Tests
- Production notes
- Troubleshooting

Requirements

- Windows / Linux/macOS
- PHP 8.0+ (tested 8.3)
- MySQL 5.7+ or MariaDB with JSON support
- Node.js 18+ (tested Node 24)
- MongoDB (server for chat persistence)
- curl, unzip (dev tools)

Environment

Create a `.env` in `modul-b-nodejs` with values similar to:

PORT=3000
MONGO_URI=mongodb://127.0.0.1:27017/lentera_chat
JWT_SECRET=change_me

PHP side configuration is in `modul-a-php/config/database.php` — update the DSN / credentials if your MySQL differs.

Database (MySQL) setup

1. Import schema: open phpMyAdmin and import `setup.sql` (located at project root). Or, from shell:

```powershell
mysql -u root -p < finalproject/lentera-surabaya/setup.sql
```

2. If your MySQL has a password, supply `-p` and enter it when prompted.

MongoDB setup

- Start a local mongo server and ensure `MONGO_URI` in `modul-b-nodejs/.env` points to it.

Run locally (development)

PHP (Modul A)

- From project root (or where `modul-a-php` is):

```powershell
# start PHP built-in server (for development only)
php -S localhost:8080 -t finalproject/lentera-surabaya/modul-a-php
```

- The PHP APIs are under `/api/*.php` and frontends at `/register.php`, `/login.php`, `/ajukan.php`, `/pengajuan_list.php`.

Node (Modul B)

```powershell
cd finalproject/lentera-surabaya/modul-b-nodejs
npm install
npm run start
```

- Node server listens on `http://localhost:3000` by default (see `.env`).

Start both together (PowerShell helper)

There is a `start-all.ps1` script (project root) to start Node and PHP dev servers in separate terminals — open the file and adapt paths if needed.

Running tests

- Socket tests (Modul B):

```powershell
cd finalproject/lentera-surabaya/modul-b-nodejs
npm run test-socket
```

- API E2E tests are manual curl examples in `finalproject/lentera-surabaya/tmp` and were used during development.

Production notes

- PHP: use Nginx + PHP-FPM or Apache + PHP-FPM. Do not use PHP built-in server in production.
- Node: run with `pm2` or systemd. Example with pm2:

```bash
cd finalproject/lentera-surabaya/modul-b-nodejs
npm install -g pm2
pm2 start server.js --name lentera-chat --env production
pm2 save
```

## Testing multipart/form-data (pengajuan)

You can test the `api/pengajuan.php` endpoint with a browser or curl. A simple browser form is available at:

- [tools/test_form_pengajuan.html](modul-a-php/tools/test_form_pengajuan.html#L1)

Example curl (Linux/macOS):

```
curl -v -X POST "http://localhost:8080/api/pengajuan.php" \
	-F "user_id=1" \
	-F "penduduk_id=2" \
	-F "jenis_surat_id=1" \
	-F "keperluan=Tes upload file" \
	-F "berkas[]=@/full/path/to/file.pdf"
```

Example PowerShell (use curl.exe to bypass the `curl` alias):

```
curl.exe -X POST "http://localhost:8080/api/pengajuan.php" \
	-F "user_id=1" -F "penduduk_id=2" -F "jenis_surat_id=1" \
	-F "keperluan=Tes upload file" -F "berkas[]=@C:/path/to/file.pdf"
```

If you prefer not to attach files, omit the `berkas[]` fields — the endpoint accepts urlencoded/form-data without files as well.

```

- Reverse proxy: place Nginx in front of PHP-FPM and Node (socket server). Configure TLS with Let's Encrypt.
- Secrets: keep `JWT_SECRET` and DB credentials out of repo; use environment variables or a secrets manager.

Security & hardening (recommendations)

- Validate and sanitize all user input server-side.
- Rate-limit public endpoints (login, register) and use strong password policies.
- Serve uploads from a protected folder; consider access checks and virus scanning.
- Set proper CORS policies for APIs.

Troubleshooting

- `mysql` not found: add MySQL client path to your PATH or use phpMyAdmin.
- Ports in use: Node uses 3000 and PHP 8080 — kill processes or change ports in `.env` or startup command.
- Permissions: ensure `modul-a-php/uploads/berkas` is writable by the web server user.

Next steps

- Add systemd service files / PM2 ecosystem config and CI workflow.
- Add proper migrations & seeders (current `setup.sql` + `modul-a-php/tools/seed.php`).
If you want, I can now create PM2 ecosystem files and a basic `docker-compose.yml` for local development.

Docker (development compose)

From the project root you'll find `docker-compose.yml` which starts MySQL, MongoDB, PHP (Apache) and the Node socket server. It mounts local code into containers for live development. Example commands:

```bash
# build images and start services
docker compose up --build -d

# view logs
docker compose logs -f node

# stop and remove
docker compose down
```

- The MySQL service mounts `setup.sql` to `/docker-entrypoint-initdb.d/` so the database will be created on first run. Adjust credentials in `docker-compose.yml` if you need a non-default root password.
- The Node service uses `modul-b-nodejs/Dockerfile` and expects `MONGO_URI` to point to `mongo` service.

Notes:
- The MySQL service mounts `setup.sql` to `/docker-entrypoint-initdb.d/` so the database will be created on first run. Adjust credentials in `docker-compose.yml` if you need a non-default root password.
- The Node service uses `modul-b-nodejs/Dockerfile` and expects `MONGO_URI` to point to `mongo` service.

PDF generation (Dompdf)

The project includes a `modul-a-php/api/generate_pdf.php` endpoint that renders a printable HTML template and uses Dompdf when available. To enable PDF generation:

```powershell
cd finalproject/lentera-surabaya/modul-a-php
composer require dompdf/dompdf
```

If Dompdf is not installed the endpoint will return a 501 with instructions; you can preview the HTML by requesting `?html=1`.
- The MySQL service mounts `setup.sql` to `/docker-entrypoint-initdb.d/` so the database will be created on first run. Adjust credentials in `docker-compose.yml` if you need a non-default root password.
- The Node service uses `modul-b-nodejs/Dockerfile` and expects `MONGO_URI` to point to `mongo` service.

If you want, I can add a `docker-compose.override.yml` with example `.env` mappings or convert this to a `docker` profile. Say `compose-override` to continue.

Override and env examples

You can provide a `docker-compose.override.yml` alongside `docker-compose.yml` to customize mounts and environment mappings for your machine. A sample `docker-compose.override.yml` and `.env.example` are included in the project root. Copy `.env.example` to `.env` and adjust values before running `docker compose up`.
