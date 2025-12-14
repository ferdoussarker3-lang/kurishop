# ⚡ Live Server Deployment - Quick Checklist

## 🚀 3টি Easy Methods

### **Method 1: Git (সবচেয়ে ভালো - 5 মিনিট)**

```bash
# Local এ
git add -A
git commit -m "Add Steadfast integration"
git push origin main

# Live server এ
ssh user@yourliveserver.com
cd /var/www/kurishop
git pull origin main
composer install --no-dev
php artisan config:clear
```

### **Method 2: FTP (সহজ - 10 মিনিট)**

1. FileZilla খুলুন
2. এই files upload করুন:
   ```
   app/Jobs/SendToSteadfastJob.php
   app/Jobs/RequestSteadfastPickup.php
   app/Console/Commands/SyncSteadfastStatus.php
   app/Http/Controllers/Frontend/FrontendController.php
   config/steadfast-courier.php
   resources/views/frontEnd/layouts/customer/tracking.blade.php
   routes/web.php
   composer.json
   composer.lock
   ```

3. Live server SSH এ:
   ```bash
   cd /var/www/kurishop
   composer install --no-dev
   php artisan config:clear
   ```

### **Method 3: cPanel Dashboard (সবচেয়ে সহজ - 15 মিনিট)**

1. cPanel File Manager খুলুন
2. Manual upload করুন
3. SSH Terminal এ:
   ```bash
   cd public_html/kurishop
   composer update steadfast-courier/steadfast-courier-laravel-package
   php artisan config:clear
   ```

---

## 📝 Live Server Configuration (সবচেয়ে গুরুত্বপূর্ণ!)

### Step 1: .env Update করুন

```bash
ssh user@yourliveserver.com
cd /var/www/kurishop
nano .env
```

**পরিবর্তন করুন:**
```dotenv
APP_ENV=production
APP_DEBUG=false

# Database (production)
DB_HOST=your_live_db_host
DB_USERNAME=your_live_db_user
DB_PASSWORD=your_live_db_password
DB_DATABASE=your_live_database

# Queue
QUEUE_CONNECTION=database

# Steadfast (নিজের credentials দিন!)
STEADFAST_BASE_URL="https://portal.steadfast.com.bd/api/v1"
STEADFAST_API_KEY=your_real_api_key
STEADFAST_SECRET_KEY=your_real_secret_key
```

**Save করুন:** `Ctrl+O` → Enter → `Ctrl+X`

### Step 2: Composer Install

```bash
cd /var/www/kurishop
composer install --no-dev --optimize-autoloader
```

### Step 3: Cache Clear

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

### Step 4: Database (যদি নতুন migration থাকে)

```bash
php artisan migrate
```

---

## 🔄 Queue Worker Setup (Critical!)

### Supervisor Setup (Recommended)

```bash
sudo nano /etc/supervisor/conf.d/kurishop-worker.conf
```

**Copy-paste করুন:**
```ini
[program:kurishop-steadfast-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/kurishop/artisan queue:work --queue=default --tries=3
autostart=true
autorestart=true
numprocs=1
redirect_stderr=true
stdout_logfile=/var/www/kurishop/storage/logs/worker.log
user=www-data
```

**Start করুন:**
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start kurishop-steadfast-worker:*
```

---

## ⏰ Cron Setup (Status Sync)

```bash
crontab -e
```

**Add করুন:**
```bash
* * * * * cd /var/www/kurishop && php artisan schedule:run >> /dev/null 2>&1
```

---

## ✅ Testing (Deployment এর পর)

### 1. API Test

```bash
php direct-api-test.php
```

**Expected Output:**
```
✅ SUCCESS - Balance: 1500 BDT
✅ SUCCESS - Order Created!
```

### 2. Admin Test

1. Admin panel খুলুন
2. একটি order select করুন
3. "Send to Steadfast" click করুন
4. Success message দেখুন

### 3. Tracking Page Test

```
https://yourliveserver.com/track-order
```

---

## 🔍 Verification Checklist

```bash
# 1. Queue worker running?
sudo supervisorctl status kurishop-steadfast-worker:*

# 2. Logs clean?
tail -20 /var/www/kurishop/storage/logs/laravel.log

# 3. API working?
php direct-api-test.php

# 4. Composer installed?
composer --version
```

---

## 📊 Quick Command Reference

```bash
# SSH login
ssh user@yourliveserver.com

# Project folder
cd /var/www/kurishop

# Cache clear
php artisan config:clear

# Queue status
sudo supervisorctl status kurishop-steadfast-worker:*

# Restart queue
sudo supervisorctl restart kurishop-steadfast-worker:*

# View logs
tail -50 storage/logs/laravel.log

# Manually sync status
php artisan steadfast:sync-status

# Permissions fix
sudo chown -R www-data:www-data /var/www/kurishop
sudo chmod -R 775 /var/www/kurishop/storage
```

---

## 🎯 Deployment Timeline

| Step | Time | Status |
|------|------|--------|
| Files upload | 5 min | ⏳ |
| Composer install | 10 min | ⏳ |
| .env configure | 5 min | ⏳ |
| Cache clear | 2 min | ⏳ |
| Queue setup | 5 min | ⏳ |
| Testing | 10 min | ⏳ |
| **Total** | **37 min** | ⏳ |

---

## 🆘 Troubleshooting

### Queue not working?
```bash
sudo supervisorctl restart kurishop-steadfast-worker:*
tail -f /var/www/kurishop/storage/logs/worker.log
```

### 500 error?
```bash
php artisan config:clear
tail -50 /var/www/kurishop/storage/logs/laravel.log
```

### Permission denied?
```bash
sudo chown -R www-data:www-data /var/www/kurishop
sudo chmod -R 755 /var/www/kurishop
sudo chmod -R 775 /var/www/kurishop/storage
```

### API test failing?
```bash
# Check .env
cat .env | grep STEADFAST

# Verify credentials
php artisan tinker
>>> config('steadfast-courier.api_key')
>>> config('steadfast-courier.secret_key')
```

---

## 📖 Full Documentation

- **[DEPLOYMENT_GUIDE.md](DEPLOYMENT_GUIDE.md)** - বিস্তারিত গাইড
- **[COMPLETE_SUMMARY.md](COMPLETE_SUMMARY.md)** - সম্পূর্ণ overview
- **[STEADFAST_CREDENTIALS_ISSUE.md](STEADFAST_CREDENTIALS_ISSUE.md)** - API সমস্যা সমাধান

---

## ✨ Deployment Complete!

এই checklist follow করলে ৩০ মিনিটে production এ deploy করতে পারবেন। 

**Happy Deployment! 🚀**
