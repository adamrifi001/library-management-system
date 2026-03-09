<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('books.update', $book) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block mb-1">Title</label>
                            <input type="text" name="title" class="w-full border rounded p-2" value="{{ $book->title }}" required />
                        </div>
                        <div>
                            <label class="block mb-1">Description</label>
                            <textarea name="description" class="w-full border rounded p-2" required>{{ $book->description }}</textarea>
                        </div>
                        <div>
                            <label class="block mb-1">Quantity</label>
                            <input type="number" name="quantity" class="w-full border rounded p-2" min="0" value="{{ $book->quantity }}" required />
                        </div>
                        <div>
                            <label class="block mb-1">Author</label>
                            <select name="author_id" class="w-full border rounded p-2" required>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}" @selected($book->author_id == $author->id)>{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-1">Category</label>
                            <select name="category_id" class="w-full border rounded p-2" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($book->category_id == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('books.index') }}" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Cancel</a>
                            <button class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
