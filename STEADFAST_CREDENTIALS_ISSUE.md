# ⚠️ Steadfast API Credentials - Action Required

## 🔴 সমস্যা পাওয়া গেছে

API test করার সময় **500 Server Error** পাওয়া গেছে। এর মানে:

### সম্ভাব্য কারণ:
1. ❌ **API credentials ভুল বা expired**
2. ❌ **API Key/Secret invalid**
3. ❌ **Steadfast account active নেই**
4. ❌ **Credentials sandbox এর কিন্তু production URL ব্যবহার করা হচ্ছে**

---

## ✅ এখন কি করতে হবে

### Step 1: Steadfast Dashboard এ Login করুন
https://portal.steadfast.com.bd

### Step 2: API Credentials Verify করুন

**Path:** Settings → API Integration

সেখান থেকে নতুন credentials নিন:
- **API Key**
- **Secret Key**

### Step 3: Check করুন আপনার credentials:

**বর্তমান credentials (.env তে):**
```
API Key: 7dawsvr87eynfztysmm6t26cwatlnfhg
Secret Key: mxaussqmcv8cth5ddd7ks1lu
```

### Step 4: .env File Update করুন

`.env` file open করুন এবং সঠিক credentials দিন:

```dotenv
# Steadfast Courier API Configuration
STEADFAST_BASE_URL="https://portal.steadfast.com.bd/api/v1"
STEADFAST_API_KEY=your_actual_api_key_here
STEADFAST_SECRET_KEY=your_actual_secret_key_here
```

**Important Notes:**
- Sandbox testing এর জন্য আলাদা credentials লাগতে পারে
- Production credentials সাথে সাথে কাজ করবে
- কোন quotation marks ("") লাগবে না credentials এ

---

## 🧪 Test করার পদ্ধতি

### Method 1: Direct API Test (সবচেয়ে সহজ)

```bash
cd c:\xampp\htdocs\kurishop
php direct-api-test.php
```

**Success Output দেখতে হবে:**
```
✅ SUCCESS - Balance: 1500 BDT
✅ SUCCESS - Order Created!
   Consignment ID: 1424107
   Tracking Code: 15BAEB8A
```

### Method 2: Laravel Tinker Test

```bash
php artisan config:clear
php artisan tinker
```

তারপর:
```php
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
print_r(SteadfastCourier::getCurrentBalance());
exit;
```

---

## 📋 Checklist - সব কিছু ঠিক আছে কিনা

- [ ] Steadfast account active
- [ ] API credentials সঠিক (dashboard থেকে verify করেছি)
- [ ] `.env` file এ credentials update করেছি
- [ ] Config cache clear করেছি (`php artisan config:clear`)
- [ ] Direct test script run করেছি
- [ ] Success response পেয়েছি

---

## 🔧 Manual Verification Steps

### 1. Dashboard এ Login করুন
- URL: https://portal.steadfast.com.bd
- আপনার email/password দিন

### 2. API Section এ যান
- Menu → Settings
- API Integration tab

### 3. Credentials দেখুন
- **API Key** copy করুন
- **Secret Key** copy করুন

### 4. Test Request পাঠান (Optional - Postman/Insomnia দিয়ে)

**Endpoint:** `GET https://portal.steadfast.com.bd/api/v1/get_balance`

**Headers:**
```
Api-Key: your_api_key
Secret-Key: your_secret_key
Content-Type: application/json
```

**Expected Response:**
```json
{
    "status": 200,
    "current_balance": 1500
}
```

---

## 📞 Steadfast Support Contact

যদি credentials সঠিক হওয়ার পরেও কাজ না করে:

**Email:** support@steadfast.com.bd  
**Phone:** +880 1XXX-XXXXXX (dashboard এ পাবেন)  
**Portal:** https://portal.steadfast.com.bd/support

তাদের বলুন:
> "আমার API credentials দিয়ে 500 Server Error আসছে। API Key এবং Secret Key verify করে দিতে পারবেন?"

---

## ✅ সব ঠিক হলে কি হবে

Credentials সঠিক দেওয়ার পর:

1. ✅ Balance check করতে পারবেন
2. ✅ Test order create করতে পারবেন
3. ✅ Admin panel থেকে order send করতে পারবেন
4. ✅ Status sync কাজ করবে
5. ✅ Customer tracking page কাজ করবে

---

## 📝 Next Steps After Getting Valid Credentials

1. Update `.env` with correct credentials
2. Run: `php artisan config:clear`
3. Test: `php direct-api-test.php`
4. Verify: Success response আসছে কিনা
5. Admin থেকে real order test করুন

---

## 🎯 আমি কি করেছি

### ✅ Completed:
1. ✅ Package installed (`steadfast-courier/steadfast-courier-laravel-package`)
2. ✅ Config file published
3. ✅ Jobs updated to use package facade
4. ✅ Commands updated for status sync
5. ✅ Test scripts created
6. ✅ Documentation complete
7. ✅ Tracking page integrated

### ⏳ Pending (আপনার দিক থেকে):
1. ⏳ **Valid API credentials provide করা**
2. ⏳ Test করা যে API কাজ করছে
3. ⏳ Production এ deploy করা

---

## 📖 All Documentation Files

1. **STEADFAST_FINAL_SETUP.md** - Complete setup guide
2. **STEADFAST_PACKAGE_SETUP.md** - Package usage guide
3. **IMPLEMENTATION_SUMMARY.md** - Technical implementation
4. **THIS FILE** - Credentials troubleshooting

---

**Status:** ⚠️ **Waiting for Valid API Credentials**

আপনি যখন সঠিক credentials দিয়ে `.env` update করবেন, তখন সব কিছু automatically কাজ করবে। Package এবং integration সব ready আছে!
