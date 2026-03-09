<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card-accent">
                    <div class="p-6">
                        <div class="text-sm text-gray-600">Books</div>
                        <div class="mt-1 text-3xl font-semibold">{{ $totalBooks }}</div>
                    </div>
                </div>
                <div class="card-accent">
                    <div class="p-6">
                        <div class="text-sm text-gray-600">Authors</div>
                        <div class="mt-1 text-3xl font-semibold">{{ $totalAuthors }}</div>
                    </div>
                </div>
                <div class="card-accent">
                    <div class="p-6">
                        <div class="text-sm text-gray-600">Readers</div>
                        <div class="mt-1 text-3xl font-semibold">{{ $totalReaders }}</div>
                    </div>
                </div>
                <div class="card-accent">
                    <div class="p-6">
                        <div class="text-sm text-gray-600">Active Borrows</div>
                        <div class="mt-1 text-3xl font-semibold">{{ $activeBorrows }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="card-accent">
                    <div class="p-6">
                        <h3 class="heading text-xl mb-4">Top Liked Books</h3>
                        <div class="overflow-hidden rounded-lg">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>Book Title</th>
                                        <th>Likes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topLiked as $item)
                                        <tr>
                                            <td>{{ $item['book']->title }}</td>
                                            <td>{{ $item['likes'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="text-gray-500">No data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-accent">
                    <div class="p-6">
                        <h3 class="heading text-xl mb-4">Top Saved Books</h3>
                        <div class="overflow-hidden rounded-lg">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>Book Title</th>
                                        <th>Saves</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topSaved as $item)
                                        <tr>
                                            <td>{{ $item['book']->title }}</td>
                                            <td>{{ $item['saves'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="text-gray-500">No data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <div class="card-accent">
                    <div class="p-6">
                        <h3 class="heading text-xl mb-4">Top Rated Books</h3>
                        <div class="overflow-hidden rounded-lg">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>Book Title</th>
                                        <th>Avg. Rating</th>
                                        <th>Votes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($topRated as $item)
                                        <tr>
                                            <td>{{ $item['book']->title }}</td>
                                            <td>{{ $item['avg_rating'] }}</td>
                                            <td>{{ $item['votes'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-gray-500">No data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-accent">
                    <div class="p-6">
                        <h3 class="heading text-xl mb-4">Recent Borrows</h3>
                        <div class="overflow-hidden rounded-lg">
                            <table class="table-modern">
                                <thead>
                                    <tr>
                                        <th>Book Title</th>
                                        <th>User Name</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentBorrows as $borrow)
                                        <tr>
                                            <td>{{ $borrow->book->title }}</td>
                                            <td>{{ $borrow->user->name }}</td>
                                            <td>{{ $borrow->borrow_date?->format('Y-m-d') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-gray-500">No recent activity</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
