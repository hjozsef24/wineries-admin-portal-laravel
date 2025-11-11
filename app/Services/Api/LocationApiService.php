<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LocationApiService
{
    protected string $baseUrl;
    protected string $jwtToken;

    public function __construct()
    {
        $this->baseUrl = config('services.wp.base_api_url');
        $this->jwtToken = config('services.wp.jwt');
    }

    /**
     * Get WP Welcome Page content from REST API
     *
     * @param int $cacheSeconds
     * @return array|null
     */
    public function getWineCountries(int $cacheSeconds = 600): ?array
    {
        return Cache::remember('wp_wine_countries', $cacheSeconds, function () {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->jwtToken,
                ])
                    ->timeout(5)
                    ->retry(2, 100)
                    ->get($this->baseUrl . '/v1/wine-countries/');

                if ($response->successful()) {
                    return $response->json()['data'] ?? null;
                }

                Log::warning('WP API error: ' . $response->body());
            } catch (\Exception $e) {
                Log::error('WP API exception: ' . $e->getMessage());
            }

            return null;
        });
    }
}
