<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">

<x-admin.layout>
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="flex flex-col gap-6 p-4 max-w-4xl mx-auto">

            <!-- Title input -->
            <div class="flex w-full max-w-xs flex-col gap-1 text-neutral-600 dark:text-neutral-300">
                <label for="textInputDefault" class="w-fit pl-0.5 text-sm font-bold">Title</label>
                <input id="textInputDefault" type="text"
                    class="w-full rounded-sm border border-neutral-300  px-2 py-2 text-sm 
                  focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-black 
                  disabled:cursor-not-allowed disabled:opacity-75 dark:border-neutral-700 
                  dark:bg-[#0a0a0a] dark:focus-visible:outline-white"
                    name="title" placeholder="Enter title" autocomplete="title" />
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
                        <label for="fileInputDragDrop" class="font-medium text-black group-focus-within:underline dark:text-white">
                            <input id="fileInputDragDrop" type="file" name="image" class="sr-only" aria-describedby="validFileFormats" />
                            Browse
                        </label>
                        or drag and drop here
                    </div>
                    <small id="validFileFormats">PNG, JPG, WebP - Max 5MB</small>
                </div>
            </div>

            <!-- Quill editor -->
            <div class="flex flex-col gap-1">
                <label for="editor" class="w-fit pl-0.5 text-sm font-bold text-neutral-600 dark:text-neutral-300">Content</label>
                <div id="editor"></div>
                <input type="hidden" name="body" id="body">
            </div>

            <button type="submit"
                class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 
           bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm 
           text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white 
           dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
                Create News
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quill = new Quill('#editor', {
                theme: 'snow',
                placeholder: 'Enter news content here...',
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

            const isDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (isDark) {
                document.querySelector(".ql-editor").style.color = "white";
                const style = document.createElement('style');
                style.innerHTML = `
            .ql-editor.ql-blank::before { color: #9ca3af; }
        `;
                document.head.appendChild(style);
            }

            quill.on('text-change', function() {
                bodyInput.value = quill.root.innerHTML; // hidden inputga yozish
                console.log('Current editor content:', bodyInput.value); // console log
            });

            // Form submit uchun (qo‘shimcha xavfsizlik)
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                bodyInput.value = quill.root.innerHTML;
            });
        });
    </script>

</x-admin.layout>