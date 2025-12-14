<?php

namespace App\Console\Commands;

use App\Models\Order;
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSteadfastStatus extends Command
{
    protected $signature = 'steadfast:sync-status';
    protected $description = 'Sync order status from Steadfast courier';

    public function handle(): int
    {
        $this->info('Starting Steadfast status sync...');

        // Get all orders with steadfast consignment
        $orders = Order::whereNotNull('steadfast_consignment_id')
            ->where('order_status', '!=', 6) // Exclude completed orders
            ->get();

        if ($orders->isEmpty()) {
            $this->info('No orders to sync.');
            return 0;
        }

        $synced = 0;
        $failed = 0;

        foreach ($orders as $order) {
            try {
                $status = SteadfastCourier::checkDeliveryStatusByInvoiceId($order->invoice_id);

                if ($status && isset($status['status']) && $status['status'] == 200) {
                    // Parse Steadfast status mapping
                    $steadfastStatus = $status['delivery_status'] ?? null;
                    $newOrderStatus = $this->mapSteadfastStatus($steadfastStatus);

                    if ($newOrderStatus && $newOrderStatus !== $order->order_status) {
                        $order->update(['order_status' => $newOrderStatus]);
                        $this->line("✓ Order {$order->invoice_id}: Status updated to {$newOrderStatus} ({$steadfastStatus})");
                        $synced++;
                    } else {
                        $this->line("- Order {$order->invoice_id}: No status change ({$steadfastStatus})");
                    }
                } else {
                    $this->warn("✗ Order {$order->invoice_id}: Failed to fetch status");
                    $failed++;
                }
            } catch (\Exception $e) {
                $this->error("✗ Order {$order->invoice_id}: Exception - {$e->getMessage()}");
                $failed++;
            }
        }

        $this->info("Sync complete: {$synced} synced, {$failed} failed.");

        return 0;
    }

    /**
     * Map Steadfast status codes to local order statuses
     * Based on official Steadfast package documentation
     */
    private function mapSteadfastStatus(?string $status): ?int
    {
        $mapping = [
            'pending'                             => 4,  // In Courier
            'in_review'                           => 4,  // In Courier
            'hold'                                => 4,  // In Courier
            'picked_up'                           => 5,  // On Way (Delivery)
            'on_the_way'                          => 5,  // On Way (Delivery)
            'in_transit'                          => 5,  // On Way (Delivery)
            'delivered'                           => 6,  // Completed
            'delivered_approval_pending'          => 6,  // Completed (awaiting admin approval)
            'partial_delivered'                   => 6,  // Completed
            'partial_delivered_approval_pending'  => 6,  // Completed
            'cancelled'                           => 2,  // Cancelled
            'cancelled_approval_pending'          => 2,  // Cancelled
            'unknown'                             => null,  // Don't update
            'unknown_approval_pending'            => null,  // Don't update
        ];

        return $mapping[strtolower($status ?? '')] ?? null;
    }
}
