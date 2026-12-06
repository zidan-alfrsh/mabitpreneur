<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    protected ?string $apiKey;
    protected string $baseUrl;
    protected string $headerName;
    protected ?string $defaultOriginId;

    public function __construct()
    {
        $this->apiKey = config('services.rajaongkir.key');
        $this->baseUrl = rtrim((string) config('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $this->headerName = (string) config('services.rajaongkir.header_name', 'key');
        $this->defaultOriginId = config('services.rajaongkir.origin_id');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    public function getDefaultOrigin(): ?string
    {
        return $this->defaultOriginId ? (string) $this->defaultOriginId : null;
    }

    public function getCost(?string $origin, string $destination, int $weightInGrams, string $courier): ?array
    {
        $originId = $origin ?: $this->getDefaultOrigin();

        if (! $this->isConfigured() || empty($originId)) {
            return null;
        }

        $weight = max(1, $weightInGrams);

        try {
            $response = Http::withHeaders([
                $this->headerName => $this->apiKey,
                'Accept' => 'application/json',
            ])
                ->timeout(8)
                ->asForm()
                ->post("{$this->baseUrl}/cost", [
                    'origin' => $originId,
                    'destination' => $destination,
                    'weight' => $weight,
                    'courier' => strtolower($courier),
                ]);

            if (! $response->successful()) {
                Log::warning('RajaOngkir getCost gagal', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Throwable $e) {
            Log::warning('RajaOngkir getCost exception: ' . $e->getMessage());

            return null;
        }
    }
}
