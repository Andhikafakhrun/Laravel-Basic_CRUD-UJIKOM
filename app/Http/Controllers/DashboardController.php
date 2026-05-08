<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalKategori = Category::count();
        $totalStock = Product::sum('stock');
        $stokMenipis = Product::with('category')
                    ->where('stock', '<=', 5)
                    ->get();

        $recentActivities = Activity::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalStock',
            'stokMenipis',
            'recentActivities'
        ));
    }
}
