<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Fetch data for stat cards
        $totalBarang = Barang::count();
        $peminjamAktif = Peminjaman::where('status', 'Dipinjam')->count(); // Assuming 'Dipinjam' is a status
        $nilaiAset = Barang::sum('Nilai_Perolehan'); // This might need casting if the column is varchar
        $rusakBerat = Barang::where('kondisi', 'Rusak Berat')->count();

        return view('admin.dashboard', compact('totalBarang', 'peminjamAktif', 'nilaiAset', 'rusakBerat'));
    }
}