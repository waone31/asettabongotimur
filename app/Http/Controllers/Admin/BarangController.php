<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $schema = $this->getFormSchema();
        $search = $request->input('search');
        $barangs = Barang::when($search, function ($query, $search) {
            return $query->where('nama_aset', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10);
        return view('admin.barang.index', compact('barangs', 'schema'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schema = $this->getFormSchema();
        $barang = new Barang();
        return view('admin.barang.create', compact('schema', 'barang'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateBarang($request);

        if ($request->hasFile('foto_asset')) {
            $validated['foto_asset'] = $request->file('foto_asset')->store('barang_photos', 'public');
        }

        $validated['created_by'] = auth()->id();
        $validated['uuid'] = Str::uuid();

        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        return response()->json($barang);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        $schema = $this->getFormSchema();
        return view('admin.barang.edit', compact('barang', 'schema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $this->validateBarang($request, $barang);

        if ($request->hasFile('foto_asset')) {
            if ($barang->foto_asset) {
                Storage::disk('public')->delete($barang->foto_asset);
            }
            $validated['foto_asset'] = $request->file('foto_asset')->store('barang_photos', 'public');
        }

        $barang->update($validated);
        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        if ($barang->foto_asset) {
            Storage::disk('public')->delete($barang->foto_asset);
        }
        $barang->delete();
        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * Destroy multiple barangs.
     */
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada barang yang dipilih.');
        }

        $barangs = Barang::whereIn('id', $ids)->get();
        foreach ($barangs as $barang) {
            if ($barang->foto_asset) {
                Storage::disk('public')->delete($barang->foto_asset);
            }
            $barang->delete();
        }

        return redirect()->back()->with('success', count($ids) . ' barang berhasil dihapus.');
    }

    private function getFormSchema()
    {
        $path = database_path('schemas/form-schema.json');
        if (!file_exists($path)) {
            abort(500, 'Schema file not found.');
        }
        $json = file_get_contents($path);
        return json_decode($json, true);
    }

    private function validateBarang(Request $request, ?Barang $barang = null)
    {
        $schema = $this->getFormSchema();
        $rules = [];

        // Generate rules for base fields
        foreach ($schema['fields'] as $field) {
            if (!empty($field['required'])) {
                $rule = 'required';
                // Add more specific rules based on type
                if ($field['type'] === 'number') {
                    $rule .= '|numeric';
                } elseif ($field['type'] === 'currency') {
                    $rule .= '|numeric';
                } else {
                    $rule .= '|string';
                }
                $rules[$field['key']] = $rule;
            } else {
                $rules[$field['key']] = 'nullable';
            }
        }
        
        // Generate rules for conditional fields
        $jenisAset = $request->input('jenis_aset');
        if ($jenisAset && isset($schema['conditional_fields'][$jenisAset])) {
            foreach ($schema['conditional_fields'][$jenisAset] as $field) {
                if (!empty($field['required'])) {
                     $rule = 'required';
                    if ($field['type'] === 'number') {
                        $rule .= '|numeric';
                    }
                    $rules[$field['key']] = $rule;
                } else {
                     $rules[$field['key']] = 'nullable';
                }
            }
        }
        
        $rules['foto_asset'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048';

        return $request->validate($rules);
    }
}

