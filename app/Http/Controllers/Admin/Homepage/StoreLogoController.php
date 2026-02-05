<?php

namespace App\Http\Controllers\Admin\Homepage;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLogoRequest;
use App\Services\HomepageService;

class StoreLogoController extends Controller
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
    public function __invoke(StoreLogoRequest $request)
    {
        $this->homepageService->updateLogo(
            $request->validated(),
            $request->file('logo_image')
        );

        return redirect()->back()->with('success', 'Pengaturan Logo Desa berhasil disimpan.');
    }
}