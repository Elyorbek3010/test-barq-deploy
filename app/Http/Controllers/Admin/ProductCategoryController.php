<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productcategories = ProductCategory::paginate(10);
        return view("admin.product-categories.index", [
            "productcategories" => $productcategories
        ]);
    }

    public function indexJson()
    {
        $productcategories = ProductCategory::all();
        // Log::info($productcategories->toArray());
        return response()->json($productcategories);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create()
    {
        return view("admin.product-categories.create");
    }

    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'        => ['required', 'string', 'regex:/^[A-Za-z\s\-,ʻʼ]+$/u', 'min:3', 'max:255'],
            'description'     => ['nullable', 'string', 'min:5'],
            'description_en'  => ['nullable', 'string', 'min:5'],
            'description_jp'  => ['nullable', 'string', 'min:5'],
        ], [
            'name.required'      => 'Category name field cannot be empty',
            'name.min'           => 'Category name must be at least 3 characters long',
            'name.regex'         => 'Category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'description.min'    => 'Uzbek description must be at least 5 characters if provided',
            'description_en.min' => 'English description must be at least 5 characters if provided',
            'description_jp.min' => 'Japanese description must be at least 5 characters if provided',
        ]);

        // Slug tayyorlash
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

        // 4. Ma'lumotlar bazaga yozish
        $category = \App\Models\ProductCategory::create($validated);

        // 5. Redirect + success message
        return redirect()->route('admin.product-categories.index')
            ->with('success', 'Product category created successfully.');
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
        $category = \App\Models\ProductCategory::findOrFail($id);

        return view('admin.product-categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $category)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'        => ['required', 'string', 'regex:/^[A-Za-z\s\-,ʻʼ]+$/u', 'min:3', 'max:255'],
            'description'     => ['nullable', 'string', 'min:5'],
            'description_en'  => ['nullable', 'string', 'min:5'],
            'description_jp'  => ['nullable', 'string', 'min:5'],
        ], [
            'name.required'      => 'Category name field cannot be empty',
            'name.min'           => 'Category name must be at least 3 characters long',
            'name.regex'         => 'Category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'description.min'    => 'Uzbek description must be at least 5 characters if provided',
            'description_en.min' => 'English description must be at least 5 characters if provided',
            'description_jp.min' => 'Japanese description must be at least 5 characters if provided',
        ]);

        // 2. Slug yangilash (agar name_en o'zgargan bo'lsa)
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);

        // 3. Ma'lumotlar bazasini update qilish
        $category->update($validated);

        // 4. Redirect + success message
        return redirect()->route('admin.product-categories.index')
            ->with('success', 'Product category updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Kategoriyani topamiz, topilmasa 404 qaytaradi
        $category = ProductCategory::findOrFail($id);

        // O‘chirish
        $category->delete();

        // Redirect bilan success xabar
        return redirect()->route('admin.product-categories.index')
            ->with('success', 'Product category deleted successfully.');
    }
}
