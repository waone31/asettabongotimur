<?php

namespace App\Http\Controllers\Admin\Page;

use App\Http\Controllers\Controller;
use App\Services\HomepageService;
use App\Models\VillageOfficial;

class HomepageManagerController extends Controller
{
    /**
     * @var \App\Services\HomepageService
     */
    protected $homepageService;

    public function __construct(HomepageService $homepageService)
    {
        $this->homepageService = $homepageService;
    }

    /**
     * Display the homepage management page.
     */
    public function index()
    {
        $settings = $this->homepageService->getHomepageSettingsForAdmin();
        $officials = VillageOfficial::orderBy('sort_order', 'asc')->get();

        return view('admin.pages.homepage-manager', array_merge($settings, ['officials' => $officials]));
    }
}

