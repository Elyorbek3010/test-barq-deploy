<x-admin.layout title="Products">
    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @endpush

    @php
    $emptyProductMessages = [
    'No products here. Just dreams.',
    'This is where the products would be… if they were real.',
    '404: Product not found. Maybe it\'s on vacation.',
    'Nothing to see here. Literally nothing. Not even a virtual phone.',
    'Our products are currently practicing social distancing.',
    'Breaking news: we sold all products… in our imagination.',
    'Silence. Absolute product silence.',
    'This page is emptier than your shopping cart on payday.',
    'Products went out for a coffee break. Still waiting.',
    'All quiet on the inventory front. Nothing is moving.',
    'Oops! Looks like the products decided to take a nap.',
    'Warning: extreme product scarcity detected.',
    'No products today. Maybe tomorrow. Or never.',
    'Our products are playing hide and seek. You\'re losing.',
    'Behold! The legendary empty product list.',
    ];

    $randomMessage = $emptyProductMessages[array_rand($emptyProductMessages)];
    @endphp

    <div class="flex justify-between mb-6 items-center gap-4">
        <h1 class="text-4xl font-semibold dark:text-white">Products</h1>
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

    <div class="flex justify-between mb-4">
        <a href="/admin/product-categories"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Categories
        </a> <a href="/admin/products/create"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Create
        </a>
    </div>
    <div x-data="{
    loading: true,
    products: [],
    search: '',
    
    normalizeStr(str) {
        if(!str) return '';
        return str
            .replace(/[ʼʻ'`]/g, '\'')
            .toLowerCase();
    },

    get filteredProducts() {
        if(this.search === '') return this.products;

        const normalizedSearch = this.normalizeStr(this.search);

        return this.products.filter(cat => {
            return this.normalizeStr(cat.title).includes(normalizedSearch) ||
                   this.normalizeStr(cat.title_en).includes(normalizedSearch) ||
                   this.normalizeStr(cat.title_jp).includes(normalizedSearch)
        });
    }}" x-init="
        fetch('{{ route('admin.product.index-json') }}')
            .then(res => res.json())
            .then(data => {
            const apostrophes = /[ʼʻ'`‘’‛]/g; // qo‘shimcha Unicode apostrophes
            products = data.map(cat => ({
            ...cat,
            title: cat.title?.replace(apostrophes, '\''),
            title_en: cat.title_en?.replace(apostrophes, '\''),
            title_jp: cat.title_jp?.replace(apostrophes, '\''),
            description: cat.description?.replace(apostrophes, '\'')
        }));
            loading = false;
        });" class="overflow-hidden w-full overflow-x-auto rounded-sm border border-neutral-300 dark:border-neutral-700">
        <div x-show="loading" class="flex items-center justify-center h-40">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" class="size-5 fill-neutral-600 motion-safe:animate-spin dark:fill-neutral-300">
                <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z" opacity=".25" />
                <path d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
            </svg>
        </div>
        <div x-show="!loading && products.length === 0" class="p-8 text-xl text-center text-neutral-500 dark:text-neutral-400">
            {{ $randomMessage }}
        </div>

        <div x-show="!loading && products.length > 0" class="w-full">
            <div class="relative flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="absolute left-2.5 top-1/2 size-5 -translate-y-1/2 text-neutral-600/50 dark:text-neutral-300/50">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search"
                    x-model="search"
                    placeholder="Search" class="w-full rounded-sm border-b border-neutral-300 bg-neutral-50 py-2 pl-10 pr-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white" name="search" aria-label="search" />
            </div>
        </div>

        <div x-show="!loading && products.length > 0" class="overflow-x-auto w-full">
            <table class="w-full text-left text-sm text-neutral-600 dark:text-neutral-300">
                <thead class="border-b border-neutral-300 bg-neutral-50 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                    <tr>
                        <th scope="col" class="p-4">Title</th>
                        <th scope="col" class="p-4">Image</th>
                        <th scope="col" class="p-4">Text</th>
                        <th scope="col" class="p-4">Publication date</th>
                        <th scope="col" class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-300 dark:divide-neutral-700">
                    @foreach ($products as $product)
                    @php
                    $bodyMd = Storage::disk('r2_user')->exists($product->body_path)
                    ? Storage::disk('r2_user')->get($product->body_path)
                    : '';
                    $bodyHtml = $bodyMd ? \Illuminate\Support\Str::markdown($bodyMd) : '';
                    @endphp
                    <tr x-show="filteredProducts.some(c => c.id === {{ $product->id }})">
                        <td class="p-4 max-w-xs" title="{{ $product->title }}">
                            {{ $product->title }}
                        </td>
                        <td class="p-4 max-w-md">
                            <div class="w-40 h-24 overflow-hidden rounded-sm">
                                <img src="{{ $product->image_url }}"
                                    alt="{{ $product->title }}"
                                    class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="p-4">
                            <div x-data="{ modalIsOpen: false, bodyHtml: '' }">
                                <button x-on:click="modalIsOpen = true; bodyHtml = `{{ addslashes($bodyHtml) }}`"
                                    class="hover:underline duration-300">
                                    View
                                </button>

                                <div
                                    x-cloak
                                    x-show="modalIsOpen"
                                    x-transition.opacity.duration.200ms
                                    x-trap.inert.noscroll="modalIsOpen"
                                    x-on:keydown.esc.window="modalIsOpen = false"
                                    x-on:click.self="modalIsOpen = false"
                                    class="fixed inset-0 z-30 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8"
                                    role="dialog"
                                    aria-modal="true">
                                    <!-- Modal Dialog -->
                                    <div
                                        x-show="modalIsOpen"
                                        x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity"
                                        x-transition:enter-start="opacity-0 scale-50"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        class="flex max-w-lg flex-col gap-4 overflow-hidden rounded-sm border border-neutral-300 bg-white text-neutral-600 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-300">
                                        <!-- Header -->
                                        <div class="flex items-center justify-between border-b border-neutral-300 bg-neutral-50/60 p-4 dark:border-neutral-700 dark:bg-neutral-950/20">
                                            <h3 class="font-semibold tracking-wide text-neutral-900 dark:text-white">{{ $product->title }}</h3>
                                            <button x-on:click="modalIsOpen = false" aria-label="close modal">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="1.4" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Body (Markdown rendered) -->
                                        <div class="px-4 py-6 overflow-y-auto max-h-[60vh] prose dark:prose-invert 
  dark:[&::-webkit-scrollbar-track]:bg-neutral-700
  dark:[&::-webkit-scrollbar-thumb]:bg-neutral-500  dark:scrollbar-track-gray-700 dark:scrollbar-thumb-gray-500" x-html="bodyHtml"></div>

                                        <!-- Footer -->
                                        <div class="flex justify-end border-t border-neutral-300 bg-neutral-50/60 p-4 dark:border-neutral-700 dark:bg-neutral-950/20">
                                            <button x-on:click="modalIsOpen = false" type="button" class="whitespace-nowrap rounded-sm px-4 py-2 text-sm font-medium text-neutral-600 hover:opacity-75 dark:text-neutral-300">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <!-- <td class="p-4"><button type="button" class="whitespace-nowrap rounded-sm bg-transparent p-0.5 font-semibold text-black outline-black hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 active:opacity-100 active:outline-offset-0 dark:text-white dark:outline-white">Edit</button></td> -->
                        <td class="p-4 min-w-32"> {{ $product->published_at }} </td>
                        <td class="p-4">
                            <!-- Delete button + modal -->
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="text-blue-600 hover:underline">Edit</a>
                                <div x-data="{ deleteModalOpen: false }">
                                    <button
                                        x-on:click="deleteModalOpen = true"
                                        class="hover:underline text-red-600">
                                        Delete
                                    </button>

                                    <!-- Delete Confirmation Modal -->
                                    <div
                                        x-cloak
                                        x-show="deleteModalOpen"
                                        x-transition.opacity.duration.200ms
                                        x-trap.inert.noscroll="deleteModalOpen"
                                        x-on:keydown.esc.window="deleteModalOpen = false"
                                        x-on:click.self="deleteModalOpen = false"
                                        class="fixed inset-0 z-40 flex items-center justify-center bg-black/30 p-4 backdrop-blur-sm">
                                        <div
                                            x-show="deleteModalOpen"
                                            x-transition:enter="transition ease-out duration-200"
                                            x-transition:enter-start="opacity-0 scale-90"
                                            x-transition:enter-end="opacity-100 scale-100"
                                            class="bg-white dark:bg-neutral-900 rounded-md p-6 max-w-sm w-full">
                                            <h3 class="text-lg font-semibold mb-4 text-neutral-900 dark:text-white">
                                                Are you sure you want to delete this product?
                                            </h3>
                                            <div class="flex justify-end gap-2">
                                                <button
                                                    x-on:click="deleteModalOpen = false"
                                                    class="px-4 py-2 rounded text-sm border border-gray-300 dark:border-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                                                    Cancel
                                                </button>
                                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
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

    <style>
        .prose a {
            color: #2563eb;
            text-decoration: underline;
        }

        .prose ol {
            list-style: none;
            /* default bulletsni o‘chirish */
            padding-left: 1rem;
            /* chapga biroz joy */
        }

        .prose ol li::before {
            content: "▪";
            /* siz xohlagan bullet */
            margin-right: 0.5rem;
            color: #2563eb;
            /* ko‘k rang, xohlasa dark theme uchun o‘zgartiring */
        }

        .dark .prose a {
            color: #60a5fa;
        }

        .dark .prose::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .dark .prose::-webkit-scrollbar-track {
            background: #1f2937;
            border-radius: 4px;
        }

        .dark .prose::-webkit-scrollbar-thumb {
            background-color: #4b5563;
            border-radius: 4px;
            border: 2px solid #1f2937;
        }

        .dark .prose::-webkit-scrollbar-thumb:hover {
            background-color: #2563eb;
        }
    </style>
</x-admin.layout>