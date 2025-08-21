<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class KasirDashboard extends Controller
{
    //
    public function index()
    {
        $dropdowns = Category::whereIn('id', Product::pluck('fid_category'))
            ->get(['id', 'name']);
        $dropdowns->transform(function ($item) {
            return $item;
        });

        $query = Product::query();

        $query->where('stock', '>', 0)
            ->where(function ($q) {
                $q->where('expired_date', '>', now())
                    ->orWhereNull('expired_date');
            });

        if (request()->filled('search')) {
            $search = request('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if (request()->filled('category')) {
            $category = request('category');
            $query->where('fid_category', $category);
        }

        $products = $query->get();

        return view('kasir.dashboard', compact('products', 'dropdowns'));
    }
}
