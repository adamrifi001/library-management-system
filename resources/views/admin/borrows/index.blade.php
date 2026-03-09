<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Borrows') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-semibold">Borrows</h3>
                <a href="{{ route('borrows.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">New Borrow</a>
                <form method="GET" action="{{ route('borrows.index') }}" class="flex items-end gap-3">
                    <div>
                        <label class="block text-sm">Status</label>
                        <select name="status" class="border rounded p-1">
                            <option value="">Any</option>
                            <option value="borrowed" @selected(($status ?? '') === 'borrowed')>Borrowed</option>
                            <option value="returned" @selected(($status ?? '') === 'returned')>Returned</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Reader</label>
                        <select name="reader_id" class="border rounded p-1">
                            <option value="">Any</option>
                            @foreach ($readers as $reader)
                                <option value="{{ $reader->id }}" @selected(($readerId ?? null) == $reader->id)>{{ $reader->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Book</label>
                        <select name="book_id" class="border rounded p-1">
                            <option value="">Any</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" @selected(($bookId ?? null) == $book->id)>{{ $book->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm">Borrow From</label>
                        <input type="date" name="borrow_from" value="{{ $borrowFrom ?? '' }}" class="border rounded p-1" />
                    </div>
                    <div>
                        <label class="block text-sm">Borrow To</label>
                        <input type="date" name="borrow_to" value="{{ $borrowTo ?? '' }}" class="border rounded p-1" />
                    </div>
                    <div class="flex items-center gap-2">
                        <button class="px-3 py-1 bg-gray-800 text-white rounded">Filter</button>
                        <a href="{{ route('borrows.index') }}" class="px-3 py-1 border rounded">Reset</a>
                    </div>
                </form>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="mb-4 px-3 py-2 bg-green-100 text-green-800 rounded">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 px-3 py-2 bg-red-100 text-red-800 rounded">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <table class="w-full min-w-full table-fixed border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-center px-4 py-3">Reader</th>
                                <th class="text-center px-4 py-3">Book</th>
                                <th class="text-center px-4 py-3">Borrowed</th>
                                <th class="text-center px-4 py-3">Returned</th>
                                <th class="text-center px-4 py-3">Status</th>
                                <th class="text-center px-4 py-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($borrows as $borrow)
                                <tr class="border-t even:bg-gray-50">
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $borrow->user->name }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $borrow->book->title }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $borrow->borrow_date?->format('Y-m-d') }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words">{{ $borrow->return_date?->format('Y-m-d') }}</td>
                                    <td class="text-center px-4 py-3">
                                        @if ($borrow->status === 'borrowed')
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-sm">Borrowed</span>
                                        @else
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Returned</span>
                                        @endif
                                    </td>
                                    <td class="text-center px-4 py-3">
                                        <div class="inline-flex items-center justify-center gap-3">
                                            @if ($borrow->status === 'borrowed')
                                                <form method="POST" action="{{ route('borrows.update', $borrow) }}" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="action" value="return" />
                                                    <button class="px-3 py-1.5 rounded bg-green-600 hover:bg-green-700 text-white shadow-sm">Mark Returned</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('borrows.destroy', $borrow) }}" class="inline">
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
                        {{ $borrows->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
