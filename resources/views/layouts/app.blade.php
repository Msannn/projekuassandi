<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SIKAD PMB') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen font-sans">

<nav class="bg-white border-b shadow">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        
        <div class="font-bold text-xl text-gray-800">
            SIKAD PMB
        </div>

        @auth
        <div class="flex items-center gap-6">
            
            {{-- MENU NAVIGASI BERDASARKAN ROLE (Dari Kode 1) --}}
            <div class="hidden md:flex items-center gap-4">
                @role('admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-700 hover:text-blue-600">Dashboard</a>
                    <a href="{{ route('pmb.calon-mahasiswa.index') }}" class="text-sm text-gray-700 hover:text-blue-600">Calon Mahasiswa</a>
                    <a href="{{ route('admin.prodi.index') }}" class="text-sm text-gray-700 hover:text-blue-600">Prodi</a>
                    <a href="{{ route('admin.gelombang.index') }}" class="text-sm text-gray-700 hover:text-blue-600">Gelombang</a>
                @endrole

                @role('pendaftar')
                    <a href="{{ route('pendaftar.dashboard') }}" class="text-sm text-gray-700 hover:text-blue-600">Dashboard Pendaftar</a>
                @endrole
            </div>

            {{-- USER INFO & LOGOUT (Dari Kode 2) --}}
            <div class="flex items-center gap-4 border-l pl-4">
                <span class="text-sm font-medium text-gray-600">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 font-semibold hover:underline">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth

    </div>
</nav>

{{-- CONTENT AREA --}}
<main class="max-w-7xl mx-auto py-8 px-4">
    <div class="bg-white p-6 rounded-lg shadow-sm">
        @yield('content')
    </div>
</main>

</body>
</html>