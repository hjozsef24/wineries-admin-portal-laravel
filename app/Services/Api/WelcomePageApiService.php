<?php

namespace App\Services\Api;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WelcomePageApiService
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
     * @return string|null
     */
    public function getWelcomePage(int $cacheSeconds = 600): ?string
    {
        $cacheKey = 'wp_welcome_page';

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->jwtToken,
            ])
                ->timeout(5)
                ->retry(2, 100)
                ->get($this->baseUrl . '/v1/welcome-page/');

            if ($response->successful()) {
                $data = $response->json()['data'] ?? null;

                if ($data) {
                    Cache::put($cacheKey, $data, $cacheSeconds);
                }

                return $data;
            }

            Log::warning('WP API error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('WP API exception: ' . $e->getMessage());
        }

        return null;
    }
}
