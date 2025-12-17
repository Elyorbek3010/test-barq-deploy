<x-admin.layout>
    <div class="flex justify-end mb-4">
        <a href="/admin/news/create"
            class="w-auto font-bold text-center px-4 py-2 rounded border border-b-2 border-neutral-300 bg-neutral-50 hover:bg-neutral-200 hover:border-neutral-400 duration-300 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-700 dark:hover:border-neutral-500">
            Create
        </a>
    </div>
    <div class="overflow-hidden w-full overflow-x-auto rounded-sm border border-neutral-300 dark:border-neutral-700">
        <table class="w-full text-left text-sm text-neutral-600 dark:text-neutral-300">
            <thead class="border-b border-neutral-300 bg-neutral-50 text-sm text-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                <tr>
                    <th scope="col" class="p-4">Title</th>
                    <th scope="col" class="p-4">Image</th>
                    <th scope="col" class="p-4">Text</th>
                    <th scope="col" class="p-4">Publication date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-300 dark:divide-neutral-700">
                <!-- @foreach ($news as $new) -->
                <tr>
                    <td class="p-4">2335</td>
                    <td class="p-4">Alice Brown</td>
                    <td class="p-4">alice.brown@gmail.com</td>
                    <td class="p-4"><button type="button" class="whitespace-nowrap rounded-sm bg-transparent p-0.5 font-semibold text-black outline-black hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 active:opacity-100 active:outline-offset-0 dark:text-white dark:outline-white">Edit</button></td>
                </tr>
                <!-- @endforeach -->
            </tbody>
        </table>
    </div>
</x-admin.layout>