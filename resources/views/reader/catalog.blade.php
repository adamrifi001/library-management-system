<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catalog') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('catalog.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="md:col-span-2">
                            <input type="text" name="q" value="{{ $q }}" placeholder="Search title or author name" class="w-full border rounded p-2 focus:ring-black focus:border-black" />
                        </div>
                        <div>
                            <select name="category_id" class="w-full border rounded p-2 focus:ring-black focus:border-black">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button class="px-4 py-2 rounded font-semibold text-white transition-colors" style="background-color: #000000;">Filter</button>
                        </div>
                    </form>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($books as $book)
                            <div class="card p-4 flex flex-col justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg">{{ $book->title }}</h3>
                                    <p class="text-sm text-gray-600 mb-2">{{ $book->author?->name ?? 'Unknown Author' }} • {{ $book->category?->name ?? 'Uncategorized' }}</p>
                                    <p class="text-gray-800 text-sm line-clamp-3">{{ $book->description }}</p>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('catalog.show', $book) }}" class="btn btn-secondary w-full justify-center">View Details</a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $books->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
