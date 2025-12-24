<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Kornslate\JapaneseTransliterator\Transliterator;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // public function __construct()
    // {
    //     $this->middleware('auth'); // bu to'g'ri
    // }

    public function index()
    {
        $news = News::paginate(10);
        return view("admin.news.index", [
            'news' => $news
        ]);
    }

    public function indexJson()
    {
        $news = News::all();
        return response()->json($news);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.news.create");
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        Log::info('Store method called');

        // 1. Validation
        Log::info('Validating request', $request->all());
        $request->validate([
            // Titles
            'title' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\-,ʻʼ’“”]+$/u',
                'min:3',
                'max:255',
            ],
            'title_en' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\-,]+$/u',
                'min:3',
                'max:255',
            ],
            'title_jp' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\p{Hiragana}\p{Katakana}\p{Han}\s、ー「」]+$/u',
                'min:1',
                'max:255',
            ],

            // Category
            'category_id' => [
                'required',
                'integer',
                'exists:news_categories,id',
            ],

            // Image (optional)
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120', // 5MB
            ],

            // Contents (Quill HTML)
            'body' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Uzbek content cannot be empty');
                }
            }],
            'body_en' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('English content cannot be empty');
                }
            }],
            'body_jp' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Japanese content cannot be empty');
                }
            }],
        ], [
            // Title UZ
            'title.required' => 'Uzbek title is required',
            'title.min' => 'Uzbek title must be at least 3 characters',
            'title.regex' => 'Uzbek title contains invalid characters',

            // Title EN
            'title_en.required' => 'English title is required',
            'title_en.min' => 'English title must be at least 3 characters',
            'title_en.regex' => 'English title may contain only Latin characters',

            // Title JP
            'title_jp.required' => 'Japanese title is required',
            'title_jp.regex' => 'Japanese title must contain valid Japanese characters',

            // Category
            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'Selected category does not exist',

            // Body
            'body.required' => 'Uzbek content cannot be empty',
            'body_en.required' => 'English content cannot be empty',
            'body_jp.required' => 'Japanese content cannot be empty',

            // Image
            'image.image' => 'Uploaded file must be an image',
            'image.mimes' => 'Image must be JPG, PNG or WebP',
            'image.max' => 'Image size must not exceed 5MB',
        ]);
        Log::info('Validation passed');

        // 2. Image upload to ImgBB
        $image_url = null;
        if ($request->hasFile('image')) {
            Log::info('Image uploaded: ' . $request->file('image')->getClientOriginalName());

            $image = $request->file('image');
            $image_data = base64_encode(file_get_contents($image->getRealPath()));

            $response = Http::asForm()->post('https://api.imgbb.com/1/upload', [
                'key' => env('IMGBB_API_KEY'),
                'image' => $image_data,
            ]);

            if ($response->successful()) {
                $image_url = $response['data']['url'];
                Log::info('Image uploaded successfully: ' . $image_url);
            } else {
                Log::error('ImgBB upload failed', ['response' => $response->body()]);
            }
        } else {
            Log::info('No image uploaded');
        }

        // 3. Save Markdown body to Cloudflare R2
        $slug = Str::slug($request->title);
        $slug1 = Str::slug($request->title_en);
        $slug2 = mb_substr($request->title_jp, 0, 50);
        $filename = $slug . '.md';
        $filename1 = $slug1 . '.md';
        $filename2 = $slug2 . '.md';
        $r2_path = "barq/news/{$filename}";
        $r2_path1 = "barq/news/{$filename1}";
        $r2_path2 = "barq/news/{$filename2}";

        try {
            Storage::disk('r2_admin')->put($r2_path, $request->body);
            Storage::disk('r2_admin')->put($r2_path1, $request->body_en);
            Storage::disk('r2_admin')->put($r2_path2, $request->body_jp);
            Log::info('Body saved to R2', ['path' => $r2_path]);
        } catch (\Exception $e) {
            Log::error('Failed to save body to R2', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to save news body to storage. Check logs.');
        }

        // 4. Create News record
        try {
            $news = News::create([
                'title' => $request->title,
                'title_en' => $request->title_en,
                'title_jp' => $request->title_jp,
                'slug' => $slug,
                'image_url' => $image_url,
                'body_path' => $r2_path,
                'body_path_en' => $r2_path1,
                'body_path_jp' => $r2_path2,
                'published_at' => now(),
            ]);
            Log::info('News record created', ['news_id' => $news->id]);
        } catch (\Exception $e) {
            Log::error('Failed to create news record', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to create news. Check logs.');
        }

        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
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
    public function edit(News $news)
    {
        $body = Storage::disk('r2_admin')->exists($news->body_path)
            ? Storage::disk('r2_admin')->get($news->body_path)
            : '';

        $body_en = Storage::disk('r2_admin')->exists($news->body_path_en)
            ? Storage::disk('r2_admin')->get($news->body_path_en)
            : '';

        $body_jp = Storage::disk('r2_admin')->exists($news->body_path_jp)
            ? Storage::disk('r2_admin')->get($news->body_path_jp)
            : '';

        return view('admin.news.edit', compact('news', 'body', 'body_en', 'body_jp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        Log::info('Update method called', ['news_id' => $id]);

        // 1. Validation
        $request->validate([
            'title' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\-,ʻʼ’“”]+$/u',
                'min:3',
                'max:255',
            ],
            'title_en' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\-,]+$/u',
                'min:3',
                'max:255',
            ],
            'title_jp' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\p{Hiragana}\p{Katakana}\p{Han}\s、ー「」]+$/u',
                'min:1',
                'max:255',
            ],
            'category_id' => ['required', 'integer', 'exists:news_categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'body' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') $fail('Uzbek content cannot be empty');
            }],
            'body_en' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') $fail('English content cannot be empty');
            }],
            'body_jp' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') $fail('Japanese content cannot be empty');
            }],
        ]);

        Log::info('Validation passed for update', ['news_id' => $id]);

        // 2. Find the news record
        $news = News::findOrFail($id);

        // 3. Image upload to ImgBB (if new image uploaded)
        $image_url = $news->image_url;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image_data = base64_encode(file_get_contents($image->getRealPath()));

            $response = Http::asForm()->post('https://api.imgbb.com/1/upload', [
                'key' => env('IMGBB_API_KEY'),
                'image' => $image_data,
            ]);

            if ($response->successful()) {
                $image_url = $response['data']['url'];
                Log::info('Image uploaded successfully during update: ' . $image_url);
            } else {
                Log::error('ImgBB upload failed during update', ['response' => $response->body()]);
            }
        }

        // 4. Update Markdown bodies in R2
        $slug = Str::slug($request->title);
        $slug1 = Str::slug($request->title_en);
        $slug2 = mb_substr($request->title_jp, 0, 50);

        $r2_path = "barq/news/{$slug}.md";
        $r2_path1 = "barq/news/{$slug1}.md";
        $r2_path2 = "barq/news/{$slug2}.md";

        try {
            Storage::disk('r2_admin')->put($r2_path, $request->body);
            Storage::disk('r2_admin')->put($r2_path1, $request->body_en);
            Storage::disk('r2_admin')->put($r2_path2, $request->body_jp);
            Log::info('Body updated in R2', ['news_id' => $id]);
        } catch (\Exception $e) {
            Log::error('Failed to update body in R2', ['message' => $e->getMessage(), 'news_id' => $id]);
            return back()->with('error', 'Failed to save news body to storage. Check logs.');
        }

        // 5. Update news record
        try {
            $news->update([
                'title' => $request->title,
                'title_en' => $request->title_en,
                'title_jp' => $request->title_jp,
                'slug' => $slug,
                'image_url' => $image_url,
                'body_path' => $r2_path,
                'body_path_en' => $r2_path1,
                'body_path_jp' => $r2_path2,
                'category_id' => $request->category_id,
            ]);
            Log::info('News record updated', ['news_id' => $news->id]);
        } catch (\Exception $e) {
            Log::error('Failed to update news record', ['message' => $e->getMessage(), 'news_id' => $id]);
            return back()->with('error', 'Failed to update news. Check logs.');
        }

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // R2 diskdan .md faylni o'chirish
        try {
            Storage::disk('r2_admin')->delete($news->body_path);
        } catch (\Exception $e) {
            Log::error('Failed to delete news body from R2', ['message' => $e->getMessage()]);
        }

        // News yozuvini o'chirish
        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News deleted successfully.');
    }
}
