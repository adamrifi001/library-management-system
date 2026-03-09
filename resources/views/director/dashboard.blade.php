<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Director Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Books</div>
                        <div class="text-3xl font-bold">{{ $totalBooks }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Authors</div>
                        <div class="text-3xl font-bold">{{ $totalAuthors }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Categories</div>
                        <div class="text-3xl font-bold">{{ $totalCategories }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Readers</div>
                        <div class="text-3xl font-bold">{{ $totalReaders }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Admins</div>
                        <div class="text-3xl font-bold">{{ $totalAdmins }}</div>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="text-gray-500">Active Borrows</div>
                        <div class="text-3xl font-bold">{{ $activeBorrows }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-semibold mb-4">Top Liked Books</h3>
                        <ul>
                            @forelse ($topLiked as $item)
                                <li class="py-2 border-b">{{ $item['book']->title }} — {{ $item['likes'] }} likes</li>
                            @empty
                                <li class="text-gray-500">No data</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-semibold mb-4">Top Saved Books</h3>
                        <ul>
                            @forelse ($topSaved as $item)
                                <li class="py-2 border-b">{{ $item['book']->title }} — {{ $item['saves'] }} saves</li>
                            @empty
                                <li class="text-gray-500">No data</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-semibold mb-4">Top Rated Books</h3>
                        <ul>
                            @forelse ($topRated as $item)
                                <li class="py-2 border-b">{{ $item['book']->title }} — {{ $item['avg_rating'] }} ({{ $item['votes'] }} votes)</li>
                            @empty
                                <li class="text-gray-500">No data</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="font-semibold mb-4">Recent Borrows</h3>
                        <ul>
                            @forelse ($recentBorrows as $borrow)
                                <li class="py-2 border-b">
                                    {{ $borrow->user->name }} borrowed "{{ $borrow->book->title }}" on {{ $borrow->borrow_date?->format('Y-m-d') }}
                                    @if ($borrow->return_date)
                                        — returned {{ $borrow->return_date->format('Y-m-d') }}
                                    @endif
                                </li>
                            @empty
                                <li class="text-gray-500">No recent activity</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
