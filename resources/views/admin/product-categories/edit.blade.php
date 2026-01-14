<x-admin.layout title="Edi the Product Category">
    <form action="{{ route('admin.product-categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">

            <div class="flex justify-between mb-6 items-center gap-4">
                <h1 class="text-4xl font-semibold dark:text-white">Edit the Product Category</h1>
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
            <div class="">
                <!-- Name (UZ) -->
                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="name" class="w-fit pl-0.5 text-sm font-bold">Name</label>
                    <input id="name" type="text" name="name" placeholder="Enter name" value="{{ old('name', $category->name) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Description (UZ) -->
            <div class="flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="description" class="w-fit pl-0.5 text-sm font-bold">Description (UZ)</label>
                <textarea id="description" name="description" placeholder="Enter description (UZ)" value="{{ old('description', $category->description) }}" rows="3"
                    class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
               dark:bg-[#0a0a0a] dark:focus-visible:outline-white">{{ old('description') }}</textarea>
                @error('description')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Description (EN) -->
            <div class="flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="description_en" class="w-fit pl-0.5 text-sm font-bold">Description (EN)</label>
                <textarea id="description_en" name="description_en" placeholder="Enter description (EN)" value="{{ old('description_en', $category->description_en) }}" rows="3"
                    class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
               dark:bg-[#0a0a0a] dark:focus-visible:outline-white">{{ old('description_en') }}</textarea>
                @error('description_en')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Description (JP) -->
            <div class="flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="description_jp" class="w-fit pl-0.5 text-sm font-bold">Description (JP)</label>
                <textarea id="description_jp" name="description_jp" placeholder="Enter description (JP)" value="{{ old('description_jp', $category->description_jp) }}" rows="3"
                    class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
               dark:bg-[#0a0a0a] dark:focus-visible:outline-white">{{ old('description_jp') }}</textarea>
                @error('description_jp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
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