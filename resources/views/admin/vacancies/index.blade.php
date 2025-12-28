<x-admin.layout title="Vacancies">
    @push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    @endpush

    @php
    $emptyVacancyMessages = [
    "No jobs today. Guess everyone's living the dream… or the nap.",
    "Sorry, all positions are currently in stealth mode.",
    "Vacancy not found. Maybe they're hiding behind a coffee break.",
    "The job market is taking a nap. Try again later.",
    "404: Vacancies have mysteriously disappeared.",
    "All roles are currently attending an existential crisis meeting.",
    "No openings here. Even the unicorns are unemployed.",
    "Positions are on vacation. Yes, they have better benefits than you.",
    "This page is as empty as your motivation on a Monday.",
    "Breaking news: the jobs ran away. Still searching…"
    ];

    $randomMessage = $emptyVacancyMessages[array_rand($emptyVacancyMessages)];
    @endphp

    <div class="flex justify-between mb-6 items-center gap-4">
        <h1 class="text-4xl font-semibold dark:text-white">Vacancies</h1>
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
        <a href="/admin/vacancy-categories"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Categories
        </a> <a href="/admin/vacancies/create"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Create
        </a>
    </div>

    <div x-data="{
    loading: true,
    vacancies: [],
    search: '',
    
    normalizeStr(str) {
        if(!str) return '';
        return str
            .replace(/[ʼʻ'`]/g, '\'')
            .toLowerCase();
    },

    get filteredVacancies() {
        if(this.search === '') return this.vacancies;

        const normalizedSearch = this.normalizeStr(this.search);

        return this.vacancies.filter(cat => {
            return this.normalizeStr(cat.title).includes(normalizedSearch) ||
                   this.normalizeStr(cat.title_en).includes(normalizedSearch) ||
                   this.normalizeStr(cat.title_jp).includes(normalizedSearch)
        });
    }}" x-init="
        fetch('{{ route('admin.vacancy.index-json') }}')
            .then(res => res.json())
            .then(data => {
            const apostrophes = /[ʼʻ'`‘’‛]/g; // qo‘shimcha Unicode apostrophes
            vacancies = data.map(cat => ({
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
        <div x-show="!loading && vacancies.length === 0" class="p-8 text-xl text-center text-neutral-500 dark:text-neutral-400">
            {{ $randomMessage }}
        </div>

        <div x-show="!loading && vacancies.length > 0" class="w-full">
            <div class="relative flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="absolute left-2.5 top-1/2 size-5 -translate-y-1/2 text-neutral-600/50 dark:text-neutral-300/50">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search"
                    x-model="search"
                    placeholder="Search" class="w-full rounded-sm border-b border-neutral-300 bg-neutral-50 py-2 pl-10 pr-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white" name="search" aria-label="search" />
            </div>
        </div>

        <div x-show="!loading && vacancies.length > 0" class="overflow-x-auto w-full">
            <table class="w-full text-left text-sm text-neutral-600 dark:text-neutral-300">
                <thead class="border-b border-neutral-300 bg-neutral-50 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                    <tr>
                        <th scope="col" class="p-4">Title</th>
                        <th scope="col" class="p-4">Salary</th>
                        <th scope="col" class="p-4">Active</th>
                        <th scope="col" class="p-4">Internship</th>
                        <th scope="col" class="p-4">Location</th>
                        <th scope="col" class="p-4">Category</th>
                        <th scope="col" class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-300 dark:divide-neutral-700">
                    @foreach ($vacancies as $vacancy)
                    @php
                    $bodyMd = Storage::disk('r2_user')->exists($vacancy->description)
                    ? Storage::disk('r2_user')->get($vacancy->description)
                    : '';
                    $bodyHtml = $bodyMd ? \Illuminate\Support\Str::markdown($bodyMd) : '';
                    @endphp
                    <tr x-show="filteredVacancies.some(c => c.id === {{ $vacancy->id }})">
                        <td class="p-4 max-w-xs truncate" title="{{ $vacancy->title }}">
                            {{ $vacancy->title }}
                            <div class="text-[12px] text-gray-400">
                                <div>{{ $vacancy->title_en }}</div>
                                <div>{{ $vacancy->title_jp }}</div>
                            </div>
                        </td>
                        <td class="p-4 whitespace-nowrap"> {{
        $vacancy->min_salary === $vacancy->max_salary
        ? ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->min_salary, 0, '.', ',') 
          . ($vacancy->currency === 'UZS' ? ' soʻm' : '')
        : ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->min_salary, 0, '.', ',') 
          . ' – ' 
          . ($vacancy->currency === 'USD' ? '$' : ($vacancy->currency === 'JPY' ? '¥' : '')) 
          . number_format($vacancy->max_salary, 0, '.', ',') 
          . ($vacancy->currency === 'UZS' ? ' soʻm' : '')
    }}</td>
                        <td class="p-4">
                            <div class="w-4 h-4 rounded-full {{ $vacancy->status === 'Active' ? 'bg-green-600' : 'bg-red-600' }}"></div>
                        </td>
                        <!-- <td class="p-4"><button type="button" class="whitespace-nowrap rounded-sm bg-transparent p-0.5 font-semibold text-black outline-black hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 active:opacity-100 active:outline-offset-0 dark:text-white dark:outline-white">Edit</button></td> -->
                        <td class="p-4">
                            {{ $vacancy->internship ? 'Yes' : 'No' }}
                        </td>
                        <td class="p-4"> {{ $vacancy->location }} </td>
                        <td class="p-4 min-w-28"> {{ $vacancy->category->name }} </td>
                        <td class="p-4">
                            <!-- Delete button + modal -->
                            <div class="flex gap-2">
                                <a href="{{ route('admin.vacancy.edit', $vacancy->id) }}"
                                    class="text-blue-600 hover:underline">Edit
                                </a>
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
                                                        class="px-4 py-2 rounded text-sm bg-red-600 text-white hover:bg-red-700">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.vacancy.show', $vacancy->id) }}" class="text-yellow-600 hover:underline">
                                    Details
                                </a>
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