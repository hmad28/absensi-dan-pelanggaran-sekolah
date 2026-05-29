# Deployment Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Deploy Cahaya Sunnah MVP on one Windows school PC with Docker Compose so staff can access it over LAN, with optional Cloudflare Tunnel later.

**Architecture:** Docker Compose runs Laravel PHP-FPM app, Nginx web server, MySQL 8 database, and optional Redis/cloudflared services. Production default is LAN-only; internet exposure requires extra Cloudflare Access and login hardening.

**Tech Stack:** Windows 10/11, WSL2, Docker Desktop, Docker Compose, PHP 8.4-FPM, Nginx, MySQL 8.4, Redis optional, Cloudflare Tunnel optional.

---

## 1. Deployment Modes

## 1.1 Development Laptop

Purpose:

- Developer build and testing.
- Uses Docker Compose.
- Access via `http://localhost:8011` by default in development (`WEB_PORT=8011`). Use `WEB_PORT=8000` for school-PC LAN deployment.

## 1.2 School PC LAN Deployment

Purpose:

- MVP production/pilot.
- One Windows PC acts as server.
- Staff access from Chrome/Edge via LAN/WiFi.
- Access URL: `http://<PC-IP>:8000` or `http://<PC-IP>` if port 80 used.

## 1.3 Optional Online Access

Purpose:

- Staff access from outside school.
- Cloudflare Tunnel points public domain to local app.
- Must enable extra security.

Not default MVP. Enable only after LAN pilot stable.

## 2. Docker Services

```text
docker-compose.yml
├── app         PHP 8.4-FPM + Laravel code
├── nginx       HTTP server, serves public files
├── mysql       MySQL 8 database
├── redis       Cache/queue standby for v2 or sessions if needed
└── cloudflared Optional tunnel daemon
```

## 3. Ports

Default:

| Service | Internal | Host | Notes |
|---|---:|---:|---|
| nginx | 80 | `${WEB_PORT:-8011}` dev, `8000` production | Staff browser access |
| mysql | 3306 | not exposed | Internal only |
| redis | 6379 | not exposed | Internal only |
| app | 9000 | not exposed | Internal only |

Production LAN recommended host port: `8000` to avoid Windows port 80 conflicts.

## 4. Environment Variables

Production `.env` values:

```env
APP_NAME="Cahaya Sunnah"
APP_ENV=production
APP_KEY=base64:generated-key
APP_DEBUG=false
APP_URL=http://192.168.1.10:8000
APP_TIMEZONE=Asia/Jakarta
WEB_PORT=8000

LOG_CHANNEL=stack
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=cahaya_sunnah
DB_USERNAME=cahaya_user
DB_PASSWORD=strong-generated-password

SESSION_DRIVER=database
SESSION_LIFETIME=120
CACHE_STORE=database
QUEUE_CONNECTION=sync

FILESYSTEM_DISK=public
BACKUP_DISK=local

DEFAULT_ADMIN_EMAIL=admin@cahayasunnah.local
```

Rules:

- Never commit real `.env`.
- Generate unique DB password for school PC.
- Set `APP_DEBUG=false` before handover.

## 5. Docker File Layout

```text
docker/
├── app/
│   └── Dockerfile
├── nginx/
│   └── default.conf
└── cloudflared/
    └── README.md
```

Root:

```text
docker-compose.yml
.env.example
```

## 6. Development Deployment Steps

Run from project root:

```powershell
docker compose up -d --build
docker compose exec app composer install
docker compose exec app npm install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link
docker compose exec app npm run dev
```

Open:

```text
http://localhost:8011
```

Expected:

- Login page appears.
- Default admin can login.
- Dashboard appears.

## 7. Production Build Steps

Before packaging/deploy:

```powershell
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app npm ci
docker compose exec app npm run build
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
docker compose exec app php artisan event:cache
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link
```

If using volume-mounted code on Windows, ensure built assets exist in `public/build`.

## 8. School PC Prerequisites

PC requirements:

- Windows 10/11 64-bit.
- Minimum 8 GB RAM; 16 GB recommended.
- SSD recommended.
- Stable LAN/WiFi connection.
- User account with admin permission during setup.

Install once:

1. Enable virtualization in BIOS if needed.
2. Install WSL2.
3. Install Docker Desktop.
4. Start Docker Desktop.
5. Confirm Docker works:

```powershell
docker --version
docker compose version
```

Expected:

```text
Docker version ...
Docker Compose version ...
```

## 9. School PC LAN Deployment Steps

### 9.1 Copy Project

Copy project folder to school PC, recommended path:

```text
C:\CahayaSunnah\app
```

### 9.2 Configure `.env`

Create `.env` from `.env.example` and set:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=http://<PC-IP>:8000
WEB_PORT=8000
DB_PASSWORD=<strong-password>
```

Get PC IP:

```powershell
ipconfig
```

Use IPv4 address from active WiFi/LAN adapter.

### 9.3 Start Containers

```powershell
docker compose up -d --build
```

### 9.4 Initialize App

```powershell
docker compose exec app php artisan key:generate --force
docker compose exec app php artisan migrate --seed --force
docker compose exec app php artisan storage:link
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### 9.5 Test On Server PC

Open browser:

```text
http://localhost:8000
```

Login with default admin, then change password.

### 9.6 Configure Windows Firewall

Allow inbound TCP port 8000.

PowerShell as Administrator:

```powershell
New-NetFirewallRule -DisplayName "Cahaya Sunnah Web" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

### 9.7 Test From Another Device

From laptop/phone on same WiFi:

```text
http://<PC-IP>:8000
```

Expected:

- Login page opens.
- Staff can login.

If not working:

- Confirm device on same WiFi/LAN.
- Confirm PC IP unchanged.
- Confirm Docker containers running.
- Confirm firewall rule exists.

## 10. Backup SOP

### 10.1 Admin Daily/Weekly Backup

Frequency:

- During pilot: every school day after attendance completed.
- After stable use: minimum weekly.

Steps:

1. Login as Admin.
2. Open Backup page.
3. Click Download Database Backup.
4. Save file to external drive or cloud storage.
5. Confirm file size > 0 bytes.

Filename format:

```text
backup-YYYYMMDD-HHMMSS.sql
```

File backup is not included in MVP backup UI; database backup is the supported admin download.

### 10.2 Restore SOP

Restore is developer/admin technical task in MVP.

Do not provide one-click restore UI to non-technical staff unless stakeholder accepts data-loss risk.

Restore test must be done once before handover:

1. Download backup from production-like app.
2. Restore into dev/staging database.
3. Login and confirm students/attendance exist.

## 11. Optional Cloudflare Tunnel Plan

Enable only if school needs access outside LAN.

### 11.1 Requirements

- Domain controlled in Cloudflare.
- Cloudflare Zero Trust access.
- School PC internet stable.
- Admin accepts that app availability depends on PC power and internet.

### 11.2 Security Controls Required

Before exposing online:

- `APP_DEBUG=false`.
- HTTPS through Cloudflare.
- Laravel login rate limiting.
- Cloudflare Turnstile on login page.
- Cloudflare Access in front of app.
- Restrict Access to approved school emails or one-time PIN.
- Strong admin password.
- Regular backups.

### 11.3 Tunnel Target

Tunnel points to Nginx service:

```text
http://localhost:8000
```

Public example:

```text
https://absensi.sekolah.sch.id
```

Do not hardcode real domain until stakeholder provides it.

### 11.4 Failure Mode

If server PC off or internet down, users see Cloudflare 523/connection error.

Handover SOP must say:

- Check server PC power.
- Check Docker Desktop running.
- Check internet connection.
- Restart tunnel/container if needed.

## 12. Monitoring And Maintenance

MVP maintenance checks:

Weekly:

- Confirm backup downloaded.
- Confirm disk space > 10 GB free.
- Confirm Docker containers healthy.

Monthly:

- Test report generation.
- Export backup and restore to dev machine.
- Apply app updates if developer provides patch.

Useful commands for developer:

```powershell
docker compose ps
docker compose logs nginx --tail=100
docker compose logs app --tail=100
docker compose logs mysql --tail=100
docker compose restart
```

## 13. Data Safety

Rules:

- Never delete Docker volumes without verified backup.
- Never run `docker compose down -v` on production PC unless restoring from backup.
- Never edit database manually during school hours.
- Always download backup before update.

Update procedure:

1. Download database backup.
2. Download files backup if available.
3. Stop app during off-hours.
4. Apply code update.
5. Run migrations.
6. Run smoke test.
7. Reopen access.

## 14. Production Smoke Test

After deploy/update:

```text
[ ] Login page opens from server PC
[ ] Login page opens from another LAN device
[ ] Admin login works
[ ] Guru login works
[ ] Dashboard loads
[ ] Student list loads
[ ] Teacher list loads
[ ] Student attendance page loads
[ ] Submit test attendance on demo class works
[ ] Generate student attendance PDF works
[ ] Download database backup works
[ ] Logout works
```

## 15. Handover Documents To Create

```text
docs/handover/admin-guide.md
docs/handover/backup-restore-sop.md
docs/handover/deployment-checklist.md
```

Admin guide must cover:

- Login/logout.
- Change password.
- Manage students.
- Import students.
- Input attendance.
- Input/validate violations.
- Print reports.
- Backup database.

Deployment checklist must cover:

- PC IP address.
- Access URL.
- Admin account changed.
- Firewall rule created.
- Backup tested.
- Staff device test passed.

## 16. Deployment Checklist

**Status note:** Checklist below is for real school-PC handover. Local M5 deployment prep is complete; these items stay unchecked until target PC/LAN/staff actions happen.

- [ ] Docker Desktop installed.
- [ ] WSL2 enabled.
- [ ] Project copied to `C:\CahayaSunnah\app`.
- [ ] `.env` configured with production values.
- [ ] Containers built and running.
- [ ] Migrations and seeders run.
- [ ] Storage link created.
- [ ] Config/routes/views cached.
- [ ] Windows firewall inbound rule added.
- [ ] App opens from server PC.
- [ ] App opens from another LAN device.
- [ ] Default admin password changed.
- [ ] School settings filled.
- [ ] Initial student/teacher data imported.
- [ ] Sample attendance submitted.
- [ ] Sample PDF generated.
- [ ] Database backup downloaded.
- [ ] Restore test completed on dev machine.
- [ ] Admin/TU trained.

