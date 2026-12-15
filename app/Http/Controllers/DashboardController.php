<?php

namespace App\Http\Controllers;

use App\Models\Dessert;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDessert = Dessert::count();
        $totalKategori = Dessert::distinct('kategori')->count('kategori');
        $totalHarga = Dessert::sum('harga');

        return view('admin.dashboard', compact(
            'totalDessert',
            'totalKategori',
            'totalHarga'
        ));
    }
}
