<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Category') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block mb-1">Name</label>
                            <input type="text" name="name" class="w-full border rounded p-2" value="{{ $category->name }}" required />
                        </div>
                        <div>
                            <label class="block mb-1">Description</label>
                            <textarea name="description" class="w-full border rounded p-2">{{ $category->description }}</textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('categories.index') }}" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Cancel</a>
                            <button class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
