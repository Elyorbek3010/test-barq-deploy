<x-admin.layout>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @php
    $descriptions = ['default' => '', 'en' => '', 'jp' => ''];

    if (Storage::disk('r2_user')->exists($vacancy->description)) {
    $descriptions['default'] = Storage::disk('r2_user')->get($vacancy->description);
    }
    if (Storage::disk('r2_user')->exists($vacancy->description_en)) {
    $descriptions['en'] = Storage::disk('r2_user')->get($vacancy->description_en);
    }
    if (Storage::disk('r2_user')->exists($vacancy->description_jp)) {
    $descriptions['jp'] = Storage::disk('r2_user')->get($vacancy->description_jp);
    }

    // Markdownni HTML ga o'girish
    $bodyHtml = [
    'default' => $descriptions['default'] ? \Illuminate\Support\Str::markdown($descriptions['default']) : '',
    'en' => $descriptions['en'] ? \Illuminate\Support\Str::markdown($descriptions['en']) : '',
    'jp' => $descriptions['jp'] ? \Illuminate\Support\Str::markdown($descriptions['jp']) : '',
    ];
    @endphp
    <div>
        <div class="px-4 sm:px-0">
            <h1 class="text-4xl font-semibold dark:text-white"> {{ $vacancy->title }} </h1>
        </div>
        <div class="mt-6 border-t border-white/10">
            <dl class="divide-y divide-white/10">
                <div class="px-4 py-6 sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <dt class="pl-0.5 sm:col-span-2 text-sm font-bold text-neutral-600 dark:text-neutral-300">Name in other languages</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400 sm:col-span-7 sm:mt-0">
                        <div>{{ $vacancy->title_en }}</div>
                        <div>{{ $vacancy->title_jp }}</div>
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <dt class="pl-0.5 sm:col-span-2 text-sm font-bold text-neutral-600 dark:text-neutral-300 mb-4 sm:mb-0">Description in Uzbek</dt>
                    <dd class="rounded border border-gray-700 p-3 text-gray-400 sm:col-span-7 sm:mt-0">
                        {!! $bodyHtml['default'] !!}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <dt class="pl-0.5 sm:col-span-2 text-sm font-bold text-neutral-600 dark:text-neutral-300 mb-4 sm:mb-0">Description in English</dt>
                    <dd class="rounded border border-gray-700 p-3 text-gray-400 sm:col-span-7 sm:mt-0">
                        {!! $bodyHtml['en'] !!}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <dt class="pl-0.5 sm:col-span-2 text-sm font-bold text-neutral-600 dark:text-neutral-300 mb-4 sm:mb-0">Description in Japanese</dt>
                    <dd class="rounded border border-gray-700 p-3 text-gray-400 sm:col-span-7 sm:mt-0">
                        {!! $bodyHtml['jp'] !!}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <dt class="pl-0.5 sm:col-span-2 text-sm font-bold text-neutral-600 dark:text-neutral-300">Salary</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400 sm:col-span-7 sm:mt-0">{{
        $vacancy->min_salary === $vacancy->max_salary
        ? ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->min_salary, 0, '.', ',') 
          . ($vacancy->currency === 'UZS' ? ' soʻm' : '')
        : ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->min_salary, 0, '.', ',') 
          . ' – ' 
          . ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->max_salary, 0, '.', ',') 
          . ($vacancy->currency === 'UZS' ? ' soʻm' : '') }}
                    </dd>
                </div>
                <div class="px-4 py-6 hidden sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <div class="sm:col-span-5">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Status</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                            {{ $vacancy->status }}
                        </dd>
                    </div>
                    <div class="sm:col-span-5">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Experience</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                            {{ $vacancy->experience }}
                        </dd>
                    </div>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Status</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                        {{ $vacancy->status }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Experience</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                        {{ $vacancy->experience }}
                    </dd>
                </div>
                <div class="px-4 py-6 hidden sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <div class="sm:col-span-5">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Education</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                            {{ $vacancy->education }}
                        </dd>
                    </div>
                    <div class="sm:col-span-5">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Type of employment</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                            {{ $vacancy->type_employment }}
                        </dd>
                    </div>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Education</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                        {{ $vacancy->education }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Type of employment</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                        {{ $vacancy->type_employment }}
                    </dd>
                </div>
                <div class="px-4 py-6 hidden sm:grid sm:grid-cols-10 sm:gap-4 sm:px-0">
                    <div class="sm:col-span-2">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Internship</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                            {{ $vacancy->internship ? 'Yes' : 'No' }}
                        </dd>
                    </div>
                    <div class="sm:col-span-4">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Format of employment</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                            {{ $vacancy->format_employment }}
                        </dd>
                    </div>
                    <div class="sm:col-span-4">
                        <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Location</dt>
                        <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                            {{ $vacancy->location }}
                        </dd>
                    </div>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Internship</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400 sm:mt-0">
                        {{ $vacancy->internship ? 'Yes' : 'No' }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Format of employment</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                        {{ $vacancy->format_employment }}
                    </dd>
                </div>
                <div class="px-4 py-6 sm:hidden">
                    <dt class="pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Location</dt>
                    <dd class="pl-0.5 text-sm/6 text-gray-400  sm:mt-0">
                        {{ $vacancy->location }}
                    </dd>
                </div>
            </dl>
        </div>
    </div>
    <div class="px-4 py-6 flex justify-end gap-4">
        <a href="{{ route('admin.vacancy.edit', $vacancy->id) }}">
            <button type="button" class="whitespace-nowrap rounded-sm bg-blue-600 border border-blue-600 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-blue-600 dark:border-blue-600 dark:text-white dark:focus-visible:outline-blue-600">Edit</button>
        </a>
        <div x-data="{ deleteModalOpen: false }">
            <!-- Delete Button -->
            <button
                type="button"
                x-on:click="deleteModalOpen = true"
                class="whitespace-nowrap rounded-sm bg-red-500 border border-red-500 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-red-500 dark:border-red-500 dark:text-white dark:focus-visible:outline-red-500">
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
                        Are you sure you want to delete this vacancy?
                    </h3>

                    <div class="flex justify-end gap-2">
                        <button
                            x-on:click="deleteModalOpen = false"
                            class="px-4 py-2 rounded text-sm border border-gray-300 dark:border-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">
                            Cancel
                        </button>

                        <form action="{{ route('admin.vacancy.destroy', $vacancy->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="whitespace-nowrap rounded-sm bg-red-500 border border-red-500 px-4 py-2 text-sm font-medium tracking-wide text-white transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-red-500 dark:border-red-500 dark:text-white dark:focus-visible:outline-red-500">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        dd h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        dd ol {
            list-style-type: disc;
            padding-left: 1.25rem;
        }

        dd ul {
            list-style-type: disc;
            padding-left: 1.25rem;
        }

        dd li {
            margin-bottom: 0.25rem;
        }
    </style>
</x-admin.layout>