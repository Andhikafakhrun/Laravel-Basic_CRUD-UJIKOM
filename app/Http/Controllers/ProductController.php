<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $search = $request->search;

    $products = Product::when($search, function ($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })
        ->latest()
        ->paginate(5)
        ->withQueryString(); // penting biar search tidak hilang saat pagination

    return view('products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'sku'         => 'required|unique:products,sku',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'category_id' => 'required'
        ]);

        $product = Product::create($request->all());

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'create_product',
            'model_type' => Product::class,
            'model_id' => $product->id,
            'details' => ['name' => $request->name, 'sku' => $request->sku],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required',
            'sku'         => 'required|unique:products,sku,' . $id,
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'category_id' => 'required'
        ]);

        $product = Product::findOrFail($id);
        $oldName = $product->name;
        $product->update($request->all());

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'update_product',
            'model_type' => Product::class,
            'model_id' => $product->id,
            'details' => ['old_name' => $oldName, 'new_name' => $request->name],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('products.index')
                        ->with('success', 'Produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'delete_product',
            'model_type' => Product::class,
            'model_id' => $product->id,
            'details' => ['name' => $name],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus');
    }






}

