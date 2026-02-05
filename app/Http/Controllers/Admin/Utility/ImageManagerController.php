<?php

namespace App\Http\Controllers\Admin\Utility;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageManagerController extends Controller
{
    /**
     * Display the image manager index.
     */
    public function index()
    {
        $allFiles = Storage::disk('public')->allFiles('/');
        
        $images = array_filter($allFiles, function($file) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            return in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']);
        });

        // Paginate manually
        $images = collect($images)->sortDesc();

        return view('admin.utility.image-manager', ['images' => $images]);
    }

    /**
     * Handle file uploads.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
        ]);

        $count = 0;
        if($request->hasfile('images'))
        {
            foreach($request->file('images') as $file)
            {
                // Use a generic 'uploads' directory or create one based on date
                $path = $file->store('uploads', 'public');
                if($path) $count++;
            }
        }

        return redirect()->route('admin.utility.imageManager.index')->with('success', $count . ' gambar berhasil diunggah.');
    }

    /**
     * Delete one or more files.
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'paths' => 'required|array|min:1',
        ]);

        $paths = $request->input('paths');
        $count = 0;

        foreach ($paths as $path) {
            // Basic security check to prevent directory traversal
            if (Str::contains($path, '..')) {
                continue;
            }
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
                $count++;
            }
        }

        if ($count > 0) {
            return redirect()->route('admin.utility.imageManager.index')->with('success', $count . ' gambar berhasil dihapus.');
        }

        return redirect()->route('admin.utility.imageManager.index')->with('error', 'Tidak ada gambar yang dihapus.');
    }
}