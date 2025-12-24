<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NewsCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newscategories = NewsCategory::orderBy('order', 'asc')->paginate(10);
        return view("admin.news-categories.index", [
            "newscategories" => $newscategories
        ]);
    }

    public function indexJson()
    {
        $newscategories = NewsCategory::all();
        // Log::info($newscategories->toArray());
        return response()->json($newscategories);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.news-categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'    => ['required', 'string', 'regex:/^[A-Za-z\s\-,ʻʼ]+$/u', 'min:3', 'max:255'],
            'name_en' => ['required', 'string', 'regex:/^[A-Za-z\s\-,]+$/u', 'min:3', 'max:255'],
            'name_jp' => ['required', 'string', 'min:1', 'max:255', 'regex:/^[A-Za-z\p{Hiragana}\p{Katakana}\p{Han}\s、ー「」]+$/u'],
            'is_active' => 'nullable|boolean',
            'order'   => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Uzbek category name field cannot be empty',
            'name.min' => 'Uzbek category name must be at least 3 characters long',
            'name.regex' => 'Uzbek category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'name_en.required' => 'English category name field cannot be empty',
            'name_en.min' => 'English category name must be at least 3 characters long',
            'name_en.regex' => 'English category name must contain only Latin letters and/or the characters , -',
            'name_jp.required' => 'Japanese category name field cannot be empty',
            'name_jp.regex' => 'Japanese category name must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
            'order.integer' => 'Order must be a number',
        ]);

        // Checkbox tayyorlash
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Slug tayyorlash
        $validated['slug'] = Str::slug($validated['name_en']);

        // 3. Slug yaratish (agar kerak bo'lsa)
        $validated['slug'] = Str::slug($validated['name_en']);

        // 4. Ma'lumotlar bazaga yozish
        $category = \App\Models\NewsCategory::create($validated);

        // 5. Redirect + success message
        return redirect()->route('admin.news-categories.index')
            ->with('success', 'News category created successfully.');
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
        $category = \App\Models\NewsCategory::findOrFail($id);

        return view('admin.news-categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = \App\Models\NewsCategory::findOrFail($id);

        $validated = $request->validate([
            'name'    => ['required', 'string', 'regex:/^[A-Za-z\s\-,ʻʼ]+$/u', 'min:3', 'max:255'],
            'name_en' => ['required', 'string', 'regex:/^[A-Za-z\s\-,]+$/u', 'min:3', 'max:255'],

            'name_jp' => ['required', 'string', 'min:1', 'max:255', 'regex:/^[A-Za-z\p{Hiragana}\p{Katakana}\p{Han}\s、ー「」]+$/u'],
            'is_active' => 'nullable|boolean',
            'order'   => 'nullable|integer|min:1',
        ], [
            'name.required' => 'Uzbek category name field cannot be empty',
            'name.min' => 'Uzbek category name must be at least 3 characters long',
            'name.regex' => 'Uzbek category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'name_en.required' => 'English category name field cannot be empty',
            'name_en.min' => 'English category name must be at least 3 characters long',
            'name_en.regex' => 'English category name must contain only Latin letters and/or the characters , -',
            'name_jp.required' => 'Japanese category name field cannot be empty',
            'name_jp.regex' => 'Japanese category name must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
            'order.integer' => 'Order must be a number',
        ]);

        // Checkbox tayyorlash
        $validated['is_active'] = $request->has('is_active') ? 1 : 0;

        // Slug tayyorlash
        $validated['slug'] = Str::slug($validated['name_en']);

        $category->update($validated);

        return redirect()->route('admin.news-categories.index')
            ->with('success', 'News category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Kategoriyani topamiz, topilmasa 404 qaytaradi
        $category = NewsCategory::findOrFail($id);

        // O‘chirish
        $category->delete();

        // Redirect bilan success xabar
        return redirect()->route('admin.news-categories.index')
            ->with('success', 'News category deleted successfully.');
    }
}
