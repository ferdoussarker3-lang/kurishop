# 🚀 Live Server এ Deploy করার গাইড

## 📋 Pre-Deployment Checklist

- [x] ✅ Package installed locally
- [x] ✅ Code updated
- [x] ✅ Test scripts ready
- [ ] ⏳ Valid API credentials পাওয়া
- [ ] ⏳ Live server প্রস্তুত
- [ ] ⏳ Database backup নেওয়া
- [ ] ⏳ Deployment শুরু করা

---

## 📁 Deployment Methods

### **Method 1: Git (সবচেয়ে ভালো - Recommended)**

#### Step 1: Local এ Git commit করুন
```bash
cd c:\xampp\htdocs\kurishop

# Changes check করুন
git status

# সব changes add করুন
git add -A

# Commit করুন
git commit -m "Add Steadfast Courier integration with package"

# Remote এ push করুন
git push origin main  # অথবা আপনার branch name
```

#### Step 2: Live Server এ pull করুন
```bash
# SSH এ login করুন
ssh user@yourliveserver.com

# Project folder এ যান
cd /var/www/kurishop

# Latest code pull করুন
git pull origin main

# Composer dependencies install করুন
composer install --no-dev --optimize-autoloader

# Cache clear করুন
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Done!
```

---

### **Method 2: Manual File Upload (FTP/SFTP)**

#### Step 1: Local এ package vendor folder compress করুন

**Windows Command:**
```powershell
# PowerShell এ
Compress-Archive -Path "vendor/steadfast-courier" -DestinationPath "steadfast-vendor.zip"
Compress-Archive -Path "vendor/spatie/laravel-package-tools" -DestinationPath "spatie-vendor.zip"
```

#### Step 2: Updated files compress করুন

**Upload করবেন এই files:**
```
app/
├── Jobs/
│   ├── SendToSteadfastJob.php
│   └── RequestSteadfastPickup.php
├── Console/Commands/
│   └── SyncSteadfastStatus.php
└── Http/Controllers/Frontend/
    └── FrontendController.php

config/
└── steadfast-courier.php

resources/views/frontEnd/layouts/customer/
└── tracking.blade.php

routes/
└── web.php

.env (Updated)

composer.json
composer.lock
```

**Compress করুন:**
```powershell
# New folder তৈরি করুন
mkdir deploy-files

# Files copy করুন
Copy-Item -Path "app/*" -Destination "deploy-files/app/" -Recurse
Copy-Item -Path "config/steadfast-courier.php" -Destination "deploy-files/config/"
Copy-Item -Path "resources/views/frontEnd/layouts/customer/tracking.blade.php" -Destination "deploy-files/resources/"
Copy-Item -Path "routes/web.php" -Destination "deploy-files/routes/"
Copy-Item -Path "composer.json" -Destination "deploy-files/"
Copy-Item -Path "composer.lock" -Destination "deploy-files/"

# Zip করুন
Compress-Archive -Path "deploy-files" -DestinationPath "deploy-files.zip"
```

#### Step 3: FTP দিয়ে upload করুন

**FileZilla বা অন্য FTP client ব্যবহার করে:**

1. Live server এ connect করুন
2. Files upload করুন:
   - `/steadfast-vendor.zip` → `/vendor/`
   - `/deploy-files.zip` → `/` (root)

3. Live server এ extract করুন (SSH):
```bash
# Vendor extract করুন
cd /var/www/kurishop/vendor
unzip /var/www/kurishop/steadfast-vendor.zip
unzip /var/www/kurishop/spatie-vendor.zip

# Files extract করুন
cd /var/www/kurishop
unzip deploy-files.zip -o
```

---

### **Method 3: cPanel/Hosting Dashboard (সহজ)**

যদি cPanel আছে:

1. **File Manager খুলুন**
2. **Upload করুন:**
   - `app/Jobs/` files
   - `app/Console/Commands/` files
   - `config/steadfast-courier.php`
   - `resources/views/frontEnd/layouts/customer/tracking.blade.php`
   - `routes/web.php`

3. **Terminal এ (SSH):**
```bash
cd public_html/kurishop
composer update steadfast-courier/steadfast-courier-laravel-package
php artisan config:clear
```

---

## 🔧 Live Server Configuration

### Step 1: .env File Update

**SSH এ login করে:**
```bash
ssh user@yourliveserver.com
cd /var/www/kurishop
nano .env
```

**Update করুন:**
```dotenv
# আপনার live server details
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourliveserver.com

# Database (production)
DB_HOST=your_live_db_host
DB_DATABASE=your_live_db_name
DB_USERNAME=your_live_db_user
DB_PASSWORD=your_live_db_password

# Queue (production)
QUEUE_CONNECTION=database  # বা redis

# Steadfast (valid credentials দিতে হবে)
STEADFAST_BASE_URL="https://portal.steadfast.com.bd/api/v1"
STEADFAST_API_KEY=your_actual_api_key
STEADFAST_SECRET_KEY=your_actual_secret_key

# Others...
```

**Save করুন:** `Ctrl+O` → Enter → `Ctrl+X`

### Step 2: Composer Install

```bash
cd /var/www/kurishop

# Production dependencies install করুন
composer install --no-dev --optimize-autoloader

# Update করুন
composer update steadfast-courier/steadfast-courier-laravel-package
```

### Step 3: Cache Clear

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Step 4: Database (যদি নতুন columns থাকে)

```bash
# Migration run করুন
php artisan migrate

# Seeders run করুন (যদি থাকে)
php artisan db:seed
```

---

## 🔄 Queue Worker Setup (Critical!)

### Option 1: Supervisor (Recommended)

**Live server এ Supervisor config তৈরি করুন:**

```bash
sudo nano /etc/supervisor/conf.d/kurishop-worker.conf
```

**Add করুন:**
```ini
[program:kurishop-steadfast-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/kurishop/artisan queue:work --queue=default --tries=3 --timeout=90
autostart=true
autorestart=true
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/kurishop/storage/logs/worker.log
user=www-data
```

**Save করুন এবং restart করুন:**
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start kurishop-steadfast-worker:*
sudo supervisorctl status kurishop-steadfast-worker:*
```

### Option 2: Systemd Service

```bash
sudo nano /etc/systemd/system/kurishop-queue.service
```

**Add করুন:**
```ini
[Unit]
Description=Kurishop Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/kurishop
ExecStart=/usr/bin/php /var/www/kurishop/artisan queue:work --queue=default --tries=3
Restart=on-failure
RestartSec=10

[Install]
WantedBy=multi-user.target
```

**Enable এবং start করুন:**
```bash
sudo systemctl daemon-reload
sudo systemctl enable kurishop-queue.service
sudo systemctl start kurishop-queue.service
sudo systemctl status kurishop-queue.service
```

---

## ⏰ Cron Setup (Status Sync)

### Method 1: Direct Cron

```bash
# Crontab open করুন
crontab -e

# Add করুন:
* * * * * cd /var/www/kurishop && php artisan schedule:run >> /dev/null 2>&1
```

### Method 2: Laravel Scheduler

**`app/Console/Kernel.php` edit করুন:**

```php
protected function schedule(Schedule $schedule)
{
    // Steadfast status sync every 30 minutes
    $schedule->command('steadfast:sync-status')
        ->everyThirtyMinutes()
        ->withoutOverlapping()
        ->runInBackground();
}
```

Then crontab এ:
```bash
* * * * * cd /var/www/kurishop && php artisan schedule:run >> /dev/null 2>&1
```

---

## ✅ Live Server Testing

### Step 1: API Test করুন

```bash
# SSH এ
ssh user@yourliveserver.com
cd /var/www/kurishop

# Direct API test
php direct-api-test.php
```

**Expected Output:**
```
✅ SUCCESS - Balance: 1500 BDT
✅ SUCCESS - Order Created!
```

### Step 2: Laravel Test করুন

```bash
php artisan tinker
```

```php
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
print_r(SteadfastCourier::getCurrentBalance());
exit;
```

### Step 3: Browser Test করুন

1. **Admin panel এ যান:** https://yourliveserver.com/admin
2. **Orders page খুলুন**
3. **একটি order select করুন**
4. **"Send to Steadfast" click করুন**
5. **Success message দেখুন**
6. **Steadfast dashboard এ check করুন**

### Step 4: Customer Tracking Test করুন

1. **URL open করুন:** https://yourliveserver.com/track-order
2. **Invoice ID এবং Phone enter করুন**
3. **Track button click করুন**
4. **Order details দেখবেন**

---

## 🔍 Verification Checklist

- [ ] ✅ Files uploaded
- [ ] ✅ Composer installed
- [ ] ✅ .env updated with credentials
- [ ] ✅ Cache cleared
- [ ] ✅ Queue worker running
- [ ] ✅ Cron configured
- [ ] ✅ API test successful
- [ ] ✅ Admin test successful
- [ ] ✅ Tracking page working
- [ ] ✅ Logs clean (no errors)

---

## 📊 Live Server File Structure

```
/var/www/kurishop/
├── app/
│   ├── Jobs/
│   │   ├── SendToSteadfastJob.php ✅
│   │   └── RequestSteadfastPickup.php ✅
│   ├── Console/Commands/
│   │   └── SyncSteadfastStatus.php ✅
│   └── Http/Controllers/Frontend/
│       └── FrontendController.php ✅
├── config/
│   └── steadfast-courier.php ✅
├── resources/views/frontEnd/layouts/customer/
│   └── tracking.blade.php ✅
├── routes/
│   └── web.php ✅
├── vendor/
│   ├── steadfast-courier/
│   │   └── steadfast-courier-laravel-package/ ✅
│   └── spatie/laravel-package-tools/ ✅
├── storage/
│   └── logs/laravel.log
├── .env ✅ (with credentials)
├── composer.json ✅
└── composer.lock ✅
```

---

## 🚨 Troubleshooting on Live Server

### Problem 1: Composer autoload error

```bash
composer dump-autoload -o
php artisan config:clear
```

### Problem 2: Permission denied

```bash
sudo chown -R www-data:www-data /var/www/kurishop
sudo chmod -R 755 /var/www/kurishop
sudo chmod -R 775 /var/www/kurishop/storage
sudo chmod -R 775 /var/www/kurishop/bootstrap/cache
```

### Problem 3: Queue not working

```bash
# Check status
sudo supervisorctl status kurishop-steadfast-worker:*

# Restart
sudo supervisorctl restart kurishop-steadfast-worker:*

# Check logs
tail -f /var/www/kurishop/storage/logs/worker.log
```

### Problem 4: 500 error

```bash
# Check logs
tail -100 /var/www/kurishop/storage/logs/laravel.log

# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## 📝 Deployment Checklist

**Before Deployment:**
- [x] ✅ Backup local .env
- [x] ✅ Backup live database
- [x] ✅ Git commit করা
- [x] ✅ Test করা

**Deployment Steps:**
1. [ ] Files upload/push করুন
2. [ ] Composer install করুন
3. [ ] .env configure করুন
4. [ ] Cache clear করুন
5. [ ] Migration run করুন (যদি থাকে)
6. [ ] Supervisor/Cron setup করুন
7. [ ] Test করুন
8. [ ] Monitor logs

**Post Deployment:**
- [ ] API test করুন
- [ ] Admin test করুন
- [ ] Tracking page test করুন
- [ ] Logs check করুন
- [ ] Queue worker check করুন

---

## 🔒 Security Notes

### Live Server Security:

1. **Environment Variables:**
   - Never commit `.env` to git
   - Use `.env.example` for reference
   - Keep credentials safe

2. **File Permissions:**
   ```bash
   sudo chmod 600 /var/www/kurishop/.env
   sudo chmod -R 775 /var/www/kurishop/storage
   sudo chmod -R 775 /var/www/kurishop/bootstrap/cache
   ```

3. **SSL Certificate:**
   - আপনার domain এর জন্য SSL enable করুন
   - HTTPS ব্যবহার করুন

4. **Firewall:**
   - Database port secure রাখুন
   - SSH port change করুন (optional)

---

## 📞 Live Server Provider Commands

### Shared Hosting (cPanel):
- SSH access থাকলে: উপরের commands চলবে
- SSH না থাকলে: FTP দিয়ে manual upload করুন

### VPS (DigitalOcean, Linode, AWS):
- সব commands work করবে
- Supervisor/Systemd setup করতে পারবেন

### Dedicated Server:
- সম্পূর্ণ control আছে
- সব কিছু configure করতে পারবেন

---

## ⏱️ Deployment Time Estimate

| Step | Time |
|------|------|
| Files upload | 5 min |
| Composer install | 5-10 min |
| Configuration | 5 min |
| Cache clear | 2 min |
| Supervisor setup | 5 min |
| Testing | 10 min |
| **Total** | **30-40 min** |

---

## ✅ Post-Deployment Steps

### 1. Monitor করুন

```bash
# Queue worker status
sudo supervisorctl status kurishop-steadfast-worker:*

# Logs check করুন
tail -f /var/www/kurishop/storage/logs/laravel.log

# Database check করুন
mysql -u user -p dbname
```

### 2. Test করুন

1. Admin panel থেকে test order send করুন
2. Steadfast dashboard এ verify করুন
3. Tracking page test করুন

### 3. Monitor করুন 24 hours

- Queue worker running থাকছে কিনা
- Errors আসছে কিনা
- Performance ঠিক আছে কিনা

---

## 🎉 Deployment Complete!

যখন সব ঠিক থাকবে:

✅ Orders automatically Steadfast এ পাঠাবে  
✅ Status automatically sync হবে  
✅ Customers tracking page use করতে পারবে  
✅ সব কিছু production-ready থাকবে

---

## 📚 Quick Reference

```bash
# SSH login
ssh user@yourliveserver.com

# Project folder
cd /var/www/kurishop

# Cache clear
php artisan config:clear
php artisan cache:clear

# Status sync (manual)
php artisan steadfast:sync-status

# Queue status
sudo supervisorctl status kurishop-steadfast-worker:*

# Logs
tail -f storage/logs/laravel.log

# Test
php direct-api-test.php
```

---

**Happy Deployment! 🚀**
