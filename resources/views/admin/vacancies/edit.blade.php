<x-admin.layout title="Edit the Vacancy">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <form action="{{ route('admin.vacancy.update', $vacancy->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">

            <div class="flex justify-between mb-6 items-center gap-4">
                <h1 class="text-4xl font-semibold dark:text-white">Edit the Vacancy</h1>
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="title" class="w-fit pl-0.5 text-sm font-bold">Title (UZ)</label>
                    <input id="title" type="text" name="title" placeholder="Enter title (UZ)" value="{{ old('title', $vacancy->title) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('title')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="title_en" class="w-fit pl-0.5 text-sm font-bold">Title (EN)</label>
                    <input id="title_en" type="text" name="title_en" placeholder="Enter title (EN)" value="{{ old('title_en', $vacancy->title_en) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('title_en')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="title_jp" class="w-fit pl-0.5 text-sm font-bold">Title (JP)</label>
                    <input id="title_jp" type="text" name="title_jp" placeholder="Enter title (JP)" value="{{ old('title_jp', $vacancy->title_jp) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('title_jp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <label for="editor" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Description (UZ)</label>
                <div id="editor"></div>
                <input type="hidden" name="description" id="description" value="{{ old('description', $description) }}">
                @error('description')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="editor_en" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Description (EN)</label>
                <div id="editor_en"></div>
                <input type="hidden" name="description_en" id="description_en" value="{{ old('description_en', $description_en) }}">
                @error('description_en')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="editor_jp" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Description (JP)</label>
                <div id="editor_jp"></div>
                <input type="hidden" name="description_jp" id="description_jp" value="{{ old('description_jp', $description_jp) }}">
                @error('description_jp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="relative flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="category_id" class="w-fit pl-0.5 text-sm font-bold">Category</label>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="absolute pointer-events-none right-4 top-8 size-5">
                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
                <select id="category_id" name="category_id" class="w-full appearance-none rounded-sm border border-neutral-300 bg-neutral-50 px-4 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white">
                    <option selected disabled>-- Please Select -- </option>
                    @foreach(App\Models\VacancyCategory::get() as $category)
                    <option value="{{ $category->id }}" value="{{ $category->id }}" @selected(old('category_id', $vacancy->category_id ?? '') == $category->id)>{{ $category->name_en }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div x-data="{ selected: @js(old('currency', $vacancy->currency)), currencies: ['UZS', 'USD', 'JPY'] }" class="flex flex-col w-full max-w-xs gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Currency</label>
                <div class="flex">
                    <template x-for="currency in currencies" :key="currency">
                        <div
                            x-text="currency"
                            @click="selected = currency"
                            :class="selected === currency 
                    ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
                    : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
                       focus:outline-2 focus:outline-offset-2 focus:outline-black 
                       transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <!-- Hidden input to submit the selected value -->
                <input type="hidden" name="currency" :value="selected">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="min_salary" class="w-fit pl-0.5 text-sm font-bold">Minimal salary</label>
                    <input id="min_salary" type="number" name="min_salary" placeholder="Enter minimal salary" value="{{ old('min_salary', $vacancy->min_salary) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('min_salary')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex w-full flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                    <label for="max_salary" class="w-fit pl-0.5 text-sm font-bold">Maximal salary</label>
                    <input id="max_salary" type="number" name="max_salary" placeholder="Enter maximal salary" value="{{ old('max_salary', $vacancy->max_salary) }}"
                        class="w-full rounded-sm border border-neutral-300 px-2 py-2 text-sm 
                               focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                               disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                               dark:bg-[#0a0a0a] dark:focus-visible:outline-white" />
                    @error('max_salary')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <p class="text-xs mt-[-16px] ml-0.5 text-neutral-600 dark:text-neutral-300">If a fixed salary is offered, enter the same amount in both fields.</p>

            <div x-data="{
        experiences: [
            'No experience',
            '1-3 years',
            '3-6 years',
            'More than 6 years',
            'Doesn\'t matter'
        ],

        valueMap: {
            'No experience': 'No experience',
            '1-3 years': '1-3 years',
            '3-6 years': '3-6 years',
            'More than 6 years': 'More than 6 years',
            'Doesn\'t matter': 'Doesnt matter'
        },

        reverseMap: {
            'No experience': 'No experience',
            '1-3 years': '1-3 years',
            '3-6 years': '3-6 years',
            'More than 6 years': 'More than 6 years',
            'Doesnt matter': 'Doesn\'t matter'
        },

        selectedDisplay: null
    }" x-init="
        const dbValue = @js(old('experience', $vacancy->experience));
        selectedDisplay = reverseMap[dbValue] ?? null;
    " class="flex flex-col w-full max-w-3xl gap-2 text-neutral-600 dark:text-neutral-300">

                <label class="w-fit pl-0.5 text-sm font-bold">Experience</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:flex">
                    <template x-for="exp in experiences" :key="exp">
                        <div
                            x-text="exp"
                            @click="selectedDisplay = exp"
                            :class="selectedDisplay === exp 
                    ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
                    : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 flex justify-center items-center rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
                       focus:outline-2 focus:outline-offset-2 focus:outline-black 
                       transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <!-- hidden input to submit the value that matches DB constraint -->
                <input type="hidden" name="experience" :value="valueMap[selectedDisplay]">
            </div>

            <div x-data="{ educations: ['Not required', 'Secondary', 'Higher'],
                            selected2: null }"

                x-init="const dbValue = @js(old('education', $vacancy->education));
                        selected2 = educations.includes(dbValue) ? dbValue : null;" class="flex flex-col w-full max-w-xl gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Education</label>
                <div class="flex">
                    <template x-for="education in educations" :key="education">
                        <div
                            x-text="education"
                            @click="selected2 = education"
                            :class="selected2 === education 
        ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
        : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 flex justify-center items-center rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
           focus:outline-2 focus:outline-offset-2 focus:outline-black 
           transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <input type="hidden" name="education" :value="selected2">
            </div>

            <div x-data="{
                        types_of_employment: [
                            'Full employment',
                            'Part-time employment',
                            'Project work'
                        ],
                        valueMap: {
                            'Full employment': 'Full',
                            'Part-time employment': 'Part-time',
                            'Project work': 'Project'
                        },
                        reverseMap: {
                            'Full': 'Full employment',
                            'Part-time': 'Part-time employment',
                            'Project': 'Project work'
                        },
                        selected3: null
                    }"

                x-init="const dbValue = @js(old('type_employment', $vacancy->type_employment));
                selected3 = reverseMap[dbValue] ?? null;" class="flex flex-col w-full max-w-xl gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Type of employment</label>
                <div class="grid grid-cols-1 mini:grid-cols-2 sm:flex">
                    <template x-for="type in types_of_employment" :key="type">
                        <div
                            x-text="type"
                            @click="selected3 = type"
                            :class="selected3 === type 
        ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
        : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 flex justify-center items-center rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
           focus:outline-2 focus:outline-offset-2 focus:outline-black 
           transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <input type="hidden" name="type_employment" :value="valueMap[selected3]">
            </div>

            <div x-data="{
                        formats: [
                            'Employer\'s location',
                            'Remote',
                            'Hybrid',
                            'Travel'
                        ],
                        valueMap: {
                            'Employer\'s location': 'Employers location',
                            'Remote': 'Remote',
                            'Hybrid': 'Hybrid',
                            'Travel': 'Travel'
                        },
                        reverseMap: {
                            'Employers location': 'Employer\'s location',
                            'Remote': 'Remote',
                            'Hybrid': 'Hybrid',
                            'Travel': 'Travel'
                        },
                        selected4: null
                    }"

                x-init="const dbValue = @js(old('format_employment', $vacancy->format_employment));
                selected4 = reverseMap[dbValue] ?? null;" class="flex flex-col w-full max-w-3xl gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Format of employment</label>
                <div class="grid grid-cols-2 lg:flex">
                    <template x-for="format in formats" :key="format">
                        <div
                            x-text="format"
                            @click="selected4 = format"
                            :class="selected4 === format 
        ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
        : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 flex justify-center items-center rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
           focus:outline-2 focus:outline-offset-2 focus:outline-black 
           transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <input type="hidden" name="format_employment" :value="valueMap[selected4]">
            </div>

            <label for="checkboxScaleUp" class="flex hover:cursor-pointer items-center gap-2 text-sm font-medium text-neutral-600 dark:text-neutral-300 has-checked:text-neutral-900 dark:has-checked:text-white has-disabled:cursor-not-allowed has-disabled:opacity-75"> <span class="relative flex items-center"> <input
                        name="internship"
                        id="checkboxScaleUp"
                        type="checkbox"
                        value="1"
                        @checked(old('internship', $vacancy->internship))
                    class="hover:cursor-pointer before:content[''] peer relative size-4 appearance-none overflow-hidden rounded-sm border border-neutral-300 bg-neutral-50
                    before:absolute before:inset-0 before:scale-0 before:rounded-full before:transition before:duration-200
                    checked:border-black checked:before:scale-125 checked:before:bg-black
                    focus:outline-2 focus:outline-offset-2 focus:outline-neutral-800 checked:focus:outline-black
                    active:outline-offset-0 disabled:cursor-not-allowed
                    dark:border-neutral-700 dark:bg-neutral-900 dark:checked:border-white dark:checked:before:bg-white
                    dark:focus:outline-neutral-300 dark:checked:focus:outline-white"
                    /> <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="4" class="pointer-events-none invisible absolute left-1/2 top-1/2 size-3 -translate-x-1/2 -translate-y-1/2 scale-0 transition duration-200 delay-200 peer-checked:scale-100 text-neutral-100 peer-checked:visible dark:text-black">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg> </span> <span>Internship</span> </label>

            <div x-data="{
                    locations: [
                        'Andijan',
                        'Bukhara',
                        'Fergana',
                        'Jizzakh',
                        'Karakalpakstan',
                        'Kashkadarya',
                        'Khorezm',
                        'Navoi',
                        'Namangan',
                        'Samarkand',
                        'Sirdarya',
                        'Surkhandarya',
                        'Tashkent',
                        'Tashkent City',
                        'Remote'
                    ],
                    selected5: null
                }"
                x-init="const dbValue = @js(old('location', $vacancy->location));
                selected5 = locations.includes(dbValue) ? dbValue : null;" class="flex flex-col max-w-full gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Location</label>
                <div class="grid grid-cols-2 mini:grid-cols-3 tab:grid-cols-4 lg:grid-cols-6 content-center object-center">
                    <template x-for="location in locations" :key="location">
                        <div
                            x-text="location"
                            @click="selected5 = location"
                            :class="selected5 === location 
                    ? 'bg-neutral-50 text-black border-neutral-300 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white' 
                    : 'bg-white text-black border-neutral-300 dark:border-neutral-700 dark:bg-[#0a0a0a] dark:text-neutral-300'"
                            class="flex-1 rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
                       focus:outline-2 focus:outline-offset-2 focus:outline-black 
                       transition-colors duration-200 select-none">
                        </div>
                    </template>
                </div>

                <input type="hidden" name="location" :value="selected5">
            </div>

            <div x-data="{ status: '{{ $vacancy->status ?? 'Active' }}' }" class="flex flex-col w-full min-w-[160px] gap-2 text-neutral-600 dark:text-neutral-300">
                <label class="w-fit pl-0.5 text-sm font-bold">Status</label>

                <div class="grid grid-cols-2 lg:flex gap-2">
                    <div
                        @click="status = status === 'Active' ? 'Inactive' : 'Active'"
                        :class="status === 'Active' 
    ? 'bg-green-500 text-white border-green-500 dark:bg-green-600 dark:border-green-600' 
    : 'bg-red-500 text-white border-red-500 dark:bg-red-600 dark:border-red-600'"
                        class="flex-1 flex justify-center items-center rounded-sm border text-center px-2 py-2 text-sm cursor-pointer 
                   focus:outline-2 focus:outline-offset-2 focus:outline-black 
                   transition-colors duration-200 select-none">
                        <span class="flex items-center justify-center w-full">
                            <span x-text="status" class="font-medium"></span>
                        </span>
                    </div>
                </div>

                <input type="hidden" name="status" :value="status">
            </div>

            <button type="submit"
                class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 
                       bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm 
                       text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white 
                       dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                Update the Vacancy
            </button>

        </div>
    </form>

    <!-- {
    selectedDisplay: 'Employer\'s location',
    formats: ['Employer\'s location', 'Remote', 'Hybrid', 'Travel'],
    valueMap: {
        'Employer\'s location': 'Employers location',
        'Remote': 'Remote',
        'Hybrid': 'Hybrid',
        'Travel': 'Travel'
    }
} -->

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Enter the vacancy description in Uzbek here...',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['link', 'image'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        ['clean']
                    ]
                }
            });

            const quill_en = new Quill('#editor_en', {
                theme: 'snow',
                placeholder: 'Enter the vacancy description in English here...',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['link', 'image'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        ['clean']
                    ]
                }
            });

            const quill_jp = new Quill('#editor_jp', {
                theme: 'snow',
                placeholder: 'Enter the vacancy description in Japanese here...',
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        ['link', 'image'],
                        [{
                            list: 'ordered'
                        }, {
                            list: 'bullet'
                        }],
                        ['clean']
                    ]
                }
            });

            const inputUZ = document.getElementById('description');
            const inputEN = document.getElementById('description_en');
            const inputJP = document.getElementById('description_jp');

            const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (isDark) {
                document.querySelector("#editor .ql-editor").style.color = "white";
                document.querySelector("#editor_en .ql-editor").style.color = "white";
                document.querySelector("#editor_jp .ql-editor").style.color = "white";
                const style = document.createElement('style');
                style.innerHTML = `   #editor .ql-editor.ql-blank::before {
                                      color: #9ca3af;
                                  }
                                      #editor_en .ql-editor.ql-blank::before {
                                      color: #9ca3af;
                                  }
                                      #editor_jp .ql-editor.ql-blank::before {
                                      color: #9ca3af;
                                  }`;
                document.head.appendChild(style);
            }

            if (inputUZ.value) {
                quill.root.innerHTML = inputUZ.value;
            }
            if (inputEN.value) {
                quill_en.root.innerHTML = inputEN.value;
            }
            if (inputJP.value) {
                quill_jp.root.innerHTML = inputJP.value;
            }

            quill.on('text-change', function() {
                inputUZ.value = quill.root.innerHTML;
                console.log(quill.root.innerHTML);
            });

            quill_en.on('text-change', function() {
                inputEN.value = quill_en.root.innerHTML;
                console.log(quill_en.root.innerHTML);
            });

            quill_jp.on('text-change', function() {
                inputJP.value = quill_jp.root.innerHTML;
                console.log(quill_jp.root.innerHTML);
            });

            function normalize(quill) {
                const html = quill.root.innerHTML.trim();
                return (html === '<p><br></p>' || html === '<div><br></div>') ? '' : html;
            }

            updatePlaceholder();
            window.addEventListener('resize', updatePlaceholder);

            function updatePlaceholder() {
                const width = window.innerWidth;
                const editorContainer = document.querySelector('#editor .ql-editor');
                const editorContainer_en = document.querySelector('#editor_en .ql-editor');
                const editorContainer_jp = document.querySelector('#editor_jp .ql-editor');

                if (width <= 350) {
                    editorContainer.dataset.placeholder = 'Description in Uzbek...';
                    editorContainer_en.dataset.placeholder = 'Description in English...';
                    editorContainer_jp.dataset.placeholder = 'Description in Japanese...';
                } else {
                    editorContainer.dataset.placeholder = 'Enter the vacancy description in Uzbek here...';
                    editorContainer_en.dataset.placeholder = 'Enter the vacancy description in English here...';
                    editorContainer_jp.dataset.placeholder = 'Enter the vacancy description in Japanese here...';
                }
            }

            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                inputUZ.value = normalize(quill);
                inputEN.value = normalize(quill_en);
                inputJP.value = normalize(quill_jp);

                console.log(inputUZ.value.trim());
                console.log(inputEN.value.trim());
                console.log(inputJP.value.trim());

                // Custom validation
                if (!inputUZ.value.trim()) {
                    alert("Description (UZ) cannot be empty!");
                    quill.focus();
                    e.preventDefault();
                    return false;
                }
                if (!inputEN.value.trim()) {
                    alert("Description (EN) cannot be empty!");
                    quill_en.focus();
                    e.preventDefault();
                    return false;
                }
                if (!inputJP.value.trim()) {
                    alert("Description (JP) cannot be empty!");
                    quill_jp.focus();
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>

    <style>
        .ql-editor.ql-blank::before {
            font-size: 0.875rem;
            /* 14px */
            line-height: 1.25rem;
            white-space: normal;
        }

        /* Mobile */
        @media (max-width: 420px) {
            .ql-editor.ql-blank::before {
                font-size: 0.69rem;
                /* 12px */
                line-height: 1rem;
            }
        }
    </style>
</x-admin.layout>