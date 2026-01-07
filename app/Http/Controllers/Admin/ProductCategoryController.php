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
        $productcategories = ProductCategory::orderBy('order', 'asc')->paginate(10);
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
            'name_en'     => ['required', 'string', 'regex:/^[A-Za-z\s\-,]+$/u', 'min:3', 'max:255'],
            'name_jp'     => ['required', 'string', 'min:1', 'max:255', 'regex:/^[A-Za-z\p{Hiragana}\p{Katakana}\p{Han}\s、ー「」]+$/u'],
            'description'     => ['nullable', 'string', 'min:5'],
            'description_en'  => ['nullable', 'string', 'min:5'],
            'description_jp'  => ['nullable', 'string', 'min:5'],
        ], [
            'name.required'      => 'Uzbek category name field cannot be empty',
            'name.min'           => 'Uzbek category name must be at least 3 characters long',
            'name.regex'         => 'Uzbek category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'name_en.required'   => 'English category name field cannot be empty',
            'name_en.min'        => 'English category name must be at least 3 characters long',
            'name_en.regex'      => 'English category name must contain only Latin letters and/or the characters , -',
            'name_jp.required'   => 'Japanese category name field cannot be empty',
            'name_jp.regex'      => 'Japanese category name must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
            'description.min'    => 'Uzbek description must be at least 5 characters if provided',
            'description_en.min' => 'English description must be at least 5 characters if provided',
            'description_jp.min' => 'Japanese description must be at least 5 characters if provided',
        ]);

        // Checkbox tayyorlash
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Slug tayyorlash
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name_en']);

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
