<?php

namespace App\Http\Controllers\Admin\Homepage;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIdentityRequest;
use App\Services\HomepageService;

class StoreIdentityController extends Controller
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
    public function __invoke(StoreIdentityRequest $request)
    {
        $this->homepageService->updateIdentity($request->validated());

        return redirect()->back()->with('success', 'Pengaturan Identitas Desa berhasil disimpan.');
    }
}