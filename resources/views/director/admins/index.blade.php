<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Admins') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-2xl font-semibold">Admins</h3>
                <a href="{{ route('director.admins.create') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md shadow-sm ring-1 ring-green-700">
                    New Admin
                </a>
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
                            @forelse ($admins as $admin)
                                <tr class="border-t even:bg-gray-50">
                                    <td class="text-center px-4 py-3 text-base break-words w-2/5">{{ $admin->name }}</td>
                                    <td class="text-center px-4 py-3 text-base break-words w-2/5">{{ $admin->email }}</td>
                                    <td class="text-center px-4 py-3 w-1/5">
                                        <form method="POST" action="{{ route('director.admins.destroy', $admin) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-3 py-1.5 rounded bg-red-600 hover:bg-red-700 text-white shadow-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-4 py-3 text-gray-600" colspan="3">No admins yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    </div>
                    <div class="mt-4">
                        {{ $admins->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
