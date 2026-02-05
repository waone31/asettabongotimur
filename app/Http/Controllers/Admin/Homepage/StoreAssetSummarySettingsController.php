<?php

namespace App\Http\Controllers\Admin\Homepage;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssetSummarySettingsRequest;
use App\Services\HomepageService;

class StoreAssetSummarySettingsController extends Controller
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
    public function __invoke(StoreAssetSummarySettingsRequest $request)
    {
        $this->homepageService->updateAssetSummarySettings($request->validated());

        return redirect()->back()->with('success', 'Pengaturan Ringkasan Aset berhasil disimpan.');
    }
}