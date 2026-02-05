<?php

namespace App\Http\Controllers\Admin\Homepage;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroRequest;
use App\Services\HomepageService;

class StoreHeroController extends Controller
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
     * Handle the incoming request.
     */
    public function __invoke(StoreHeroRequest $request)
    {
        $this->homepageService->updateHero(
            $request->validated(),
            $request->file('background_image')
        );

        return redirect()->back()->with('success', 'Pengaturan Hero Section berhasil disimpan.');
    }
}