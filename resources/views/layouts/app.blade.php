<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Topik Bookstore' }}</title>

    {{-- Vite - Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">

    {{-- ================= NAVBAR ================= --}}
    <nav class="bg-white shadow-md fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">

            {{-- Logo --}}
            <a href="/" class="text-xl font-bold text-blue-600">
                Topik Bookstore
            </a>

            {{-- Menu --}}
            <ul class="flex items-center gap-6 font-medium">
                <li><a href="/" class="hover:text-blue-600">Home</a></li>
                <li><a href="/books" class="hover:text-blue-600">Books</a></li>
                <li><a href="/cart" class="hover:text-blue-600">Cart</a></li>
            </ul>

            {{-- Account --}}
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm">Hi, {{ auth()->user()->name }}</span>
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="px-3 py-1 bg-red-500 text-white rounded-md text-sm hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="/login" class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm hover:bg-blue-700">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Spacer biar konten ga ketutup navbar --}}
    <div class="h-20"></div>

    {{-- ================= PAGE CONTENT ================= --}}
    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>


    {{-- ================= FOOTER ================= --}}
    <footer class="bg-gray-900 text-gray-300 py-6 mt-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm">&copy; {{ date('Y') }} Topik Bookstore — All Rights Reserved.</p>
        </div>
    </footer>

</body>
</html>
