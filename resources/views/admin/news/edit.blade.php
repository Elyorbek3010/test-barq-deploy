<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

<x-admin.layout title="Edit the News">

    <form action="{{ route('admin.news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">

            <div class="flex justify-between mb-6 items-center gap-4">
                <h1 class="text-4xl font-semibold dark:text-white">Edit the News</h1>
                <a href="{{ url()->previous() }}"
                    class="inline-flex items-center w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 
          hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900
          dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-icon mr-2">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    Back
                </a>
            </div>

            <!-- Titles -->
            <div class="flex w-full lg:max-w-[50%] flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="textInputDefault" class="w-fit pl-0.5 text-sm font-bold">Title (UZ)</label>
                <input id="textInputDefault" type="text" value="{{ old('title', $news->title) }}"
                    class="w-full rounded-sm border border-neutral-300  px-2 py-2 text-sm 
      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
      disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
      dark:bg-[#0a0a0a] dark:focus-visible:outline-white"
                    name="title" placeholder="Enter title (UZ)" autocomplete="title" />
                @error('title')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex w-full lg:max-w-[50%] flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="textInputDefault" class="w-fit pl-0.5 text-sm font-bold">Title (EN)</label>
                <input id="textInputDefault" type="text" value="{{ old('title_en', $news->title_en) }}"
                    class="w-full rounded-sm border border-neutral-300  px-2 py-2 text-sm 
      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
      disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
      dark:bg-[#0a0a0a] dark:focus-visible:outline-white"
                    name="title_en" placeholder="Enter title (EN)" autocomplete="title" />
                @error('title_en')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Title input -->
            <div class="flex w-full lg:max-w-[50%] flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="textInputDefault" class="w-fit pl-0.5 text-sm font-bold">Title (JP)</label>
                <input id="textInputDefault" type="text" value="{{ old('title_jp', $news->title_jp) }}"
                    class="w-full rounded-sm border border-neutral-300  px-2 py-2 text-sm 
      focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
      disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
      dark:bg-[#0a0a0a] dark:focus-visible:outline-white"
                    name="title_jp" placeholder="Enter title (JP)" autocomplete="title" />
                @error('title_jp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Category -->
            <div class="relative flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="category_id" class="w-fit pl-0.5 text-sm font-bold">Category</label>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="absolute pointer-events-none right-4 top-8 size-5">
                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
                <select id="category_id" name="category_id" class="w-full appearance-none rounded-sm border border-neutral-300 bg-neutral-50 px-4 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 dark:bg-neutral-900/50 dark:focus-visible:outline-white">
                    <option selected disabled>-- Please Select -- </option>
                    @foreach(App\Models\NewsCategory::where('is_active', true)->get() as $category)
                    <option value="{{ $category->id }}" value="{{ $category->id }}" @selected(old('category_id', $news->category_id ?? '') == $category->id)>{{ $category->name_en }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Image upload -->
            <div class="flex w-full max-w-xl flex-col gap-1 text-center">
                <span class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Image</span>
                <div class="flex w-full flex-col items-center justify-center gap-2 rounded-sm border border-dashed 
                border-neutral-300 p-8 text-neutral-600 dark:border-neutral-700 dark:text-neutral-300">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                        fill="currentColor" class="w-12 h-12 opacity-75">
                        <path fill-rule="evenodd" d="M10.5 3.75a6 6 0 0 0-5.98 6.496A5.25 5.25 0 0 0 6.75 20.25H18a4.5 4.5 0 0 0 2.206-8.423 
                  3.75 3.75 0 0 0-4.133-4.303A6.001 6.001 0 0 0 10.5 3.75Zm2.03 5.47a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 1 0 1.06 1.06l1.72-1.72v4.94a.75.75 0 0 0 1.5 0v-4.94l1.72 1.72a.75.75 0 1 0 1.06-1.06l-3-3Z" clip-rule="evenodd" />
                    </svg>
                    <div class="group">
                        <label for="fileInputDragDrop" class="font-medium text-black group-focus-within:underline dark:text-white hover:underline hover:cursor-pointer">
                            <input id="fileInputDragDrop" type="file" name="image" class="sr-only" aria-describedby="validFileFormats" />
                            Browse
                        </label>
                        or drag and drop here
                    </div>
                    <small id="validFileFormats">PNG, JPG, WebP - Max 5MB</small>
                </div>
            </div>

            <!-- Quill editors -->
            <div class="flex flex-col gap-1">
                <label for="editor" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Content (UZ)</label>
                <div id="editor"></div>
                <input type="hidden" name="body" id="body" value="{{ old('body', $body) }}">
                @error('body')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="editor_en" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Content (EN)</label>
                <div id="editor_en"></div>
                <input type="hidden" name="body_en" id="body_en" value="{{ old('body_en', $body_en) }}">
                @error('body_en')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-1">
                <label for="editor_jp" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Content (JP)</label>
                <div id="editor_jp"></div>
                <input type="hidden" name="body_jp" id="body_jp" value="{{ old('body_jp', $body_jp) }}"">
                @error('body_jp')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <button type="submit"
                class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 
           bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm 
           text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white 
           dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                Update the News
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Enter news content in Uzbek here...',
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
                placeholder: 'Enter news content in English here...',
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
                placeholder: 'Enter news content in Japanese here...',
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

            const bodyInput = document.querySelector('#body');
            const bodyInput_en = document.querySelector('#body_en');
            const bodyInput_jp = document.querySelector('#body_jp');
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

            if (bodyInput.value) {
                quill.root.innerHTML = bodyInput.value;
            }
            if (bodyInput_en.value) {
                quill_en.root.innerHTML = bodyInput_en.value;
            }
            if (bodyInput_jp.value) {
                quill_jp.root.innerHTML = bodyInput_jp.value;
            }

            quill.on('text-change', function() {
                bodyInput.value = quill.root.innerHTML;
                console.log(quill.root.innerHTML);
            });

            quill_en.on('text-change', function() {
                bodyInput_en.value = quill_en.root.innerHTML;
                console.log(quill_en.root.innerHTML);
            });

            quill_jp.on('text-change', function() {
                bodyInput_jp.value = quill_jp.root.innerHTML;
                console.log(quill_jp.root.innerHTML);
            });

            function getQuillContent(quill) {
                const html = quill.root.innerHTML.trim();
                return (html === '<p><br></p>' || html === '<div><br></div>') ? '' : html;
            }

            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                bodyInput.value = getQuillContent(quill);
                bodyInput_en.value = getQuillContent(quill_en);
                bodyInput_jp.value = getQuillContent(quill_jp);

                console.log(bodyInput.value.trim());
                console.log(bodyInput_en.value.trim());
                console.log(bodyInput_jp.value.trim());

                // Custom validation
                if (!bodyInput.value.trim()) {
                    alert("Content (UZ) cannot be empty!");
                    quill.focus();
                    e.preventDefault();
                    return false;
                }
                if (!bodyInput_en.value.trim()) {
                    alert("Content (EN) cannot be empty!");
                    quill_en.focus();
                    e.preventDefault();
                    return false;
                }
                if (!bodyInput_jp.value.trim()) {
                    alert("Content (JP) cannot be empty!");
                    quill_jp.focus();
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>

</x-admin.layout>