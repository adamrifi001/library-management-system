<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Borrow') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('borrows.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Reader</label>
                            <input id="readerFilter" type="text" class="mt-1 block w-full border-gray-300 rounded p-2 mb-2" placeholder="Type to search readers" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded">
                                @foreach ($readers as $reader)
                                    <option value="{{ $reader->id }}">{{ $reader->name }} ({{ $reader->email }})</option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="book_id" class="block text-sm font-medium text-gray-700">Book</label>
                            <input id="bookFilter" type="text" class="mt-1 block w-full border-gray-300 rounded p-2 mb-2" placeholder="Type to search books" />
                            <select id="book_id" name="book_id" class="mt-1 block w-full border-gray-300 rounded">
                                @foreach ($books as $book)
                                    <option value="{{ $book->id }}">{{ $book->title }} (Available: {{ $book->quantity }})</option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="borrow_date" class="block text-sm font-medium text-gray-700">Borrow Date</label>
                            <input id="borrow_date" name="borrow_date" type="date" value="{{ now()->toDateString() }}" class="mt-1 block w-full border-gray-300 rounded" />
                            @error('borrow_date')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <a href="{{ route('borrows.index') }}" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Cancel</a>
                            <button type="submit" class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Create Borrow</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var readerFilter = document.getElementById('readerFilter');
            var readerSelect = document.getElementById('user_id');
            var readerOptions = Array.prototype.slice.call(readerSelect.options).map(function (o) { return { value: o.value, text: o.text }; });
            readerFilter.addEventListener('input', function () {
                var q = readerFilter.value.toLowerCase();
                var selected = readerSelect.value;
                readerSelect.innerHTML = '';
                readerOptions.filter(function (o) { return o.text.toLowerCase().indexOf(q) !== -1; }).forEach(function (o) {
                    var opt = document.createElement('option');
                    opt.value = o.value;
                    opt.text = o.text;
                    readerSelect.add(opt);
                });
                readerSelect.value = selected;
            });

            var bookFilter = document.getElementById('bookFilter');
            var bookSelect = document.getElementById('book_id');
            var bookOptions = Array.prototype.slice.call(bookSelect.options).map(function (o) { return { value: o.value, text: o.text }; });
            bookFilter.addEventListener('input', function () {
                var q = bookFilter.value.toLowerCase();
                var selected = bookSelect.value;
                bookSelect.innerHTML = '';
                bookOptions.filter(function (o) { return o.text.toLowerCase().indexOf(q) !== -1; }).forEach(function (o) {
                    var opt = document.createElement('option');
                    opt.value = o.value;
                    opt.text = o.text;
                    bookSelect.add(opt);
                });
                bookSelect.value = selected;
            });
        });
    </script>
</x-app-layout>
