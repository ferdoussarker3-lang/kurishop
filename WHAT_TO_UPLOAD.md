# 📦 কোন Files Upload করতে হবে?

## ❌ Full Project Upload করবেন না!

**পুরো project upload করলে:**
- Time waste হবে (100+ MB)
- Network এ pressure পড়বে
- Mistakes হার বেশি থাকবে
- Performance issues হতে পারে

---

## ✅ শুধু এই Files Upload করুন

### **Category 1: আমরা যা Change/Create করেছি (অবশ্যই Upload)**

```
✅ app/Jobs/SendToSteadfastJob.php (Modified)
✅ app/Jobs/RequestSteadfastPickup.php (Modified)
✅ app/Console/Commands/SyncSteadfastStatus.php (Modified)
✅ app/Http/Controllers/Frontend/FrontendController.php (Modified)

✅ config/steadfast-courier.php (New - Package file)

✅ resources/views/frontEnd/layouts/customer/tracking.blade.php (New)

✅ routes/web.php (Modified)

✅ composer.json (Modified)
✅ composer.lock (Modified)

✅ .env (Modified - Update with live credentials)
```

**Total Size:** ~100 KB

---

## ❌ Upload করবেন না

```
❌ vendor/ folder (Package files)
   → composer install দিয়ে automatically install হবে

❌ storage/ folder
   → Live server এর own storage থাকবে

❌ bootstrap/cache/ folder
   → Automatically regenerate হবে

❌ node_modules/ (যদি থাকে)
   → npm install দিয়ে install হবে

❌ .git/ folder (যদি থাকে)
   → Git clone/pull করে পাবেন
```

---

## 🚀 সবচেয়ে ভালো Approach

### **Option 1: Git ব্যবহার করুন (Best)**

```bash
# Local এ
git add .
git commit -m "Add Steadfast integration"
git push origin main

# Live server এ
git pull origin main
composer install --no-dev
php artisan config:clear
```

**Advantages:**
- ✅ Selective upload (শুধু changed files)
- ✅ Version control
- ✅ Easy rollback
- ✅ Fast

---

### **Option 2: Selective FTP Upload**

**এই 10টা file upload করুন:**

1. `app/Jobs/SendToSteadfastJob.php`
2. `app/Jobs/RequestSteadfastPickup.php`
3. `app/Console/Commands/SyncSteadfastStatus.php`
4. `app/Http/Controllers/Frontend/FrontendController.php`
5. `config/steadfast-courier.php`
6. `resources/views/frontEnd/layouts/customer/tracking.blade.php`
7. `routes/web.php`
8. `composer.json`
9. `composer.lock`
10. `.env` (Live credentials দিয়ে)

**Live Server এ তারপর:**
```bash
cd /var/www/kurishop
composer install --no-dev
php artisan config:clear
```

---

### **Option 3: Zip করে Upload**

```bash
# Local এ folder তৈরি করুন
mkdir steadfast-deploy

# Files copy করুন
Copy-Item "app/Jobs/SendToSteadfastJob.php" -Destination "steadfast-deploy/"
Copy-Item "app/Jobs/RequestSteadfastPickup.php" -Destination "steadfast-deploy/"
Copy-Item "app/Console/Commands/SyncSteadfastStatus.php" -Destination "steadfast-deploy/"
Copy-Item "app/Http/Controllers/Frontend/FrontendController.php" -Destination "steadfast-deploy/"
Copy-Item "config/steadfast-courier.php" -Destination "steadfast-deploy/"
Copy-Item "resources/views/frontEnd/layouts/customer/tracking.blade.php" -Destination "steadfast-deploy/"
Copy-Item "routes/web.php" -Destination "steadfast-deploy/"
Copy-Item "composer.json" -Destination "steadfast-deploy/"
Copy-Item "composer.lock" -Destination "steadfast-deploy/"
Copy-Item ".env" -Destination "steadfast-deploy/"

# Zip করুন
Compress-Archive -Path "steadfast-deploy" -DestinationPath "steadfast-deploy.zip"
```

**Size:** ~100 KB (খুবই ছোট)

**Upload করুন FTP দিয়ে**

**Live Server এ extract করুন:**
```bash
cd /var/www/kurishop
unzip steadfast-deploy.zip -o
composer install --no-dev
php artisan config:clear
```

---

## 📊 Comparison Table

| Method | Time | Size | Risk | Speed |
|--------|------|------|------|-------|
| Full Project | 30 min | 100+ MB | High | Slow |
| Git | 5 min | Small | Low | Fast ✅ |
| Selective FTP | 10 min | 100 KB | Low | Fast ✅ |
| Zip Upload | 10 min | 100 KB | Low | Fast ✅ |

---

## 🎯 Recommended: Git Method

### **Step 1: Local এ commit করুন**

```bash
cd c:\xampp\htdocs\kurishop
git status  # কি changed দেখুন

git add -A
git commit -m "Add Steadfast Courier integration package"
git push origin main  # অথবা আপনার branch name
```

### **Step 2: Live Server এ pull করুন**

```bash
ssh user@yourliveserver.com
cd /var/www/kurishop

# Latest code pull করুন
git pull origin main

# Composer install করুন (এটা vendor folder install করবে)
composer install --no-dev --optimize-autoloader

# Cache clear করুন
php artisan config:clear
php artisan cache:clear

# Done! ✅
```

---

## 📝 কি কি কখনো Upload করবেন না

### **1. vendor/ Folder**
```bash
# এটা Never upload করবেন না!
# composer install দিয়ে automatically install হবে

composer install --no-dev  # Live server এ এই command চলান
```

### **2. storage/ Folder**
```bash
# Live server এর নিজস্ব storage থাকবে
# Logs, uploaded files সব তার মধ্যে থাকবে
```

### **3. bootstrap/cache/ Folder**
```bash
# Automatically regenerate হবে
php artisan config:clear  # এটা যথেষ্ট
```

### **4. node_modules/ Folder** (যদি থাকে)
```bash
# npm install দিয়ে install হবে
npm install --production  # Live server এ
```

### **5. .git/ Folder**
```bash
# Git repository না থাকলে upload করার দরকার নেই
# এটা অনেক বড় থাকে (100+ MB)
```

---

## 🔒 Never Upload These Files

```
❌ .env (Password থাকে!)
   → Manually create করুন live server এ

❌ .env.local (Development only)

❌ .DS_Store (Mac files)

❌ Thumbs.db (Windows files)

❌ *.log (Log files)

❌ composer.phar

❌ .phpunit.result.cache
```

---

## ✅ Final Checklist

**Upload করবেন এই files:**
- [x] Modified PHP files (10টা)
- [x] composer.json & composer.lock
- [x] .env (নতুন credentials দিয়ে)

**Upload করবেন না:**
- [x] vendor/ (composer install করবেন)
- [x] storage/ (Live server এর own থাকবে)
- [x] node_modules/ (npm install করবেন)
- [x] .git/ (Git থেকে pull করবেন)

**Live Server এ করবেন:**
```bash
composer install --no-dev
php artisan config:clear
php artisan cache:clear
```

---

## 💡 Pro Tips

### **Tip 1: Git Best Practice**
```bash
# Always .env.example রাখুন
cp .env .env.example  # Local এ
git add .env.example
git commit -m "Add env example"
git push

# Live server এ
cp .env.example .env
# Edit করুন with production values
nano .env
```

### **Tip 2: Use .gitignore**

আপনার `.gitignore` তে যা আছে তা upload হবে না:
```
/vendor
/storage
/bootstrap/cache
node_modules
.env
.env.*.php
```

### **Tip 3: Selective Push**

```bash
# শুধু specific files push করুন
git add app/Jobs/SendToSteadfastJob.php
git add config/steadfast-courier.php
git commit -m "Update Steadfast integration"
git push origin main
```

---

## 🚀 Quick Start Command

**এক command এ সব করুন:**

```bash
# Live Server এ
cd /var/www/kurishop && \
git pull origin main && \
composer install --no-dev && \
php artisan config:clear && \
php artisan cache:clear && \
php artisan migrate && \
echo "✅ Deployment complete!"
```

---

## 📌 Summary

| Upload করুন | সাইজ | Method |
|-----------|------|--------|
| ✅ 10 PHP files | 100 KB | Git / FTP |
| ✅ composer.json/lock | 50 KB | Git / FTP |
| ✅ .env | 2 KB | Manual edit |
| ❌ vendor/ | 100+ MB | `composer install` |
| ❌ storage/ | Variable | Live server only |

---

## 🎯 Best Practice: Git

**Local:**
```bash
git add .
git commit -m "Steadfast integration"
git push origin main
```

**Live Server:**
```bash
git pull origin main
composer install --no-dev
php artisan config:clear
```

**Time:** 5 minutes ⚡  
**Size:** ~200 KB 💾  
**Safety:** 100% ✅

---

**Upload করুন শুধু necessary files - Full project নয়! 🎯**
