<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::paginate(10);
        return view("admin.products.index", [
            'products' => $products
        ]);
    }

    public function indexJson()
    {
        $products = Product::all();
        return response()->json($products);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.products.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        ini_set('upload_max_filesize', '50M');
        ini_set('post_max_size', '50M');
        ini_set('memory_limit', '256M');
        ini_set('max_input_time', '300');
        ini_set('max_execution_time', '300');
    
        Log::info('Product store method called');

        // 1️⃣ Validatsiya
        Log::info('Validating request', $request->all());
        $validated = $request->validate([
            // Titles
            'title' => [
                'required',
                'string',
                'regex:/^[A-Za-z0-9\s\-,ʻʼ’“”]+$/u',
                'min:3',
                'max:255',
            ],

            // Category
            'category_id' => [
                'required',
                'integer',
                'exists:product_categories,id',
            ],

            // Image (optional)
            'images.*' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120', // 5MB
            ],

            // Contents (Quill HTML)
            'description' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Uzbek content cannot be empty');
                }
            }],
            'description_en' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('English content cannot be empty');
                }
            }],
            'description_jp' => ['required', function ($attribute, $value, $fail) {
                if (trim(strip_tags($value)) === '') {
                    $fail('Japanese content cannot be empty');
                }
            }],
        ], [
            // Title UZ
            'title.required' => 'Uzbek title is required',
            'title.min' => 'Uzbek title must be at least 3 characters',
            'title.regex' => 'Uzbek title contains invalid characters',

            // Category
            'category_id.required' => 'Please select a category',
            'category_id.exists' => 'Selected category does not exist',

            // Body
            'description.required' => 'Uzbek content cannot be empty',
            'description_en.required' => 'English content cannot be empty',
            'description_jp.required' => 'Japanese content cannot be empty',

            // Image
            'images.*.image' => 'Uploaded file must be an image',
            'images.*.mimes' => 'Image must be JPG, PNG or WebP',
            'images.*.max' => 'Image size must not exceed 5MB',
        ]);
        Log::info('Validation passed');

        // 2️⃣ Product yaratish
        $product = Product::create([
            'name' => $validated['title'],
            'category_id' => $validated['category_id'],
            'description' => $validated['description'],
            'description_en' => $validated['description_en'],
            'description_jp' => $validated['description_jp'],
            'base_price' => $request->base_price ?? 0,
            'slug' => Str::slug($validated['title']),
        ]);
        Log::info('Product created', ['product_id' => $product->id]);

        // 3️⃣ Rasm(lar)ni saqlash (agar uploaded bo'lsa)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // Fayl nomini unikal qilish
                $filename = time() . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))
                    . '.' . $image->getClientOriginalExtension();

                // R2 ga saqlash
                $r2_path = "images/{$filename}";
                try {
                    Storage::disk('r2_admin')->put($r2_path, file_get_contents($image->getRealPath()));
                    Log::info('Image uploaded to R2', ['path' => $r2_path]);
                } catch (\Exception $e) {
                    Log::error('Failed to upload image to R2', ['message' => $e->getMessage()]);
                    continue; // davom ettirish, agar bitta rasm xato bo'lsa
                }

                // DB ga saqlash
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $r2_path,
                    'alt' => $product->name,
                ]);

                Log::info('Image record created in DB', ['image_path' => $r2_path]);
            }
        } else {
            Log::info('No images uploaded');
        }

        // Fayl nomlarini name + lang formatida yaratish
        $filename_uz = Str::slug($product->name) . '_uz.md';
        $filename_en = Str::slug($product->name) . '_en.md';
        $filename_jp = Str::slug($product->name) . '_jp.md';

        // R2 path
        $r2_path_uz = "barq/products/{$filename_uz}";
        $r2_path_en = "barq/products/{$filename_en}";
        $r2_path_jp = "barq/products/{$filename_jp}";

        try {
            Storage::disk('r2_admin')->put($r2_path_uz, $request->description);
            Storage::disk('r2_admin')->put($r2_path_en, $request->description_en);
            Storage::disk('r2_admin')->put($r2_path_jp, $request->description_jp);

            Log::info('Product descriptions saved to R2', [
                'uz_path' => $r2_path_uz,
                'en_path' => $r2_path_en,
                'jp_path' => $r2_path_jp
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to save product descriptions to R2', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to save product descriptions to storage. Check logs.');
        }

        // DB ga saqlashda pathlarni qo‘shish
        $product->update([
            'description_path' => $r2_path_uz,
            'description_path_en' => $r2_path_en,
            'description_path_jp' => $r2_path_jp,
        ]);

        // 4️⃣ Redirect with success message
        Log::info('Product store method finished successfully', ['product_id' => $product->id]);
        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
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
