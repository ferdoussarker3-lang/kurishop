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

class SendToSteadfastJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $orderId;

    public function __construct(int $orderId)
    {
        $this->orderId = $orderId;
    }

    public function handle(): void
    {
        $order = Order::with('shipping')->find($this->orderId);

        if (!$order || !$order->shipping) {
            Log::error('Steadfast: Order or shipping missing', ['order_id' => $this->orderId]);
            return;
        }

        $shipping = $order->shipping;

        // Normalize phone: remove non-digits, keep last 11 (BD standard)
        $phone = preg_replace('/\D+/', '', $shipping->phone);
        $phone = substr($phone, -11); // Last 11 digits

        $payload = [
            'invoice'            => (string) $order->invoice_id,
            'recipient_name'     => $shipping->name,
            'recipient_phone'    => $phone,
            'recipient_address'  => $shipping->address,
            'cod_amount'         => (int) round($order->amount),
            'note'               => 'Order from Kurishop',
        ];

        try {
            $resp = SteadfastCourier::placeOrder($payload);

            if (isset($resp['status']) && $resp['status'] == 200 && isset($resp['consignment'])) {
                $consignment = $resp['consignment'];
                
                $order->update([
                    'shipping_provider'         => 'steadfast',
                    'steadfast_consignment_id'  => $consignment['consignment_id'],
                    'steadfast_tracking_code'   => $consignment['tracking_code'] ?? null,
                    'order_status'              => 4, // In Courier
                ]);
                
                Log::info('Steadfast order sent successfully', [
                    'order_id' => $order->id, 
                    'consignment_id' => $consignment['consignment_id'],
                    'tracking_code' => $consignment['tracking_code'] ?? null
                ]);

                // Schedule auto-pickup request in 2 minutes (allow approval)
                \App\Jobs\RequestSteadfastPickup::dispatch($order->id)->delay(now()->addMinutes(2));
            } else {
                Log::warning('Steadfast order creation failed', ['order_id' => $order->id, 'response' => $resp]);
            }
        } catch (\Exception $e) {
            Log::error('Steadfast exception', ['order_id' => $order->id, 'error' => $e->getMessage()]);
        }
    }
}
