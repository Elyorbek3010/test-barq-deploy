<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120', // 5MB limit
            'body' => 'required|string', // Quill kontent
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

        // 3. Save Markdown body to storage
        $slug = Str::slug($request->title);
        $filename = $slug . '.md';
        Log::info('Saving body to file: ' . $filename);
        $body_path = Storage::disk('local')->put("news/{$filename}", $request->body);

        $body_path_db = "news/{$filename}";
        Log::info('Body saved, path for DB: ' . $body_path_db);

        // 4. Create News record
        try {
            $news = News::create([
                'title' => $request->title,
                'slug' => $slug,
                'image_url' => $image_url,
                'body_path' => $body_path_db,
                'published_at' => now(),
            ]);
            Log::info('News record created', ['news_id' => $news->id]);
        } catch (\Exception $e) {
            Log::error('Failed to create news record', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to create news. Check logs.');
        }

        // 5. Optional: Git commit
        try {
            $projectPath = base_path();
            $commitMessage = "Add news: {$news->title}";
            exec("cd {$projectPath} && git add . && git commit -m '{$commitMessage}'");
            Log::info('Git commit done');
        } catch (\Exception $e) {
            Log::error('Git commit failed', ['message' => $e->getMessage()]);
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
        // Bodyni olish
        $body = Storage::get($news->body_path);

        return view('admin.news.edit', compact('news', 'body'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        // 1. Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'body' => 'required|string',
        ]);

        // 2. Slug va body fayl nomi
        $slug = Str::slug($request->title);
        $filename = $slug . '.md';
        $bodyPath = 'news/' . $filename;

        // 3. Bodyni yangilash
        Storage::disk('local')->put($bodyPath, $request->body);

        // 4. Rasmni ImgBB ga yuklash (agar yangilangan bo'lsa)
        $imageUrl = $news->image_url; // default eski URL
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageData = base64_encode(file_get_contents($image->getRealPath()));

            $response = Http::asForm()->post('https://api.imgbb.com/1/upload', [
                'key' => env('IMGBB_API_KEY'),
                'image' => $imageData,
            ]);

            if ($response->successful()) {
                $imageUrl = $response['data']['url'];
            }
        }

        // 5. News ma’lumotlarini yangilash
        $news->update([
            'title' => $request->title,
            'slug' => $slug,
            'image_url' => $imageUrl,
            'body_path' => $bodyPath,
        ]);

        // 6. Optional: Auto git commit
        $projectPath = base_path();
        $commitMessage = "Update news: {$news->title}";
        exec("cd {$projectPath} && git add . && git commit -m '{$commitMessage}'");

        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        // Bodyni o'chirish
        Storage::delete($news->body_path);

        // News yozuvini o'chirish
        $news->delete();

        // Optional: Auto git commit
        $projectPath = base_path();
        $commitMessage = "Delete news: {$news->title}";
        exec("cd {$projectPath} && git add . && git commit -m '{$commitMessage}'");

        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }
}
