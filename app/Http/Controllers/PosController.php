<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products' => function($q) {
            $q->where('status', 'Active');
        }])->get();
        $products = Product::where('status', 'Active')->with('category')->get();
        return view('pos', compact('categories', 'products'));
    }

    public function getProducts(Request $request)
    {
        $query = Product::where('status', 'Active')->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        return response()->json($query->get());
    }
}
