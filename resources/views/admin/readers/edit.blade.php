<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Reader') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('readers.update', $reader) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block mb-1">Name</label>
                            <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $reader->name) }}" required />
                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block mb-1">Email</label>
                            <input type="email" name="email" class="w-full border rounded p-2" value="{{ old('email', $reader->email) }}" required />
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block mb-1">New Password (optional)</label>
                            <input type="password" name="password" class="w-full border rounded p-2" />
                            @error('password')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="{{ route('readers.index') }}" class="inline-flex items-center justify-center px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Cancel</a>
                            <button class="px-5 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

