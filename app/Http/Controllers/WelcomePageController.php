<?php

namespace App\Http\Controllers;

use App\Services\Api\WelcomePageApiService;

class WelcomePageController
{
    protected WelcomePageApiService $wpService;

    public function __construct(WelcomePageApiService $wpService)
    {
        $this->wpService = $wpService;
    }

    public function index()
    {
        $welcomeData = $this->wpService->getWelcomePage();
        return view('welcome.index', ['content' => $welcomeData]);
    }
}
