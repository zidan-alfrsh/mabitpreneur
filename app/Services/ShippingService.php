<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ShippingService
{
    /**
     * Daftar kota tujuan umum (ID sesuai standar kota RajaOngkir).
     */
    public function getCities(): array
    {
        return [
            ['id' => 79, 'name' => 'Kabupaten Bogor'],
            ['id' => 78, 'name' => 'Kota Bogor'],
            ['id' => 115, 'name' => 'Kota Depok'],
            ['id' => 151, 'name' => 'Kota Jakarta Barat'],
            ['id' => 152, 'name' => 'Kota Jakarta Pusat'],
            ['id' => 153, 'name' => 'Kota Jakarta Selatan'],
            ['id' => 154, 'name' => 'Kota Jakarta Timur'],
            ['id' => 155, 'name' => 'Kota Jakarta Utara'],
            ['id' => 456, 'name' => 'Kota Tangerang'],
            ['id' => 457, 'name' => 'Kota Tangerang Selatan'],
            ['id' => 55, 'name' => 'Kota Bekasi'],
            ['id' => 23, 'name' => 'Kota Bandung'],
        ];
    }

    /**
     * Hitung ongkos kirim berdasarkan kota asal, tujuan, berat (gram), dan kurir.
     */
    public function calculateCost(int $originCityId, int $destinationCityId, int $weightInGrams, string $courier): array
    {
        $weight = max(1, $weightInGrams);
        $courier = strtolower($courier);

        if ($courier === 'pickup') {
            return [
                [
                    'service' => 'Ambil di Kampus / Area Bina Tauhid',
                    'description' => 'Ambil langsung sesuai kesepakatan dengan penjual',
                    'cost' => 0,
                    'etd' => 'Hari ini',
                ],
            ];
        }

        $apiKey = config('services.rajaongkir.key') ?? env('RAJAONGKIR_API_KEY');
        $baseUrl = rtrim(config('services.rajaongkir.base_url') ?? env('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter'), '/');

        if (! empty($apiKey)) {
            try {
                $response = Http::withHeaders(['key' => $apiKey])
                    ->asForm()
                    ->timeout(8)
                    ->post("{$baseUrl}/cost", [
                        'origin' => $originCityId,
                        'destination' => $destinationCityId,
                        'weight' => $weight,
                        'courier' => $courier,
                    ]);

                if ($response->successful()) {
                    $costs = $response->json('rajaongkir.results.0.costs', []);
                    if (! empty($costs)) {
                        return collect($costs)->map(fn ($item) => [
                            'service' => $item['service'],
                            'description' => $item['description'],
                            'cost' => (int) ($item['cost'][0]['value'] ?? 0),
                            'etd' => str_replace(' HARI', '', strtoupper($item['cost'][0]['etd'] ?? '1-2')) . ' hari',
                        ])->all();
                    }
                }
            } catch (\Throwable $e) {
                // Lanjut ke tarif kalkulasi lokal jika API sedang tidak terjangkau
            }
        }

        // Kalkulasi tarif otomatis berdasarkan kelipatan kilogram & zona kota
        $kg = (int) ceil($weight / 1000);
        $isJabodetabek = in_array($destinationCityId, [78, 79, 115, 151, 152, 153, 154, 155, 456, 457, 55], true);
        $baseRate = $isJabodetabek ? 10000 : 14000;

        return match ($courier) {
            'jne' => [
                [
                    'service' => 'REG (Reguler)',
                    'description' => 'Layanan Reguler JNE',
                    'cost' => $baseRate * $kg,
                    'etd' => $isJabodetabek ? '1-2 hari' : '2-3 hari',
                ],
                [
                    'service' => 'YES (Yakin Esok Sampai)',
                    'description' => 'Pengiriman Kilat Besok Sampai',
                    'cost' => ($baseRate + 8000) * $kg,
                    'etd' => '1 hari',
                ],
            ],
            'pos' => [
                [
                    'service' => 'Pos Reguler',
                    'description' => 'Paket Kilat Khusus Pos Indonesia',
                    'cost' => max(8000, ($baseRate - 1000)) * $kg,
                    'etd' => '2-3 hari',
                ],
            ],
            'tiki' => [
                [
                    'service' => 'REG (Regular Service)',
                    'description' => 'Layanan Reguler TIKI',
                    'cost' => ($baseRate + 1000) * $kg,
                    'etd' => '1-2 hari',
                ],
            ],
            default => [],
        };
    }
}