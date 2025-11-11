<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WinesApiService
{
    protected string $baseUrl;
    protected string $jwtToken;

    public function __construct()
    {
        $this->baseUrl = config('services.wp.base_api_url');
        $this->jwtToken = config('services.wp.jwt');
    }

    /**
     * Get WP wines from REST API, formatted for checkbox-list
     *
     * @param int $cacheSeconds
     * @return array
     */
    public function getWines(int $cacheSeconds = 600): array
    {
        return Cache::remember('wp_wines', $cacheSeconds, function () {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->jwtToken,
                ])
                    ->timeout(5)
                    ->retry(2, 100)
                    ->get($this->baseUrl . '/v1/wines/');

                if ($response->successful()) {
                    $data = $response->json()['data'] ?? [];

                    $result = [];
                    foreach ($data as $category => $wines) {
                        $result[$category] = array_map(function ($wine) {
                            return [
                                'value' => $wine['post_id'] ?? '',
                                'name'  => $wine['title'] ?? '',
                            ];
                        }, $wines);
                    }

                    return $result;
                }

                Log::warning('WP API error: ' . $response->body());
            } catch (\Exception $e) {
                Log::error('WP API exception: ' . $e->getMessage());
            }

            return [];
        });
    }
}
