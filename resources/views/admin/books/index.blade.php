<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Books') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-semibold">Books</h3>
                <a href="{{ route('books.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">
                    New Book
                </a>
            </div>
            <div class="mb-6">
                <form method="GET" action="{{ route('books.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <input type="text" name="q" value="{{ $q }}" placeholder="Search title or description" class="w-full border rounded p-2" />
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded">Filter</button>
                        <a href="{{ route('books.index') }}" class="px-4 py-2 border rounded">Reset</a>
                    </div>
                </form>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full min-w-full table-fixed border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-center px-4 py-3">Title</th>
                                <th class="text-center px-4 py-3">Author</th>
                                <th class="text-center px-4 py-3">Category</th>
                                <th class="text-center px-4 py-3">Quantity</th>
                                <th class="text-center px-4 py-3">Likes</th>
                                <th class="text-center px-4 py-3">Saves</th>
                                <th class="text-center px-4 py-3">Rating</th>
                                <th class="text-center px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                <tr class="border-t even:bg-gray-50">
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->title }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->author->name }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->category->name }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->quantity }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->likes_count }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $book->saves_count }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">
                                        {{ is_null($book->avg_rating) ? '—' : number_format($book->avg_rating, 2) }}
                                    </td>
                                    <td class="text-center px-4 py-3">
                                        <div class="inline-flex items-center justify-center gap-3">
                                            <a href="{{ route('books.edit', $book) }}" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-700 text-white shadow-sm">Edit</a>
                                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-3 py-1.5 rounded bg-red-600 hover:bg-red-700 text-white shadow-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $books->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
