<?php

namespace App\Http\Controllers\Admin\Page;

use App\Http\Controllers\Controller;
use App\Models\HomepageContent;
use Illuminate\Http\Request;

class MenuManagerController extends Controller
{
    /**
     * Display the menu management page.
     */
    public function index()
    {
        $config = HomepageContent::find('publicPageSettings');
        $menus = [];
        if ($config) {
            $menus = json_decode($config->content_value, true)['menus'] ?? [];
        }

        return view('admin.pages.menu-manager', compact('menus'));
    }

    /**
     * Store the updated menu settings.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'menus' => 'present|array',
            'menus.*.id' => 'required|string',
            'menus.*.name' => 'required|string',
            'menus.*.path' => 'required|string',
            'menus.*.icon' => 'required|string',
            'menus.*.visible' => 'nullable|string', // Checkboxes send 'true' or nothing
        ]);

        $menuData = [];
        foreach ($validated['menus'] as $menu) {
            $menuData[] = [
                'id' => $menu['id'],
                'name' => $menu['name'],
                'path' => $menu['path'],
                'icon' => $menu['icon'],
                'visible' => isset($menu['visible']), // Convert to boolean
            ];
        }

        HomepageContent::updateOrInsert(
            ['key_name' => 'publicPageSettings'],
            ['content_value' => json_encode(['menus' => $menuData])]
        );

        return redirect()->back()->with('success', 'Pengaturan menu berhasil disimpan.');
    }
}