<?php

namespace App\Http\Controllers\Admin\Utility;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\HomepageContent;
use App\Models\Barang;

class LabelGeneratorController extends Controller
{
    /**
     * Display the label generator page and handle generation.
     */
    public function index(Request $request)
    {
        $search = $request->input('search_barang');

        $barangPublik = Barang::where('is_public', true)
            ->when($search, function ($query, $search) {
                return $query->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('kode_barang', 'like', "%{$search}%");
            })
            ->select('id', 'nama_barang', 'tanggal_perolehan', 'tahun_perolehan', 'kode_barang', 'volume')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $labels = [];
        $logoUrl = null;
        $old_input = $request->except(['items', '_token']);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'kode1' => 'required|string',
                'items' => 'required|array|min:1',
                'items.*.nama_barang' => 'required|string',
                'items.*.kode_tengah' => 'required|string',
                'items.*.kode_tahun' => 'required|string',
                'items.*.nomor_urut1' => 'required|string',
                'items.*.nomor_mulai' => 'required|integer|min:1',
                'items.*.jumlah' => 'required|integer|min:1',
                'items.*.qr_data' => 'nullable|string',
            ]);

            $logoDesaConfig = HomepageContent::find('logo_desa');
            $logoData = $logoDesaConfig ? json_decode($logoDesaConfig->content_value, true) : null;
            if ($logoData && isset($logoData['url'])) {
                 $logoUrl = asset('storage/' . $logoData['url']);
            }
            
            foreach($validated['items'] as $item) {
                 for ($i = 0; $i < $item['jumlah']; $i++) {
                    $nomorUrutSaatIni = $item['nomor_mulai'] + $i;
                    $nomorUrutPadded = str_pad($nomorUrutSaatIni, 5, '0', STR_PAD_LEFT);
                    
                    $kodeAtas = "{$validated['kode1']} {$item['kode_tengah']} {$item['kode_tahun']}";
                    $kodeBawah = "{$item['nomor_urut1']}.{$nomorUrutPadded}";

                    $qrText = $item['qr_data'] ?? "Kode: {$kodeBawah}";
                    
                    $svg = QrCode::format('svg')->size(80)->generate($qrText);
                    $qrCode = base64_encode($svg);

                    $labels[] = [
                        'kodeAtas' => $kodeAtas,
                        'kodeBawah' => $kodeBawah,
                        'qrCode' => $qrCode,
                        'namaBarang' => $item['nama_barang'],
                    ];
                }
            }
        }

        return view('admin.utility.label-generator', [
            'barangPublik' => $barangPublik,
            'logoUrl' => $logoUrl,
            'labels' => $labels,
            'old_input' => $old_input
        ]);
    }
}