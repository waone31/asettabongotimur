<?php

namespace App\Services;

use App\Models\HomepageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageService
{
    /**
     * Get all settings required for the homepage management index page.
     *
     * @return array
     */
    public function getHomepageSettingsForAdmin(): array
    {
        $heroConfig = HomepageContent::find('heroSectionConfig');
        $misiConfig = HomepageContent::find('misi');
        $visiConfig = HomepageContent::find('visi');
        $identityConfig = HomepageContent::find('identitas_desa');
        $logoConfig = HomepageContent::find('logo_desa');
        $assetSummaryConfig = HomepageContent::find('assetSummarySettings');

        return [
            'heroData' => $heroConfig ? json_decode($heroConfig->content_value, true) : [],
            'misi' => $misiConfig ? $misiConfig->content_value : '',
            'visi' => $visiConfig ? $visiConfig->content_value : '',
            'identityData' => $identityConfig ? json_decode($identityConfig->content_value, true) : [],
            'logoData' => $logoConfig ? json_decode($logoConfig->content_value, true) : [],
            'assetSummarySettings' => $assetSummaryConfig 
                ? json_decode($assetSummaryConfig->content_value, true)
                : json_decode('[{"id":"total_barang_publik","label":"Total Barang Publik","visible":true,"order":1},{"id":"total_nilai_aset","label":"Total Nilai Aset","visible":true,"order":2},{"id":"aset_tahun_terakhir","label":"Aset Tahun Terakhir","visible":true,"order":3}]', true),
        ];
    }

    /**
     * Update the Hero Section settings.
     *
     * @param array $validatedData
     * @param \Illuminate\Http\UploadedFile|null $imageFile
     * @return void
     */
    public function updateHero(array $validatedData, $imageFile): void
    {
        $config = HomepageContent::find('heroSectionConfig');
        $currentData = $config ? json_decode($config->content_value, true) : [];

        if ($imageFile) {
            $path = $imageFile->store('homepage', 'public');
            if (isset($currentData['backgroundUrl']) && $currentData['backgroundUrl']) {
                Storage::disk('public')->delete($currentData['backgroundUrl']);
            }
            $currentData['backgroundUrl'] = $path;
        }

        $currentData['title'] = $validatedData['title'] ?? '';
        $currentData['welcomeText'] = $validatedData['welcomeText'] ?? '';
        $currentData['cta_text'] = $validatedData['cta_text'] ?? '';
        $currentData['cta_link'] = $validatedData['cta_link'] ?? '#';

        HomepageContent::updateOrInsert(
            ['key_name' => 'heroSectionConfig'],
            ['content_value' => json_encode($currentData)]
        );
    }

    /**
     * Update the Vision and Mission settings.
     *
     * @param array $validatedData
     * @return void
     */
    public function updateVisionMission(array $validatedData): void
    {
        HomepageContent::updateOrInsert(
            ['key_name' => 'misi'],
            ['content_value' => $validatedData['misi'] ?? '']
        );

        HomepageContent::updateOrInsert(
            ['key_name' => 'visi'],
            ['content_value' => $validatedData['visi'] ?? '']
        );
    }

    /**
     * Update the Village Identity settings.
     *
     * @param array $validatedData
     * @return void
     */
    public function updateIdentity(array $validatedData): void
    {
        $identityData = [
            'nama_desa' => $validatedData['nama_desa'] ?? '',
            'alamat' => $validatedData['alamat'] ?? '',
            'nama_kepala_desa' => $validatedData['nama_kepala_desa'] ?? '',
        ];

        HomepageContent::updateOrInsert(
            ['key_name' => 'identitas_desa'],
            ['content_value' => json_encode($identityData)]
        );
    }

    /**
     * Update the Village Logo settings.
     *
     * @param array $validatedData
     * @param \Illuminate\Http\UploadedFile|null $imageFile
     * @return void
     */
    public function updateLogo(array $validatedData, $imageFile): void
    {
        $config = HomepageContent::find('logo_desa');
        $currentData = $config ? json_decode($config->content_value, true) : [];

        if ($imageFile) {
            $path = $imageFile->store('homepage', 'public');
            if (isset($currentData['url']) && $currentData['url']) {
                Storage::disk('public')->delete($currentData['url']);
            }
            $currentData['url'] = $path;
        }

        $currentData['alt_text'] = $validatedData['alt_text'] ?? '';

        HomepageContent::updateOrInsert(
            ['key_name' => 'logo_desa'],
            ['content_value' => json_encode($currentData)]
        );
    }

    /**
     * Update the Asset Summary Settings.
     *
     * @param array $validatedData
     * @return void
     */
    public function updateAssetSummarySettings(array $validatedData): void
    {
        $processedItems = collect($validatedData['summary_items'])->map(function ($item) {
            $item['visible'] = (bool)($item['visible'] ?? false);
            return $item;
        })->toArray();

        usort($processedItems, function ($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        HomepageContent::updateOrInsert(
            ['key_name' => 'assetSummarySettings'],
            ['content_value' => json_encode($processedItems)]
        );
    }
}
