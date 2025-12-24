<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VacancyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class VacancyCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vacancycategories = VacancyCategory::paginate(10);
        return view("admin.vacancy-categories.index", [
            "vacancycategories" => $vacancycategories
        ]);
    }

    public function indexJson()
    {
        $vacancycategories = VacancyCategory::all();
        // Log::info($vacancycategories->toArray());
        return response()->json($vacancycategories);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.vacancy-categories.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name'    => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'name_en' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'name_jp' => ['required', 'string', 'min:1', 'max:255', 'regex:/^[^\p{Cyrillic}]+$/u'],
            'description'    => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:500'],
            'description_en' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:500'],
            'description_jp' => ['required', 'string', 'min:1', 'max:500', 'regex:/^[^\p{Cyrillic}]+$/u'],
        ], [
            'name.required' => 'Uzbek category name field cannot be empty',
            'name.min' => 'Uzbek category name must be at least 3 characters long',
            'name.regex' => 'Uzbek category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'name_en.required' => 'English category name field cannot be empty',
            'name_en.min' => 'English category name must be at least 3 characters long',
            'name_en.regex' => 'English category name must contain only Latin letters and/or the characters , -',
            'name_jp.required' => 'Japanese category name field cannot be empty',
            'name_jp.regex' => 'Japanese category name must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
            'description.required' => 'Uzbek description field cannot be empty',
            'description.min' => 'Uzbek description must be at least 3 characters long',
            'description.regex' => 'Uzbek description must contain only Latin letters and/or the characters , - ʻ ʼ',
            'description_en.required' => 'English description field cannot be empty',
            'description_en.min' => 'English description must be at least 3 characters long',
            'description_en.regex' => 'English description must contain only Latin letters and/or the characters , -',
            'description_jp.required' => 'Japanese description field cannot be empty',
            'description_jp.regex' => 'Japanese description must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
        ]);

        $validated['slug'] = Str::slug($validated['name_en']);
        Log::info('VacancyCategory store data:', [
            'name_en' => $validated['name_en'],
            'slug'    => $validated['slug']
        ]);
        VacancyCategory::create($validated);

        // 5. Redirect + success message
        return redirect()->route('admin.vacancy-categories.index')
            ->with('success', 'Vacancy category created successfully.');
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
        $category = \App\Models\VacancyCategory::findOrFail($id);

        return view('admin.vacancy-categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Category topish
        $category = VacancyCategory::findOrFail($id);

        // 2. Validation
        $validated = $request->validate([
            'name'    => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'name_en' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'name_jp' => ['required', 'string', 'min:1', 'max:255', 'regex:/^[^\p{Cyrillic}]+$/u'],
            'description'    => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:500'],
            'description_en' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:500'],
            'description_jp' => ['required', 'string', 'min:1', 'max:500', 'regex:/^[^\p{Cyrillic}]+$/u'],
        ], [
            'name.required' => 'Uzbek category name field cannot be empty',
            'name.min' => 'Uzbek category name must be at least 3 characters long',
            'name.regex' => 'Uzbek category name must contain only Latin letters and/or the characters , - ʻ ʼ',
            'name_en.required' => 'English category name field cannot be empty',
            'name_en.min' => 'English category name must be at least 3 characters long',
            'name_en.regex' => 'English category name must contain only Latin letters and/or the characters , -',
            'name_jp.required' => 'Japanese category name field cannot be empty',
            'name_jp.regex' => 'Japanese category name must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
            'description.required' => 'Uzbek description field cannot be empty',
            'description.min' => 'Uzbek description must be at least 3 characters long',
            'description.regex' => 'Uzbek description must contain only Latin letters and/or the characters , - ʻ ʼ',
            'description_en.required' => 'English description field cannot be empty',
            'description_en.min' => 'English description must be at least 3 characters long',
            'description_en.regex' => 'English description must contain only Latin letters and/or the characters , -',
            'description_jp.required' => 'Japanese description field cannot be empty',
            'description_jp.regex' => 'Japanese description must contain only Hiragana, Katakana, Kanji, or Latin letters and the characters 、ー',
        ]);

        // 3. Slug yangilash
        $validated['slug'] = Str::slug($validated['name_en']);

        // 4. Logga chiqarish
        Log::info('VacancyCategory update data:', [
            'name_en' => $validated['name_en'],
            'slug'    => $validated['slug']
        ]);

        // 5. Ma'lumotlarni yangilash
        $category->update($validated);

        // 6. Redirect + success message
        return redirect()->route('admin.vacancy-categories.index')
            ->with('success', 'Vacancy category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = VacancyCategory::findOrFail($id);

        // O‘chirish
        $category->delete();

        // Redirect bilan success xabar
        return redirect()->route('admin.vacancy-categories.index')
            ->with('success', 'Vacancy category deleted successfully.');
    }
}
