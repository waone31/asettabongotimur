<?php

namespace App\Http\Controllers\Admin\Page;

use App\Http\Controllers\Controller;
use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class VillageOfficialController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $path = $request->file('image')->store('officials', 'public');
        
        $maxOrder = VillageOfficial::max('sort_order') ?? 0;

        VillageOfficial::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'image_url' => $path,
            'sort_order' => $maxOrder + 1,
        ]);

        return response()->json(['success' => true, 'message' => 'Aparat desa berhasil ditambahkan.']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VillageOfficial $villageOfficial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $validated['name'],
            'position' => $validated['position'],
        ];

        try {
            if ($request->hasFile('image')) {
                if ($villageOfficial->image_url) {
                    Storage::disk('public')->delete($villageOfficial->image_url);
                }
                $path = $request->file('image')->store('officials', 'public');
                $data['image_url'] = $path;
            }
    
            $villageOfficial->update($data);

            return response()->json(['success' => true, 'message' => 'Data aparat desa berhasil diperbarui.']);

        } catch (\Exception $e) {
            Log::error('Error updating official: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui data.'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VillageOfficial $villageOfficial)
    {
        if ($villageOfficial->image_url) {
            Storage::disk('public')->delete($villageOfficial->image_url);
        }
        $villageOfficial->delete();

        return redirect()->back()->with('success', 'Aparat desa berhasil dihapus.');
    }

    /**
     * Reorder the officials.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer',
        ]);

        foreach ($request->order as $index => $id) {
            VillageOfficial::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
