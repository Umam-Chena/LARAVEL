@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">

    {{-- HEADER --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">All Books</h1>
        <p class="text-gray-600 mt-1">Discover your next favorite book</p>
    </div>

    {{-- SEARCH BAR & FILTER BUTTON --}}
    <div class="bg-white rounded-lg shadow p-4 mb-8">
        <form method="GET" action="" id="searchForm" class="flex flex-col md:flex-row gap-3">
            
            {{-- SEARCH INPUT --}}
            <div class="flex-1 relative">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search books, authors..." 
                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            {{-- FILTER BUTTON --}}
            <button 
                type="button"
                onclick="toggleFilterModal()"
                class="flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 border border-gray-300 rounded-lg font-medium transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                Filters
                @if(request()->hasAny(['genre', 'author', 'price_min', 'price_max']))
                <span class="bg-blue-600 text-white text-xs px-2 py-0.5 rounded-full">
                    {{ collect([request('genre'), request('author'), request('price_min'), request('price_max')])->filter()->count() }}
                </span>
                @endif
            </button>

            {{-- SEARCH BUTTON --}}
            <button 
                type="submit"
                class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition"
            >
                Search
            </button>

            {{-- CLEAR BUTTON (if filters applied) --}}
            @if(request()->hasAny(['search', 'genre', 'author', 'price_min', 'price_max']))
            <a 
                href="{{ url('/books') }}" 
                class="px-6 py-3 bg-red-50 hover:bg-red-100 text-red-600 font-medium rounded-lg transition flex items-center justify-center"
            >
                Clear
            </a>
            @endif

            {{-- HIDDEN FILTER INPUTS (for form submission) --}}
            <input type="hidden" name="genre" id="hiddenGenre" value="{{ request('genre') }}">
            <input type="hidden" name="author" id="hiddenAuthor" value="{{ request('author') }}">
            <input type="hidden" name="price_min" id="hiddenPriceMin" value="{{ request('price_min') }}">
            <input type="hidden" name="price_max" id="hiddenPriceMax" value="{{ request('price_max') }}">

        </form>
    </div>

    {{-- FILTER MODAL OVERLAY --}}
    <div id="filterModal" class="hidden fixed inset-0 bg-black bg-opacity-0 z-50 flex items-center justify-center p-4 transition-all duration-300">
        <div id="filterModalContent" class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform scale-95 opacity-0 transition-all duration-300">
            
            {{-- MODAL HEADER --}}
            <div class="sticky top-0 bg-white border-b px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-800">Filter Books</h3>
                <button 
                    type="button"
                    onclick="toggleFilterModal()"
                    class="text-gray-500 hover:text-gray-700 transition"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- MODAL CONTENT --}}
            <div class="p-6">
                
                {{-- Genre Filter --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Genre</label>
                    <select id="genreSelect" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Genres</option>
                        @foreach ($genres as $g)
                            <option value="{{ $g->genre }}" {{ request('genre') == $g->genre ? 'selected' : '' }}>
                                {{ $g->genre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Author Filter --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Author</label>
                    <select id="authorSelect" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Authors</option>
                        @foreach ($authors as $a)
                            <option value="{{ $a->author }}" {{ request('author') == $a->author ? 'selected' : '' }}>
                                {{ $a->author }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Price Range --}}
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Price Range</label>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <input 
                                type="number" 
                                id="priceMinInput"
                                value="{{ request('price_min') }}"
                                placeholder="Min Price" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>
                        <div>
                            <input 
                                type="number" 
                                id="priceMaxInput"
                                value="{{ request('price_max') }}"
                                placeholder="Max Price" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                        </div>
                    </div>
                </div>

            </div>

            {{-- MODAL FOOTER --}}
            <div class="sticky bottom-0 bg-gray-50 border-t px-6 py-4 flex gap-3">
                <button 
                    type="button"
                    onclick="clearFilters()"
                    class="flex-1 px-6 py-3 bg-white border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition"
                >
                    Clear Filters
                </button>
                <button 
                    type="button"
                    onclick="applyFilters()"
                    class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition"
                >
                    Apply Filters
                </button>
            </div>

        </div>
    </div>

    {{-- RESULTS INFO --}}
    @if(request()->hasAny(['search', 'genre', 'author', 'price_min', 'price_max']))
    <div class="mb-4 text-sm text-gray-600">
        Found <strong>{{ $books->total() }}</strong> books
        @if(request('search'))
            for "<strong>{{ request('search') }}</strong>"
        @endif
    </div>
    @endif

    {{-- BOOKS GRID --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        
        @forelse($books as $book)
        <div class="bg-white rounded-lg shadow hover:shadow-xl transition duration-300 overflow-hidden group">
            
            {{-- Cover Image --}}
            <div class="h-64 bg-gray-100 overflow-hidden">
                @if($book->cover_image)
                    <img 
                        src="{{ asset('storage/books/'.$book->cover_image) }}" 
                        alt="{{ $book->title }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                    >
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Book Info --}}
            <div class="p-4">
                <h3 class="font-semibold text-sm text-gray-800 mb-2 line-clamp-2 min-h-[40px]">
                    {{ $book->title }}
                </h3>
                <p class="text-xs text-gray-500 mb-2 truncate">
                    {{ $book->author }}
                </p>
                <div class="flex items-center justify-between mb-3">
                    <p class="font-bold text-blue-600">
                        Rp{{ number_format($book->price, 0, ',', '.') }}
                    </p>
                    @if($book->stock > 0)
                        <span class="text-xs text-green-600 font-medium">In Stock</span>
                    @else
                        <span class="text-xs text-red-600 font-medium">Out of Stock</span>
                    @endif
                </div>
                <span class="inline-block text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">
                    {{ $book->genre }}
                </span>
            </div>

        </div>
        @empty
        
        {{-- EMPTY STATE --}}
        <div class="col-span-full text-center py-12">
            <svg class="w-20 h-20 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">No Books Found</h3>
            <p class="text-gray-500 mb-4">Try adjusting your filters</p>
            <a href="{{ url('/books') }}" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                Reset Filters
            </a>
        </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    @if($books->hasPages())
    <div class="mt-8">
        {{ $books->appends(request()->query())->links() }}
    </div>
    @endif

</div>

{{-- JAVASCRIPT FOR FILTER MODAL --}}
<script>
function toggleFilterModal() {
    const modal = document.getElementById('filterModal');
    const modalContent = document.getElementById('filterModalContent');
    
    if (modal.classList.contains('hidden')) {
        // Show modal
        modal.classList.remove('hidden');
        // Trigger animation after a small delay
        setTimeout(() => {
            modal.classList.remove('bg-opacity-0');
            modal.classList.add('bg-opacity-50');
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    } else {
        // Hide modal with animation
        modal.classList.remove('bg-opacity-50');
        modal.classList.add('bg-opacity-0');
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        // Wait for animation to finish before hiding
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
}

function applyFilters() {
    // Get values from modal inputs
    const genre = document.getElementById('genreSelect').value;
    const author = document.getElementById('authorSelect').value;
    const priceMin = document.getElementById('priceMinInput').value;
    const priceMax = document.getElementById('priceMaxInput').value;

    // Set hidden form inputs
    document.getElementById('hiddenGenre').value = genre;
    document.getElementById('hiddenAuthor').value = author;
    document.getElementById('hiddenPriceMin').value = priceMin;
    document.getElementById('hiddenPriceMax').value = priceMax;

    // Close modal
    toggleFilterModal();

    // Submit form
    document.getElementById('searchForm').submit();
}

function clearFilters() {
    // Clear all filter inputs in modal
    document.getElementById('genreSelect').value = '';
    document.getElementById('authorSelect').value = '';
    document.getElementById('priceMinInput').value = '';
    document.getElementById('priceMaxInput').value = '';

    // Clear hidden inputs
    document.getElementById('hiddenGenre').value = '';
    document.getElementById('hiddenAuthor').value = '';
    document.getElementById('hiddenPriceMin').value = '';
    document.getElementById('hiddenPriceMax').value = '';
}

// Close modal when clicking outside
document.getElementById('filterModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        toggleFilterModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('filterModal');
        if (!modal.classList.contains('hidden')) {
            toggleFilterModal();
        }
    }
});
</script>

@endsection