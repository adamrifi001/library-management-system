<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Readers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-semibold">Readers</h3>
                <a href="{{ route('readers.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">
                    New Reader
                </a>
            </div>
            <div class="mb-6">
                <form method="GET" action="{{ route('readers.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search by reader name" class="w-full border rounded p-2" />
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded">Filter</button>
                        <a href="{{ route('readers.index') }}" class="px-4 py-2 border rounded">Reset</a>
                    </div>
                </form>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('status'))
                        <div class="mb-6 px-4 py-3 bg-green-100 text-green-800 rounded">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-6 px-4 py-3 bg-red-100 text-red-800 rounded">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="overflow-x-auto">
                    <table class="w-full min-w-full table-fixed border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-center px-4 py-3 w-2/5">Name</th>
                                <th class="text-center px-4 py-3 w-2/5">Email</th>
                                <th class="text-center px-4 py-3 w-1/5">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($readers as $reader)
                                <tr class="border-t even:bg-gray-50">
                                    <td class="text-center px-4 py-3 text-base break-words w-2/5">{{ $reader->name }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words w-2/5">{{ $reader->email }}</td>
                                    <td class="text-center px-4 py-3 w-1/5">
                                        <div class="inline-flex items-center justify-center gap-3">
                                            <a href="{{ route('readers.edit', $reader) }}" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-700 text-white shadow-sm">Edit</a>
                                            <form method="POST" action="{{ route('readers.destroy', $reader) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="px-3 py-1.5 rounded bg-red-600 hover:bg-red-700 text-white shadow-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-3 text-gray-600 text-center" colspan="3">No readers yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    <div class="mt-4">
                        {{ $readers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
