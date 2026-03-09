<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reading List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($books->count() === 0)
                        <div class="text-gray-700">No books in your reading list.</div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach ($books as $book)
                                <div class="card p-4 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-semibold text-lg">{{ $book->title }}</h3>
                                        <p class="text-sm text-gray-600 mb-2">{{ $book->author?->name ?? 'Unknown Author' }} • {{ $book->category?->name ?? 'Uncategorized' }}</p>
                                        <p class="text-gray-800 text-sm line-clamp-3">{{ $book->description }}</p>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('catalog.show', $book) }}" class="px-3 py-1 bg-black text-white text-sm rounded hover:bg-gray-800 transition-colors inline-block w-full text-center">View Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $books->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
