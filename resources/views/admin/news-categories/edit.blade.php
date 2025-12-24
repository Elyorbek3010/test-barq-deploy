<x-admin.layout title="Edit the News Category">
    <form action="{{ route('admin.news-categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">

            <div class="flex justify-between mb-6 items-center gap-4">
                <h1 class="text-4xl font-semibold dark:text-white">Edit the News Category</h1>
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 
          hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900
          dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                    <!-- Arrow Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-icon mr-2">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    Back
                </a>
            </div>

            <!-- Names (multi-language) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Name (UZ) -->
                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="name" class="w-fit pl-0.5 text-sm font-bold">Name (UZ)</label>
                    <input id="name" type="text" name="name" placeholder="Enter name (UZ)"
                        value="{{ old('name', $category->name) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Name (EN) -->
                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="name_en" class="w-fit pl-0.5 text-sm font-bold">Name (EN)</label>
                    <input id="name_en" type="text" name="name_en" placeholder="Enter name (EN)"
                        value="{{ old('name_en', $category->name_en) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('name_en')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Name (JP) -->
                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="name_jp" class="w-fit pl-0.5 text-sm font-bold">Name (JP)</label>
                    <input id="name_jp" type="text" name="name_jp" placeholder="Enter name (JP)"
                        value="{{ old('name_jp', $category->name_jp) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('name_jp')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Is Active + Order -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div class="flex col-span-2 items-center gap-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="text-neutral-700 dark:text-neutral-300">Is Active</label>
                </div>

                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="order" class="w-fit pl-0.5 text-sm font-bold">Order</label>
                    <input type="number" id="order" name="order" placeholder="Enter order"
                        value="{{ old('order', $category->order) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('order')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 
                       bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm 
                       text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white 
                       dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                Update Category
            </button>

        </div>
    </form>
</x-admin.layout>