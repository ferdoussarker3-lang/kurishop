<?php

namespace App\Jobs;

use App\Models\Order;
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RequestSteadfastPickup implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $orderId;

    public function __construct(int $orderId)
    {
        $this->orderId = $orderId;
    }

    /**
     * Check status and mark as pickup requested
     * Note: Steadfast package doesn't have separate pickup request endpoint
     * Status is automatically managed by Steadfast after order approval
     */
    public function handle(): void
    {
        $order = Order::find($this->orderId);

        if (!$order || !$order->steadfast_consignment_id) {
            Log::warning('RequestSteadfastPickup: Order or consignment missing', ['order_id' => $this->orderId]);
            return;
        }

        try {
            // Check current delivery status
            $resp = SteadfastCourier::checkDeliveryStatusByConsignmentId($order->steadfast_consignment_id);

            if (isset($resp['status']) && $resp['status'] == 200) {
                $deliveryStatus = $resp['delivery_status'] ?? 'unknown';
                
                $order->update([
                    'steadfast_pickup_requested' => true,
                ]);
                
                Log::info('Steadfast status checked after order creation', [
                    'order_id'        => $order->id,
                    'delivery_status' => $deliveryStatus,
                ]);
            } else {
                Log::warning('Steadfast status check failed', [
                    'order_id' => $order->id,
                    'response' => $resp,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Steadfast pickup check exception', [
                'order_id' => $order->id,
                'error'    => $e->getMessage(),
            ]);
        }
    }
}
