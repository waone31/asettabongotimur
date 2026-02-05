<?php

namespace App\Http\Controllers\Admin\Homepage;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisionMissionRequest;
use App\Services\HomepageService;

class StoreVisionMissionController extends Controller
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
    public function __invoke(StoreVisionMissionRequest $request)
    {
        $this->homepageService->updateVisionMission($request->validated());

        return redirect()->back()->with('success', 'Pengaturan Visi & Misi berhasil disimpan.');
    }
}