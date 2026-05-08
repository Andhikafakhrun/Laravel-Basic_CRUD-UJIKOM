<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::when($search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);

        // Generate slug
        $slug = Str::slug($request->name);

// Cegah slug duplicate
        $counter = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = Str::slug($request->name) . '-' . $counter;
            $counter++;
        }

        $category = Category::create([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'create_category',
            'model_type' => Category::class,
            'model_id' => $category->id,
            'details' => ['name' => $request->name],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        $categories = Category::all();
        return view('categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $id
        ]);

        $category = Category::findOrFail($id);

        // Generate slug baru
        $slug = Str::slug($request->name);
        $counter = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = Str::slug($request->name) . '-' . $counter;
            $counter++;
        }

        $oldName = $category->name;
        $category->update([
            'name' => $request->name,
            'slug' => $slug,
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'update_category',
            'model_type' => Category::class,
            'model_id' => $category->id,
            'details' => ['old_name' => $oldName, 'new_name' => $request->name],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();

        Activity::create([
            'user_id' => Auth::id(),
            'action' => 'delete_category',
            'model_type' => Category::class,
            'model_id' => $category->id,
            'details' => ['name' => $name],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil dihapus');
    }






}

