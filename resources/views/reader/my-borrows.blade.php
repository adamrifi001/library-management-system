<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Borrows') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('reader.myborrows') }}" class="mb-4">
                        <select name="status" class="border rounded p-2">
                            <option value="borrowed" @selected($status === 'borrowed')>Borrowed</option>
                            <option value="returned" @selected($status === 'returned')>Returned</option>
                        </select>
                        <button class="ml-2 px-4 py-2 rounded font-semibold text-white transition-colors" style="background-color: #000000;">Filter</button>
                    </form>
                    @if ($borrows->count() === 0)
                        <div class="text-gray-700">No borrows found.</div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($borrows as $borrow)
                                <div class="card p-4">
                                    <h3 class="font-semibold text-lg">{{ $borrow->book->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $borrow->book->author?->name ?? 'Unknown Author' }} • {{ $borrow->book->category?->name ?? 'Uncategorized' }}</p>
                                    <p class="mt-2 text-gray-800">{{ Str::limit($borrow->book->description, 160) }}</p>
                                    <div class="mt-3 text-sm text-gray-700">
                                        <span class="mr-4 font-medium">Borrowed:</span> {{ optional($borrow->borrow_date)->toDateString() }}
                                        @if ($borrow->status === 'returned')
                                            <span class="ml-4 font-medium">Returned:</span> {{ optional($borrow->return_date)->toDateString() }}
                                        @endif
                                    </div>
                                    <div class="mt-4 flex justify-between items-center">
                                        <span class="badge {{ $borrow->status === 'borrowed' ? 'bg-secondary text-black' : 'bg-gray-200 text-gray-700' }}">
                                            {{ ucfirst($borrow->status) }}
                                        </span>
                                        <a href="{{ route('catalog.show', $borrow->book) }}" class="px-3 py-1 bg-black text-white text-sm rounded hover:bg-gray-800 transition-colors">View Details</a>
                                     </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $borrows->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
