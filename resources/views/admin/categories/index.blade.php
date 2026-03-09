<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-semibold">Categories</h3>
                <a href="{{ route('categories.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">
                    New Category
                </a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full min-w-full table-fixed border-collapse">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="text-center px-4 py-3 w-3/5">Name</th>
                                <th class="text-center px-4 py-3 w-2/5">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr class="border-t even:bg-gray-50">
                                    <td class="text-center px-4 py-3 text-base break-words w-3/5">{{ $category->name }}</td>
                                    <td class="text-center px-4 py-3 w-2/5">
                                        <div class="inline-flex items-center justify-center gap-3">
                                            <a href="{{ route('categories.edit', $category) }}" class="px-3 py-1.5 rounded bg-blue-600 hover:bg-blue-700 text-white shadow-sm">Edit</a>
                                            <form method="POST" action="{{ route('categories.destroy', $category) }}" class="inline">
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
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
