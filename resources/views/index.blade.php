@extends('layouts.app')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Buku Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

@section('content')

{{-- ================= PROMO SECTION ================= --}}
<div class="max-w-7xl mx-auto px-4 mt-8">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Big Banner --}}
        <div class="lg:col-span-2">
            <img 
                src="/storage/promo/promo-big.jpg" 
                class="w-full rounded-2xl shadow-md object-cover"
                style="height: 360px;"
            >
        </div>

        {{-- RIGHT: Two Small Banners --}}
        <div class="flex flex-col gap-6">
            <img 
                src="/storage/promo/promo-small-1.jpg" 
                class="w-full rounded-2xl shadow-md object-cover"
                style="height: 170px;"
            >
            <img 
                src="/storage/promo/promo-small-2.jpg" 
                class="w-full rounded-2xl shadow-md object-cover"
                style="height: 170px;"
            >
        </div>

    </div>

</div>

<br>
<br>
<br>
<br>
<br>

{{-- ================= CATEGORIES ================= --}}
<div class="container mx-auto px-4 max-w-7xl mb-6">
    <h3 class="text-2xl font-bold mb-5 text-gray-800">Popular Genre</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
        @foreach($genres as $genre)
            @php
                // Icon mapping untuk genre (Bahasa Indonesia)
                $icons = [
                    'Fiksi' => '📚',
                    'Fiksi Inspiratif' => '✨',
                    'Non-Fiksi' => '📖',
                    'Novel' => '📕',
                    'Romance' => '💕',
                    'Fantasi' => '🧙',
                    'Fiksi Ilmiah' => '🚀',
                    'Misteri' => '🔍',
                    'Thriller' => '😱',
                    'Horror' => '👻',
                    'Biografi' => '👤',
                    'Sejarah' => '⏳',
                    'Pengembangan Diri' => '💡',
                    'Bisnis' => '💼',
                    'Finansial' => '💰',
                    'Psikologi' => '🧠',
                    'Filsafat' => '🤔',
                    'Puisi' => '✒️',
                    'Anak-anak' => '🧸',
                    'Remaja' => '🌟',
                    'Komik' => '💥',
                    'Memasak' => '🍳',
                    'Perjalanan' => '✈️',
                    'Sains' => '🔬',
                    'Teknologi' => '💻',
                    'Religi' => '🕊️',
                    'Seni' => '🎨',
                    'Inspiratif' => '🌈',
                    'Motivasi' => '🔥',
                    'Sastra' => '📜',
                    'Pendidikan' => '🎓',
                ];
                $icon = $icons[$genre] ?? '📗';
            @endphp
            <a href="{{ route('books.index', ['genre' => $genre]) }}"
               class="flex items-center justify-center gap-2.5 px-6 py-3.5 bg-gradient-to-r from-blue-50 to-blue-100 text-blue-700 rounded-full text-base font-semibold hover:from-blue-100 hover:to-blue-200 hover:shadow-lg transition-all duration-200">
               <span class="text-2xl">{{ $icon }}</span>
               <span>{{ $genre }}</span>
            </a>
        @endforeach
    </div>
</div>


{{-- ================= BOOKS GRID ================= --}}
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <h2 class="text-2xl font-bold text-left mb-8 text-gray-800">New Releases</h2>
    <br>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
        @foreach($books as $book)
        <div class="bg-white rounded-lg shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 cursor-pointer overflow-hidden">
            <!-- Book Cover -->
            <div class="h-64 overflow-hidden bg-gray-100">
                @if($book->cover_image)
                    <img src="{{ asset('storage/books/' . $book->cover_image) }}" 
                         class="w-full h-full object-cover" 
                         alt="{{ $book->title }}">
                @else
                    <img src="https://via.placeholder.com/180x240?text=No+Image" 
                         class="w-full h-full object-cover">
                @endif
            </div>
            
            <!-- Book Info -->
            <div class="p-3">
                <h5 class="font-semibold text-sm text-gray-800 mb-1 line-clamp-2 h-10">
                    {{ $book->title }}
                </h5>
                <p class="text-xs text-gray-500 mb-2 truncate">{{ $book->author }}</p>
                <p class="font-bold text-blue-600 text-sm">
                    Rp{{ number_format($book->price, 0, ',', '.') }}
                </p>
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>

@endsection