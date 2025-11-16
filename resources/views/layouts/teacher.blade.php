<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guru Dashboard | @yield('title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>
<body class="bg-gray-100">

    <div class="flex h-screen">

        <aside class="w-64 bg-gray-800 text-white p-4 space-y-4">
            <div class="text-2xl font-bold text-yellow-400">EduLearn</div>
            <nav class="space-y-2">
                <a href="{{ route('teacher.dashboard') }}" class="block p-2 rounded hover:bg-gray-700 @if(request()->routeIs('teacher.dashboard')) bg-gray-700 font-semibold @endif">
                    Dashboard
                </a>
                <a href="{{ route('teacher.courses') }}" class="block p-2 rounded hover:bg-gray-700 @if(request()->routeIs('teacher.courses')) bg-gray-700 font-semibold @endif">
                    Manajemen Kursus
                </a>
                <a href="{{ route('teacher.students') }}" class="block p-2 rounded hover:bg-gray-700 @if(request()->routeIs('teacher.students')) bg-gray-700 font-semibold @endif">
                    Daftar Siswa
                </a>
                <a href="{{ route('teacher.profile') }}" class="block p-2 rounded hover:bg-gray-700 @if(request()->routeIs('teacher.profile')) bg-gray-700 font-semibold @endif">
                    Profil Saya
                </a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">

            <header class="bg-white shadow p-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-800">@yield('header_title', 'Dashboard Guru')</h1>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Selamat datang, **{{ Auth::user()->name }}**</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-500 hover:text-red-700">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                @yield('content')
            </main>

            <footer class="bg-white shadow p-3 text-center text-sm text-gray-500">
                © {{ date('Y') }} EduLearn. Hak Cipta Dilindungi.
            </footer>

        </div>
    </div>

    @yield('scripts')
</body>
</html>
