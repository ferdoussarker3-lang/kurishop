<?php

namespace App\Helpers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class InvoiceHelper
{
    /**
     * Generate unique invoice ID with format: YYBB-XXX
     * YY = last 2 digits of current year
     * BB = current month (01-12)
     * XXX = sequential 3-digit number (001, 002, ..., 999)
     * 
     * Example: 2512-001, 2512-002, 2512-003 (Dec 2025)
     */
    public static function generateInvoiceId()
    {
        $year = now()->format('y');      // 25 for 2025
        $month = now()->format('m');     // 12 for December
        $prefix = $year . $month;        // 2512

        // Get the highest sequential number for this year-month
        $lastOrder = Order::where(DB::raw("LEFT(invoice_id, 4)"), $prefix)
            ->latest('id')
            ->first();

        if ($lastOrder) {
            // Extract the sequential part (last 3 digits)
            $lastSequence = (int) substr($lastOrder->invoice_id, -3);
            $nextSequence = $lastSequence + 1;
        } else {
            // First invoice for this month
            $nextSequence = 1;
        }

        // Format: YYBB-XXX (e.g., 2512-001)
        return $prefix . '-' . str_pad($nextSequence, 3, '0', STR_PAD_LEFT);
    }
}
