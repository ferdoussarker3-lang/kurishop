# 🚀 Steadfast Courier Package - সম্পূর্ণ Setup গাইড

## ✅ Installation সম্পন্ন হয়েছে!

আপনার Kurishop project-এ **Steadfast Courier Laravel Package** সফলভাবে install এবং configure করা হয়েছে।

---

## 📦 কি কি Install হয়েছে

### 1. **Composer Package**
```bash
steadfast-courier/steadfast-courier-laravel-package v1.1.4
```

### 2. **Configuration Files**
- `config/steadfast-courier.php` - Package config file
- `.env` - আপনার API credentials যুক্ত করা হয়েছে

### 3. **Environment Variables**
```dotenv
STEADFAST_BASE_URL="https://portal.steadfast.com.bd/api/v1"
STEADFAST_API_KEY=7dawsvr87eynfztysmm6t26cwatlnfhg
STEADFAST_SECRET_KEY=mxaussqmcv8cth5ddd7ks1lu
```

### 4. **Updated Files**
- `app/Jobs/SendToSteadfastJob.php` - এখন package facade ব্যবহার করে
- `app/Jobs/RequestSteadfastPickup.php` - Status check করার জন্য update
- `app/Console/Commands/SyncSteadfastStatus.php` - Package API ব্যবহার করে

---

## 🎯 কিভাবে ব্যবহার করবেন

### Method 1: Facade ব্যবহার করে (Recommended)

```php
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;

// 1. Place Order
$orderData = [
    'invoice'            => '123456',
    'recipient_name'     => 'John Doe',
    'recipient_phone'    => '01711234567',
    'recipient_address'  => 'House 123, Road 5, Dhanmondi, Dhaka',
    'cod_amount'         => 1000,
    'note'               => 'Handle with care'
];

$response = SteadfastCourier::placeOrder($orderData);

// Response:
// [
//     "status" => 200,
//     "message" => "Consignment has been created successfully.",
//     "consignment" => [
//         "consignment_id" => 1424107,
//         "tracking_code" => "15BAEB8A",
//         "status" => "in_review",
//         ...
//     ]
// ]

// 2. Check Status by Invoice
$status = SteadfastCourier::checkDeliveryStatusByInvoiceId('123456');

// 3. Check Status by Consignment ID
$status = SteadfastCourier::checkDeliveryStatusByConsignmentId(1424107);

// 4. Check Status by Tracking Code
$status = SteadfastCourier::checkDeliveryStatusByTrackingCode('15BAEB8A');

// 5. Get Current Balance
$balance = SteadfastCourier::getCurrentBalance();
```

### Method 2: Bulk Order Create

```php
$ordersData = [
    [
        'invoice' => '123456',
        'recipient_name' => 'John Doe',
        'recipient_phone' => '01711234567',
        'recipient_address' => '123 Main St',
        'cod_amount' => 1000,
        'note' => 'Handle with care'
    ],
    [
        'invoice' => '789012',
        'recipient_name' => 'Jane Smith',
        'recipient_phone' => '01812345678',
        'recipient_address' => '456 Elm St',
        'cod_amount' => 1500,
        'note' => 'Fragile'
    ]
];

$response = SteadfastCourier::bulkCreateOrders($ordersData);
```

---

## 🧪 Testing

### Quick Test (CLI)

```bash
# Test package installation
php steadfast-test.php
```

এটি একটি test order create করবে এবং:
- Current balance check করবে
- Order place করবে
- Status retrieve করবে
- সব response দেখাবে

### Manual Test Steps

1. **Balance Check করুন:**
```bash
php artisan tinker
>>> use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
>>> SteadfastCourier::getCurrentBalance();
```

Expected Output:
```php
[
  "status" => 200,
  "current_balance" => 0  // বা আপনার actual balance
]
```

2. **Test Order Create করুন:**
```bash
php artisan tinker
>>> use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
>>> $order = [
...     'invoice' => 'TEST-' . time(),
...     'recipient_name' => 'Test Customer',
...     'recipient_phone' => '01711234567',
...     'recipient_address' => 'House 123, Dhanmondi, Dhaka',
...     'cod_amount' => 500,
...     'note' => 'Test order'
... ];
>>> SteadfastCourier::placeOrder($order);
```

3. **Admin Panel থেকে Test করুন:**
   - Admin → Orders
   - একটি order select করুন
   - "Send to Steadfast" button click করুন
   - Success message দেখবেন
   - Steadfast dashboard এ গিয়ে verify করুন

---

## 🔄 Workflow

### Order Create থেকে Delivery পর্যন্ত:

```
1. Customer চেকআউট করে
   ↓
2. Order database এ create হয়
   ↓
3. Admin "Send to Steadfast" click করে
   ↓
4. SendToSteadfastJob (Background) run হয়
   │
   ├─ Package এর placeOrder() call করে
   ├─ Consignment ID + Tracking Code পায়
   ├─ Database update করে
   └─ RequestSteadfastPickup job queue করে (2 min delay)
   ↓
5. 2 মিনিট পর Status Check হয়
   ↓
6. Cron job প্রতি 30 মিনিটে status sync করে
   │
   └─ checkDeliveryStatusByInvoiceId() call করে
   └─ Local status update করে
   ↓
7. Customer tracking page এ status দেখে
```

---

## 📊 Status Mapping

### Steadfast Status → Local Order Status

| Steadfast Status | Local Status | ID |
|------------------|--------------|-----|
| pending | In Courier | 4 |
| in_review | In Courier | 4 |
| hold | In Courier | 4 |
| picked_up | On the Way | 5 |
| on_the_way | On the Way | 5 |
| in_transit | On the Way | 5 |
| delivered | Completed | 6 |
| delivered_approval_pending | Completed | 6 |
| partial_delivered | Completed | 6 |
| cancelled | Cancelled | 2 |
| cancelled_approval_pending | Cancelled | 2 |

---

## 🎛️ Available Commands

```bash
# Status sync (manually)
php artisan steadfast:sync-status

# Config clear (after .env changes)
php artisan config:clear

# Queue worker (for background jobs)
php artisan queue:work

# Test package
php steadfast-test.php
```

---

## 📝 Production Setup

### 1. Queue Configuration

`.env` file এ:
```dotenv
QUEUE_CONNECTION=database  # বা redis
```

Queue worker চালু করুন:
```bash
php artisan queue:work
```

Production এ **Supervisor** ব্যবহার করুন:
```ini
[program:kurishop-worker]
command=php /path/to/kurishop/artisan queue:work
autostart=true
autorestart=true
user=www-data
stdout_logfile=/path/to/kurishop/storage/logs/worker.log
```

### 2. Cron Setup (Status Sync)

Crontab এ add করুন:
```bash
# Status sync every 30 minutes
*/30 * * * * cd /path/to/kurishop && php artisan steadfast:sync-status >> /dev/null 2>&1
```

অথবা Laravel Scheduler ব্যবহার করুন:

`app/Console/Kernel.php` এ:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('steadfast:sync-status')
        ->everyThirtyMinutes()
        ->onFailure(function () {
            Log::error('Steadfast sync failed');
        });
}
```

তারপর crontab এ:
```bash
* * * * * cd /path/to/kurishop && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🔍 Troubleshooting

### Issue 1: "Invalid credentials" error

**Solution:**
1. Check `.env` file এ credentials ঠিক আছে কিনা
2. Config clear করুন: `php artisan config:clear`
3. Tinker দিয়ে test করুন:
```bash
php artisan tinker
>>> config('steadfast-courier.api_key')
```

### Issue 2: Job not executing

**Solution:**
1. Queue connection check করুন: `.env` এ `QUEUE_CONNECTION=database`
2. Queue worker run করুন: `php artisan queue:work`
3. Failed jobs check করুন: `SELECT * FROM failed_jobs;`

### Issue 3: Status not syncing

**Solution:**
1. Command manually run করুন: `php artisan steadfast:sync-status`
2. Log check করুন: `storage/logs/laravel.log`
3. API credentials verify করুন

---

## 📖 Package Documentation

Official Package: https://github.com/steadfast-it/SteadFast-Courier-Laravel-Package

Features:
- ✅ Place Order
- ✅ Bulk Order Create
- ✅ Check Delivery Status (3 ways)
- ✅ Get Current Balance
- ✅ Webhook Integration (optional)

---

## 🎉 সব কিছু Ready!

এখন আপনি:
1. ✅ Admin থেকে order পাঠাতে পারবেন
2. ✅ Status automatically sync হবে
3. ✅ Customer tracking page কাজ করবে
4. ✅ Queue jobs background এ run হবে

**Next Steps:**
1. Test order create করুন
2. Steadfast dashboard এ verify করুন
3. Production এ deploy করুন
4. Supervisor + Cron setup করুন

---

## 📞 Support

কোন সমস্যা হলে:
- Log file check করুন: `storage/logs/laravel.log`
- Package documentation দেখুন
- Steadfast support contact করুন: https://steadfast.com.bd

---

**Installation Date:** December 14, 2025  
**Package Version:** 1.1.4  
**Status:** ✅ Production Ready
