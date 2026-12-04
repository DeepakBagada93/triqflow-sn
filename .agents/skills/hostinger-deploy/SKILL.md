---
name: hostinger-deploy
description: Deploy TriqFlow from GitHub to Hostinger Shared Hosting via SSH/rsync, with phpMyAdmin, Remote MySQL, symlinked public_html, and zero-downtime post-deploy verification. Activate when configuring CI/CD, Hostinger SSH, Remote MySQL, phpMyAdmin exports/imports, or troubleshooting shared-hosting deployments.
---

# Hostinger Shared Hosting Deployment (GitHub + SSH + phpMyAdmin + Remote MySQL)

TriqFlow deploys from **GitHub (`main`) -> GitHub Actions -> Hostinger Shared Hosting** over SSH (port `65002`). Assets (`npm run build`) and production Composer dependencies (`composer install --no-dev`) are built in GitHub Actions so Hostinger's shared RAM/CPU limits are never hit.

---

## 1. Hostinger hPanel & Server Prerequisites

### A. SSH Access
1. In Hostinger **hPanel -> Advanced -> SSH Access**, enable SSH and note:
   - **Host / IP:** e.g. `185.x.x.x` or `srvXXXX.hstgr.io`
   - **Port:** `65002`
   - **Username:** e.g. `u123456789`
2. Add your GitHub Actions deploy public key in `~/.ssh/authorized_keys` on Hostinger (`chmod 700 ~/.ssh && chmod 600 ~/.ssh/authorized_keys`).

### B. Directory Layout & `public_html` Symlink
Place the Laravel app outside `public_html` (e.g. `~/domains/triqflow.com/app`) and symlink `public_html` to `app/public` so `.env` and `storage/` are never web-accessible:

```bash
cd ~/domains/triqflow.com
mv public_html public_html_backup
ln -s ~/domains/triqflow.com/app/public ~/domains/triqflow.com/public_html
```

### C. PHP Version
In **hPanel -> Advanced -> PHP Configuration**, select **PHP 8.3+** and ensure extensions are enabled: `bcmath`, `ctype`, `gd`, `intl`, `mbstring`, `pdo_mysql`, `xml`, `zip`.

---

## 2. Database: MySQL, phpMyAdmin & Remote MySQL

### A. Create Database in hPanel
1. Go to **hPanel -> Databases -> Management** and create the MySQL database, user, and strong password.
2. On the Hostinger server itself (`.env`), use:
   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u123456789_triqflow
   DB_USERNAME=u123456789_admin
   DB_PASSWORD=your-strong-password
   ```

### B. Remote MySQL Access
1. In **hPanel -> Databases -> Remote MySQL**, allowlist your local machine IP (or use `%` temporarily if your IP is dynamic, then restrict it).
2. Connect from local tools (TablePlus, DBeaver, MySQL CLI) using Hostinger's **Remote MySQL Hostname/IP** on port `3306`, OR use an **SSH tunnel** (more secure, no public port exposure):
   ```bash
   ssh -p 65002 -N -L 3307:127.0.0.1:3306 u123456789@YOUR_HOSTINGER_IP
   # Then connect locally to 127.0.0.1:3307
   ```

### C. phpMyAdmin Workflow
- Access **hPanel -> Databases -> phpMyAdmin** for ad-hoc inspection, manual SQL exports, or emergency edits.
- **Backup before schema changes:** Export `users`, `orders`, `order_items`, `listings`, `posts`, `sponsors`, and `newsletter_subscribers` before running destructive migrations.
- **Never** import a local dev dump over production — use `php artisan migrate --force` for schema changes and Filament `/admin` (or targeted SQL) for content updates.

---

## 3. GitHub Actions CI/CD (`.github/workflows/deploy-hostinger.yml`)

Add these **Repository Secrets** in GitHub (**Settings -> Secrets and variables -> Actions**):
- `HOSTINGER_SSH_HOST`: Server IP or hostname
- `HOSTINGER_SSH_PORT`: `65002`
- `HOSTINGER_SSH_USER`: `u123456789`
- `HOSTINGER_SSH_KEY`: Private SSH key (matching `~/.ssh/authorized_keys` on Hostinger)
- `HOSTINGER_DEPLOY_PATH`: Absolute path on Hostinger, e.g. `/home/u123456789/domains/triqflow.com/app`

The workflow automatically:
1. Installs production PHP deps (`composer install --no-dev --optimize-autoloader`).
2. Builds Tailwind/Vite assets (`npm ci && npm run build`).
3. Runs `php artisan test --compact` (blocks deploy if tests fail).
4. Syncs files via `rsync` while preserving server `.env`, `storage/`, and uploaded private ZIPs (`storage/app/private`).
5. Runs `php artisan migrate --force`, `storage:link`, and `php artisan optimize` over SSH.

---

## 4. Production `.env` Checklist on Hostinger

Ensure `.env` at `HOSTINGER_DEPLOY_PATH/.env` has:
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://triqflow.com`
- `SESSION_SECURE_COOKIE=true`
- `MAIL_MAILER=smtp` (Hostinger SMTP or Resend/Postmark) so order & newsletter double-opt-in emails deliver reliably
- `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET` (if using Razorpay API)
- `STRIPE_KEY`, `STRIPE_SECRET`, `STRIPE_WEBHOOK_SECRET` (if using Stripe API)
- `ANALYTICS_SCRIPT_URL` / `ANALYTICS_DOMAIN` / `ANALYTICS_WEBSITE_ID` (optional Plausible/Umami)

---

## 5. Cron Job for Scheduled Tasks & Queue

In **hPanel -> Advanced -> Cron Jobs**, add a `1-minute` cron:
```bash
* * * * * cd /home/u123456789/domains/triqflow.com/app && php artisan schedule:run >> /dev/null 2>&1
```
And if using `QUEUE_CONNECTION=database` on shared hosting (where long-running `queue:work` daemons may be killed), add a cron every minute:
```bash
* * * * * cd /home/u123456789/domains/triqflow.com/app && php artisan queue:work --stop-when-empty --max-time=50 >> /dev/null 2>&1
```

---

## 6. Post-Deploy Verification

After every deploy, verify:
1. `https://triqflow.com/` returns HTTP `200` and Vite CSS/JS load cleanly (no 404 on `/build/assets/*`).
2. `/workflows`, `/mcp-directory`, `/free-directory`, `/news`, `/admin` return HTTP `200`.
3. `/sitemap.xml`, `/feed.xml`, `/llms.txt`, and `/og/post/{slug}.png` return HTTP `200`.
4. Check `storage/logs/laravel.log` via SSH for zero runtime exceptions.
