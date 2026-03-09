<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $book->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-sm text-gray-600">{{ $book->author?->name ?? 'Unknown Author' }} • {{ $book->category?->name ?? 'Uncategorized' }}</p>
                    <p class="mt-4">{{ $book->description }}</p>
                    <p class="mt-2 text-gray-600">Available copies: {{ $book->quantity }}</p>
                    @if (session('status'))
                        <div class="mt-4 px-3 py-2 bg-green-100 text-green-800 rounded">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="mt-4 px-3 py-2 bg-red-100 text-red-800 rounded">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    <div class="mt-6 flex items-center gap-4">
                        <form method="POST" action="{{ route('reader.like', $book) }}">
                            @csrf
                            <button class="btn {{ $liked ? 'btn-accent' : 'btn-secondary' }}">
                                {{ $liked ? 'Liked' : 'Like' }} ({{ $likesCount }})
                            </button>
                        </form>
                        <form method="POST" action="{{ route('reader.save', $book) }}">
                            @csrf
                            <button class="btn {{ $saved ? 'btn-accent' : 'btn-secondary' }}">
                                {{ $saved ? 'Saved' : 'Save' }} ({{ $savesCount }})
                            </button>
                        </form>
                        <div class="flex items-center gap-2">
                            <div class="flex items-center">
                                <span class="mr-2 text-gray-700">Your rating:</span>
                                <form id="rateForm" method="POST" action="{{ route('reader.rate', $book) }}" class="flex items-center">
                                    @csrf
                                    <input type="hidden" name="rating" id="ratingInput" value="{{ $rating ?? '' }}">
                                    <div id="ratingStars" class="flex items-center">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <button type="button" data-value="{{ $i }}" class="mx-0.5">
                                                <svg class="h-6 w-6 {{ ($rating ?? 0) >= $i ? 'text-accent' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.88 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            </button>
                                        @endfor
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-700">
                            <span>Average rating:</span>
                            <div class="flex items-center">
                                @php $avg = $avgRating ?? 0; @endphp
                                @for ($i = 1; $i <= 5; $i++)
                                    @php $filled = $avg >= $i; @endphp
                                    <svg class="h-5 w-5 {{ $filled ? 'text-accent' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.88 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="ml-2">{{ $avgRating !== null ? $avgRating : 'No ratings yet' }}{{ $ratingVotes ? " ({$ratingVotes})" : '' }}</span>
                        </div>
                        @if ($inReadingList)
                            <form method="POST" action="{{ route('reader.readinglist.remove', $book) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-primary">Remove from Reading List</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('reader.readinglist.add', $book) }}">
                                @csrf
                                <button class="btn btn-secondary">Add to Reading List</button>
                            </form>
                        @endif
                    </div>
                    <script>
                        (function() {
                            const stars = document.querySelectorAll('#ratingStars button');
                            const input = document.getElementById('ratingInput');
                            const form = document.getElementById('rateForm');
                            function updateVisual(value) {
                                stars.forEach(btn => {
                                    const v = parseInt(btn.getAttribute('data-value'));
                                    const svg = btn.querySelector('svg');
                                    if (v <= value) {
                                        svg.classList.remove('text-gray-300');
                                        svg.classList.add('text-yellow-400');
                                    } else {
                                        svg.classList.remove('text-yellow-400');
                                        svg.classList.add('text-gray-300');
                                    }
                                });
                            }
                            stars.forEach(btn => {
                                btn.addEventListener('click', () => {
                                    const value = parseInt(btn.getAttribute('data-value'));
                                    input.value = value;
                                    updateVisual(value);
                                    form.submit();
                                });
                            });
                            const initial = parseInt(input.value || '0');
                            if (!isNaN(initial) && initial > 0) updateVisual(initial);
                        })();
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
