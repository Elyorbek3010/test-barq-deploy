<x-admin.layout title="Vacancy Categories">
    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @endpush

    <div class="flex justify-between mb-6 items-center gap-4">
        <h1 class="text-4xl font-semibold dark:text-white">Vacancy Categories</h1>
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

    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.vacancy-categories.create') }}"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Create Category
        </a>
    </div>

    <div x-data="{
    loading: true,
    categories: [],
    search: '',
    
    normalizeStr(str) {
        if(!str) return '';
        return str
            .replace(/[ʼʻ'`]/g, '\'') // barcha variantlarni standart ' ga o'zgartirish
            .toLowerCase();
    },

    get filteredCategories() {
        if(this.search === '') return this.categories;

        const normalizedSearch = this.normalizeStr(this.search);

        return this.categories.filter(cat => {
            return this.normalizeStr(cat.name).includes(normalizedSearch) ||
                   this.normalizeStr(cat.name_en).includes(normalizedSearch) ||
                   this.normalizeStr(cat.name_jp).includes(normalizedSearch) ||
                   this.normalizeStr(cat.description).includes(normalizedSearch) ||
                   this.normalizeStr(cat.description_en).includes(normalizedSearch) ||
                   this.normalizeStr(cat.description_jp).includes(normalizedSearch)
        });
    }}"
        x-init="fetch('{{ route('admin.vacancy-categories.index-json') }}')
        .then(res => res.json())
        .then(data => {
            const apostrophes = /[ʼʻ'`‘’‛]/g; // qo‘shimcha Unicode apostrophes
            categories = data.map(cat => ({
            ...cat,
            name: cat.name?.replace(apostrophes, '\''),
            name_en: cat.name_en?.replace(apostrophes, '\''),
            name_jp: cat.name_jp?.replace(apostrophes, '\''),
            description: cat.description?.replace(apostrophes, '\''),
            description_en: cat.description_en?.replace(apostrophes, '\''),
            description_jp: cat.description_jp?.replace(apostrophes, '\''),
            description_en: cat.description_en?.replace(apostrophes, '\'')
        }));
            loading = false;
        });" class="overflow-hidden w-full rounded-sm border border-neutral-300 dark:border-neutral-700">
        <div x-show="loading" class="flex items-center justify-center h-40">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" class="size-5 fill-neutral-600 motion-safe:animate-spin dark:fill-neutral-300">
                <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" opacity=".25" />
                <path d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
            </svg>
        </div>

        <div x-show="!loading" class="w-full">
            <div class="relative flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="absolute left-2.5 top-1/2 size-5 -translate-y-1/2 text-neutral-600/50 dark:text-neutral-300/50">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search"
                    x-model="search"
                    placeholder="Search" class="w-full rounded-sm border-b border-neutral-300 bg-neutral-50 py-2 pl-10 pr-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white" name="search" aria-label="search" />
            </div>
        </div>

        <div x-show="!loading" class="overflow-x-auto w-full">
            <table class="min-w-[900px] w-full text-left table-fixed text-sm text-neutral-600 dark:text-neutral-300">

                <thead class="border-b border-neutral-300 bg-neutral-50 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                    <tr>
                        <th class="p-4 w-36">Name (UZ)</th>
                        <th class="p-4 w-36">Name (EN)</th>
                        <th class="p-4 w-36">Name (JP)</th>
                        <th class="p-4 w-auto">Description</th>
                        <th class="p-4 w-36">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-300 dark:divide-neutral-700">
                    @foreach ($vacancycategories as $category)
                    <tr x-show="filteredCategories.some(c => c.id === {{ $category->id }})">
                        <td class="p-4 max-w-xs" title="{{ $category->name }}">
                            {{ $category->name }}
                        </td>
                        <td class="p-4 max-w-xs" title="{{ $category->name_en }}">
                            {{ $category->name_en }}
                        </td>
                        <td class="p-4 max-w-xs" title="{{ $category->name_jp }}">
                            {{ $category->name_jp }}
                        </td>
                        <td class="p-4">
                            {{ $category->description_en }}
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.vacancy-categories.edit', $category->id) }}"
                                    class="text-blue-600 hover:underline">Edit</a>

                                <!-- Delete button + modal -->
                                <div x-data="{ deleteModalOpen: false }">
                                    <button x-on:click="deleteModalOpen = true" class="text-red-600 hover:underline">
                                        Delete
                                    </button>

                                    <div x-cloak x-show="deleteModalOpen" x-transition.opacity.duration.200ms
                                        x-trap.inert.noscroll="deleteModalOpen"
                                        x-on:keydown.esc.window="deleteModalOpen = false"
                                        x-on:click.self="deleteModalOpen = false"
                                        class="fixed inset-0 z-40 flex items-center justify-center bg-black/30 p-4 backdrop-blur-sm">
                                        <div x-show="deleteModalOpen"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 scale-90"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            class="bg-white dark:bg-neutral-900 rounded-md p-6 max-w-sm w-full">
                                            <h3 class="text-lg font-semibold mb-4 text-neutral-900 dark:text-white">
                                                Are you sure you want to delete this category?
                                            </h3>
                                            <div class="flex justify-end gap-2">
                                                <button x-on:click="deleteModalOpen = false"
                                                    class="px-4 py-2 rounded text-sm border border-gray-300 dark:border-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                                    Cancel
                                                </button>
                                                <form action="{{ route('admin.vacancy-categories.destroy', $category->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="px-4 py-2 rounded text-sm bg-red-600 text-white hover:bg-red-700">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $vacancycategories->links() }}
    </div>
</x-admin.layout>