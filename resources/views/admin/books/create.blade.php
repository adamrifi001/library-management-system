<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('books.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block mb-1">Title</label>
                            <input type="text" name="title" class="w-full border rounded p-2" required />
                        </div>
                        <div>
                            <label class="block mb-1">Description</label>
                            <textarea name="description" class="w-full border rounded p-2" required></textarea>
                        </div>
                        <div>
                            <label class="block mb-1">Quantity</label>
                            <input type="number" name="quantity" class="w-full border rounded p-2" min="0" required />
                        </div>
                        <div>
                            <label class="block mb-1">Author</label>
                            <input id="authorFilter" type="text" class="w-full border rounded p-2 mb-2" placeholder="Type to search authors" />
                            <select id="authorSelect" name="author_id" class="w-full border rounded p-2" required>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1">Category</label>
                            <input id="categoryFilter" type="text" class="w-full border rounded p-2 mb-2" placeholder="Type to search categories" />
                            <select id="categorySelect" name="category_id" class="w-full border rounded p-2" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('books.index') }}" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Cancel</a>
                            <button class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var authorFilter = document.getElementById('authorFilter');
            var authorSelect = document.getElementById('authorSelect');
            var authorOptions = Array.prototype.slice.call(authorSelect.options).map(function (o) { return { value: o.value, text: o.text }; });
            authorFilter.addEventListener('input', function () {
                var q = authorFilter.value.toLowerCase();
                var selected = authorSelect.value;
                authorSelect.innerHTML = '';
                authorOptions.filter(function (o) { return o.text.toLowerCase().indexOf(q) !== -1; }).forEach(function (o) {
                    var opt = document.createElement('option');
                    opt.value = o.value;
                    opt.text = o.text;
                    authorSelect.add(opt);
                });
                authorSelect.value = selected;
            });

            var categoryFilter = document.getElementById('categoryFilter');
            var categorySelect = document.getElementById('categorySelect');
            var categoryOptions = Array.prototype.slice.call(categorySelect.options).map(function (o) { return { value: o.value, text: o.text }; });
            categoryFilter.addEventListener('input', function () {
                var q = categoryFilter.value.toLowerCase();
                var selected = categorySelect.value;
                categorySelect.innerHTML = '';
                categoryOptions.filter(function (o) { return o.text.toLowerCase().indexOf(q) !== -1; }).forEach(function (o) {
                    var opt = document.createElement('option');
                    opt.value = o.value;
                    opt.text = o.text;
                    categorySelect.add(opt);
                });
                categorySelect.value = selected;
            });
        });
    </script>
</x-app-layout>
