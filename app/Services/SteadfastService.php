<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SteadfastService
{
    protected string $base;
    protected array $headers;

    public function __construct()
    {
        $this->base = rtrim(config('services.steadfast.base'), '/');

        $this->headers = [
            'Api-Key'     => config('services.steadfast.api_key'),
            'Secret-Key'  => config('services.steadfast.secret_key'),
            'Content-Type'=> 'application/json',
            'Accept'      => 'application/json',
        ];
    }

    /**
     * Create consignment in Steadfast
     */
    public function createConsignment(array $payload): ?array
    {
        try {
            $response = Http::withHeaders($this->headers)
                ->post($this->base.'/create_consignment', $payload);

            Log::info('Steadfast create_consignment', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            Log::error('Steadfast createConsignment exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get consignment status by invoice
     */
    public function getStatusByInvoice(string $invoice): ?array
    {
        try {
            $response = Http::withHeaders($this->headers)
                ->get($this->base.'/status_by_invoice/'.urlencode($invoice));

            Log::info('Steadfast status_by_invoice', ['invoice' => $invoice, 'status' => $response->status()]);

            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            Log::error('Steadfast getStatusByInvoice exception', ['message' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Request pickup from Steadfast
     */
    public function requestPickup(string $consignmentId): ?array
    {
        try {
            $response = Http::withHeaders($this->headers)
                ->post($this->base.'/request_pickup', [
                    'consignment_id' => $consignmentId,
                ]);

            Log::info('Steadfast request_pickup', [
                'consignment_id' => $consignmentId,
                'status'         => $response->status(),
            ]);

            return $response->successful() ? $response->json() : null;
        } catch (\Exception $e) {
            Log::error('Steadfast requestPickup exception', ['message' => $e->getMessage()]);
            return null;
        }
    }
}
