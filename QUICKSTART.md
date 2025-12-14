# 🚀 Quick Start Guide - Steadfast Integration

## ⚡ 5-Minute Setup

### Step 1: Update .env File
```dotenv
STEADFAST_BASE=https://portal.steadfast.com.bd/api/v1
STEADFAST_API_KEY=your_api_key_from_steadfast
STEADFAST_SECRET_KEY=your_secret_key_from_steadfast
QUEUE_CONNECTION=database
```

### Step 2: Clear Config
```bash
php artisan config:clear
```

### Step 3: Start Queue Worker (Keep Running)
```bash
php artisan queue:work
```
*Keep this terminal open - it processes background jobs*

### Step 4: Test!

#### Test A: Send Order to Steadfast
1. Go to Admin Orders page
2. Select an order
3. Click "Send to Steadfast" button
4. Check `storage/logs/laravel.log` for success message

#### Test B: Check Status Sync
```bash
# In a new terminal
php artisan steadfast:sync-status
```

#### Test C: Visit Tracking Page
1. Go to: `http://localhost:8000/track-order`
2. Enter Invoice ID + Phone Number
3. See order details with Steadfast tracking link

---

## ✅ Features You Now Have

| Feature | How to Use |
|---------|-----------|
| **Auto Send to Steadfast** | Admin Orders → "Send to Steadfast" button |
| **Auto Pickup Request** | Automatic after consignment approval (2 min) |
| **Status Sync** | `php artisan steadfast:sync-status` (or setup cron) |
| **Customer Tracking** | Visit `/track-order` public page |

---

## 📊 Status Codes

After sending to Steadfast:
- **Status 4** = In Courier (pending/approved)
- **Status 5** = On the Way (picked up/in transit)
- **Status 6** = Completed (delivered)
- **Status 2** = Cancelled

---

## 🔍 Monitoring

### Check Logs
```bash
# View logs (last 50 lines)
tail -50 storage/logs/laravel.log

# Search for Steadfast
tail -100 storage/logs/laravel.log | grep -i steadfast

# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 50 | Select-String "Steadfast"
```

### Check Queue Jobs
```bash
php artisan queue:failed          # Failed jobs
php artisan queue:retry all       # Retry all failed
php artisan queue:work --verbose  # See job details
```

---

## 🎯 Common Tasks

### Schedule Status Sync (Production)
Add to crontab:
```bash
*/30 * * * * cd /path/to/kurishop && php artisan steadfast:sync-status >> /dev/null 2>&1
```

### Manually Sync Statuses
```bash
php artisan steadfast:sync-status
```

### Retry Failed Orders
```bash
# If "Send to Steadfast" fails
php artisan queue:retry all
```

---

## 🚨 Troubleshooting

**Queue worker not running?**
```bash
php artisan queue:work --verbose
```

**Jobs not processing?**
```bash
# Check if queue worker is alive
php artisan queue:failed
# Retry them
php artisan queue:retry all
```

**Tracking page showing no results?**
- Verify phone number format (11 digits for BD: `01711234567`)
- Check invoice ID is correct

**Steadfast API errors?**
- Check `.env` credentials are correct
- Verify `STEADFAST_BASE` URL is correct
- Check `laravel.log` for details

---

## 📱 API Reference

### Create Consignment
```php
$steadfast = new \App\Services\SteadfastService();
$response = $steadfast->createConsignment([
    'invoice'           => '2501-001',
    'recipient_name'    => 'Customer Name',
    'recipient_phone'   => '01711234567',
    'recipient_address' => 'Dhaka, Bangladesh',
    'cod_amount'        => 1500,
    'delivery_type'     => 'COD',
    'item_description'  => 'Product',
]);
```

### Get Status
```php
$response = $steadfast->getStatusByInvoice('2501-001');
// Returns: { status: 'approved', consignment_id: '...', ... }
```

### Request Pickup
```php
$response = $steadfast->requestPickup('steadfast_consignment_id');
```

---

## 📞 Files Modified

- `app/Services/SteadfastService.php` - API client
- `app/Jobs/SendToSteadfastJob.php` - Order sender
- `app/Jobs/RequestSteadfastPickup.php` - Auto pickup
- `app/Console/Commands/SyncSteadfastStatus.php` - Status sync
- `app/Http/Controllers/Frontend/FrontendController.php` - Tracking
- `resources/views/frontEnd/layouts/customer/tracking.blade.php` - Tracking UI
- `routes/web.php` - /track-order route

---

## ✨ That's It!

Your Steadfast integration is ready! 🎉

For detailed setup guide, see: **STEADFAST_SETUP.md**  
For full implementation details, see: **IMPLEMENTATION_SUMMARY.md**

---

**Questions?** Check the logs: `storage/logs/laravel.log`
