<?php

namespace App\Http\Controllers;

use App\Models\HomepageContent;
use App\Models\Barang;
use App\Models\Pengumuman;
use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function index()
    {
        // Menu Data
        $menuConfig = HomepageContent::find('publicPageSettings');
        $publicMenus = [];
        if ($menuConfig && !empty($menuConfig->content_value)) {
            $decodedMenus = json_decode($menuConfig->content_value, true);
            $publicMenus = array_filter($decodedMenus['menus'] ?? [], function($menu) {
                return $menu['visible'] === true;
            });
        }
        
        // Hero Section Data
        $heroConfig = HomepageContent::find('heroSectionConfig');
        $heroData = $heroConfig ? json_decode($heroConfig->content_value, true) : [];

        // Summary Statistics Data
        $publicBarangQuery = Barang::where('is_public', true);
        
        $totalBarangPublik = $publicBarangQuery->count();
        $totalNilaiAset = $publicBarangQuery->sum('nilai_perolehan');
        $tahunTerakhir = $publicBarangQuery->max('tahun_perolehan');
        $totalAsetTahunTerakhir = $tahunTerakhir ? $publicBarangQuery->clone()->where('tahun_perolehan', $tahunTerakhir)->count() : 0;

        $rawStats = [
            'total_barang_publik' => number_format($totalBarangPublik),
            'total_nilai_aset' => 'Rp' . number_format($totalNilaiAset / 1000000, 1) . 'M',
            'aset_tahun_terakhir' => number_format($totalAsetTahunTerakhir),
        ];

        $assetSummaryConfig = HomepageContent::find('assetSummarySettings');
        $customAssetSummarySettings = $assetSummaryConfig ? json_decode($assetSummaryConfig->content_value, true) : [];

        // Ensure settings are ordered by 'order' key
        if(is_array($customAssetSummarySettings)) {
            usort($customAssetSummarySettings, function ($a, $b) {
                return ($a['order'] ?? 99) <=> ($b['order'] ?? 99);
            });
        }

        $processedStats = [];
        foreach ($customAssetSummarySettings as $setting) {
            if (($setting['visible'] ?? false) && isset($rawStats[$setting['id']])) {
                $processedStats[] = [
                    'label' => $setting['label'],
                    'value' => $rawStats[$setting['id']],
                ];
            }
        }

        // Latest Barang Publik (8 items)
        $latestBarang = Barang::where('is_public', true)->latest()->take(8)->get();

        // Latest Pengumuman (4 items)
        $latestPengumuman = Pengumuman::latest()->take(4)->get();

        // Village Officials (sorted)
        $officials = VillageOfficial::orderBy('sort_order', 'asc')->get();

        return view('public.index', compact(
            'publicMenus',
            'heroData',
            'processedStats',
            'latestBarang',
            'latestPengumuman',
            'officials'
        ));
    }
}
