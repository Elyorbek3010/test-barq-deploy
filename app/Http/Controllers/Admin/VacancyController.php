<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vacancies = Vacancy::orderBy('status') // Active birinchi, Inactive keyin
            ->orderBy('created_at', 'desc') // har bir status ichida eng yangi birinchi
            ->paginate(10);
        return view("admin.vacancies.index", [
            'vacancies' => $vacancies
        ]);
    }

    public function indexJson()
    {
        $vacancies = Vacancy::orderBy('status')
            ->orderBy('created_at', 'desc')
            ->get();
        return response()->json($vacancies);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.vacancies.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->merge([
            'internship' => $request->has('internship') ? true : false
        ]);

        $request->validate([
            'title' => [
                'required',
                'string',
                'regex:/^[^\p{Cyrillic}]+$/u',
                'min:3',
                'max:255',
            ],
            'title_en' => [
                'required',
                'string',
                'regex:/^[^\p{Cyrillic}]+$/u',
                'min:3',
                'max:255',
            ],
            'title_jp' => [
                'required',
                'string',
                'regex:/^[^\p{Cyrillic}]+$/u',
                'min:1',
                'max:255',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:vacancy_categories,id',
            ],

            'description' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Uzbek description cannot be empty');
                }
            }],
            'description_en' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('English description cannot be empty');
                }
            }],
            'description_jp' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Japanese description cannot be empty');
                }
            }],

            'currency' => [
                'required',
                'string',
                'in:UZS,USD,JPY',
            ],

            'min_salary' => [
                'required',
                'integer',
                'min:0',
            ],

            'max_salary' => [
                'required',
                'integer',
                'gte:min_salary',
            ],

            'experience' => [
                'required',
                'string',
                'in:No experience,1-3 years,3-6 years,More than 6 years,Doesnt matter',
            ],

            'education' => [
                'required',
                'string',
                'in:Not required,Secondary,Higher',
            ],

            'type_employment' => [
                'required',
                'string',
                'in:Full,Part-time,Project',
            ],

            'format_employment' => [
                'required',
                'string',
                'in:Employers location,Remote,Hybrid,Travel',
            ],

            'location' => [
                'required',
                'string',
                'in:Andijan,Bukhara,Fergana,Jizzakh,Karakalpakstan,Kashkadarya,Khorezm,Navoi,Namangan,Samarkand,Sirdarya,Surkhandarya,Tashkent,Tashkent City,Remote,Other',
            ],

            'internship' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Uzbek title is required',
            'title.min' => 'Uzbek title must be at least 3 characters',
            'title.regex' => 'Uzbek title contains invalid characters',

            'title_en.required' => 'English title is required',
            'title_en.min' => 'English title must be at least 3 characters',
            'title_en.regex' => 'English title contains invalid characters',

            'title_jp.required' => 'Japanese title is required',
            'title_jp.regex' => 'Japanese title contains invalid characters',

            'description.required' => 'Uzbek description cannot be empty',
            'description_en.required' => 'English description cannot be empty',
            'description_jp.required' => 'Japanese description cannot be empty',

            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'Selected category does not exist',

            'min_salary.required' => 'Minimum salary is required.',
            'min_salary.integer'  => 'Minimum salary must be a valid number.',
            'min_salary.min'      => 'Minimum salary cannot be less than 0.',

            'max_salary.required' => 'Maximum salary is required.',
            'max_salary.integer'  => 'Maximum salary must be a valid number.',
            'max_salary.gte'      => 'Maximum salary must be greater than or equal to the minimum salary.',

        ]);

        Log::info('Vacancy store debug', [
            'title'            => $request->title,
            'title_en'         => $request->title_en,
            'title_jp'         => $request->title_jp,

            'description'      => $request->description,
            'description_en'   => $request->description_en,
            'description_jp'   => $request->description_jp,

            'category_id'      => $request->category_id,
            'currency'         => $request->currency,

            'min_salary'       => $request->min_salary,
            'max_salary'       => $request->max_salary,

            'experience'       => $request->experience,
            'education'        => $request->education,
            'type'             => $request->type_employment,
            'format'           => $request->format_employment,

            'location'         => $request->location,

            'internship'       => $request->has('internship'),
        ]);
        Log::info('Before R2 save', ['internship' => $request->internship]);

        $now = now()->format('YmdHis');

        $slug = Str::slug($request->title . '-' . $now, '-');
        $slug1 = Str::slug($request->title_en . '-' . $now, '-');
        $slug2 = Str::slug($request->title_jp . '-' . $now, '-');
        $filename = $slug . '.md';
        $filename1 = $slug1 . '.md';
        $filename2 = $slug2 . '.md';
        $r2_path = "barq/vacancies/{$filename}";
        $r2_path1 = "barq/vacancies/{$filename1}";
        $r2_path2 = "barq/vacancies/{$filename2}";

        Log::info('Before R2 save', $request->all());

        try {
            Storage::disk('r2_admin')->put($r2_path, $request->description);
            Storage::disk('r2_admin')->put($r2_path1, $request->description_en);
            Storage::disk('r2_admin')->put($r2_path2, $request->description_jp);
            Log::info('R2 save success', [
                'path_uz' => $r2_path,
                'path_en' => $r2_path1,
                'path_jp' => $r2_path2
            ]);
        } catch (\Exception $e) {
            Log::error('R2 save failed', ['msg' => $e->getMessage()]);
            return back()->with('error', 'Failed to save vacancy descriptions to storage. Check logs.');
        }

        try {
            $vacancy = Vacancy::create([
                'title' => $request->title,
                'title_en' => $request->title_en,
                'title_jp' => $request->title_jp,
                'slug' => $slug,
                'description' => $r2_path,
                'description_en' => $r2_path1,
                'description_jp' => $r2_path2,
                'currency' => $request->currency,
                'min_salary' => $request->min_salary,
                'max_salary' => $request->max_salary,
                'status' => $request->status ?? 'Active',
                'experience' => $request->experience,
                'education' => $request->education,
                'type_employment' => $request->type_employment,
                'format_employment' => $request->format_employment,
                'internship' => $request->boolean('internship'),
                'location' => $request->location,
                'category_id' => $request->category_id,
            ]);
            Log::info('Vacancy created', ['id' => $vacancy->id]);
        } catch (\Exception $e) {
            Log::error('Vacancy create failed', ['msg' => $e->getMessage()]);
        }
        return redirect()->route('admin.vacancy.index')->with('success', 'Vacancy created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vacancy = Vacancy::with('category')->findOrFail($id);

        return view('admin.vacancies.show', [
            'vacancy' => $vacancy
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vacancy $vacancy)
    {
        $description = Storage::disk('r2_admin')->exists($vacancy->description)
            ? Storage::disk('r2_admin')->get($vacancy->description)
            : '';

        $description_en = Storage::disk('r2_admin')->exists($vacancy->description_en)
            ? Storage::disk('r2_admin')->get($vacancy->description_en)
            : '';

        $description_jp = Storage::disk('r2_admin')->exists($vacancy->description_jp)
            ? Storage::disk('r2_admin')->get($vacancy->description_jp)
            : '';

        return view('admin.vacancies.edit', compact('vacancy', 'description', 'description_en', 'description_jp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacancy $vacancy)
    {
        // Checkbox boolean qilish
        $request->merge([
            'internship' => $request->has('internship') ? true : false
        ]);

        // Validation (store() bilan bir xil)
        $request->validate([
            'title' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'title_en' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:3', 'max:255'],
            'title_jp' => ['required', 'string', 'regex:/^[^\p{Cyrillic}]+$/u', 'min:1', 'max:255'],
            'description' => ['required', function ($attr, $val, $fail) {
                if (trim(strip_tags($val)) === '') $fail('Uzbek description cannot be empty');
            }],
            'description_en' => ['required', function ($attr, $val, $fail) {
                if (trim(strip_tags($val)) === '') $fail('English description cannot be empty');
            }],
            'description_jp' => ['required', function ($attr, $val, $fail) {
                if (trim(strip_tags($val)) === '') $fail('Japanese description cannot be empty');
            }],
            'currency' => ['required', 'string', 'in:UZS,USD,JPY'],
            'min_salary' => ['required', 'integer', 'min:0'],
            'max_salary' => ['required', 'integer', 'gte:min_salary'],
            'experience' => ['required', 'string', 'in:No experience,1-3 years,3-6 years,More than 6 years,Doesnt matter'],
            'education' => ['required', 'string', 'in:Not required,Secondary,Higher'],
            'type_employment' => ['required', 'string', 'in:Full,Part-time,Project'],
            'format_employment' => ['required', 'string', 'in:Employers location,Remote,Hybrid,Travel'],
            'location' => ['required', 'string', 'in:Andijan,Bukhara,Fergana,Jizzakh,Karakalpakstan,Kashkadarya,Khorezm,Navoi,Namangan,Samarkand,Sirdarya,Surkhandarya,Tashkent,Tashkent City,Remote,Other'],
            'internship' => ['nullable', 'boolean'],
            'category_id' => ['required', 'integer', 'exists:vacancy_categories,id'],
        ]);

        // Agar title o'zgargan bo'lsa slug yangilash
        if ($vacancy->title !== $request->title) {
            $now = now()->format('YmdHis');
            $vacancy->slug = Str::slug($request->title . '-' . $now, '-');
        }
        if ($vacancy->title_en !== $request->title_en) {
            $now = now()->format('YmdHis');
            $vacancy->slug_en = Str::slug($request->title_en . '-' . $now, '-');
        }
        if ($vacancy->title_jp !== $request->title_jp) {
            $now = now()->format('YmdHis');
            $vacancy->slug_jp = Str::slug($request->title_jp . '-' . $now, '-');
        }

        // .md fayllarni eski pathga yozish (fayl nomi o'zgarmaydi)
        try {
            Storage::disk('r2_admin')->put($vacancy->description, $request->description);
            Storage::disk('r2_admin')->put($vacancy->description_en, $request->description_en);
            Storage::disk('r2_admin')->put($vacancy->description_jp, $request->description_jp);
        } catch (\Exception $e) {
            Log::error('R2 save failed', ['msg' => $e->getMessage()]);
            return back()->with('error', 'Failed to save vacancy descriptions to storage. Check logs.');
        }

        // DB update
        $vacancy->update([
            'title' => $request->title,
            'title_en' => $request->title_en,
            'title_jp' => $request->title_jp,
            'currency' => $request->currency,
            'min_salary' => $request->min_salary,
            'max_salary' => $request->max_salary,
            'status' => $request->status ?? 'Active',
            'experience' => $request->experience,
            'education' => $request->education,
            'type_employment' => $request->type_employment,
            'format_employment' => $request->format_employment,
            'internship' => $request->boolean('internship'),
            'location' => $request->location,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('admin.vacancy.index')->with('success', 'Vacancy updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacancy $vacancy)
    {
        // try {
        //     Storage::disk('r2_admin')->delete($vacancy->body_path);
        // } catch (\Exception $e) {
        //     Log::error('Failed to delete vacancy body from R2', ['message' => $e->getMessage()]);
        // }

        $vacancy->delete();

        return redirect()->route('admin.vacancy.index')
            ->with('success', 'Vacancy deleted successfully.');
    }
}
