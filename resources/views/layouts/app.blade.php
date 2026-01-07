<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Inventori Barang') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 p-6 hidden md:block">
            <h2 class="text-xl font-bold mb-8 text-blue-600">{{ config('app.name', 'Inventori') }}</h2>
            <nav class="space-y-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600' : '' }}">
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('items.index') }}" class="flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('items.*') ? 'text-blue-600' : '' }}">
                    📦 <span>Data Barang</span>
                </a>
                <a href="{{ route('users.index') }}" class="flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('users.*') ? 'text-blue-600' : '' }}">
                    👥 <span>Data Pengguna</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium">
                    ⚙️ <span>Profil</span>
                </a>
                <a href="{{ route('activity-logs.index') }}"
                class="flex items-center gap-2 text-gray-700 hover:text-blue-600">
                    🧾 <span>Activity Logs</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 text-gray-700 hover:text-red-500 font-medium w-full text-left">
                        🚪 <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-6">
            <!-- Header -->
            <header class="flex justify-between items-center mb-8">
                <h1 class="text-2xl font-semibold">@yield('title', 'Dashboard')</h1>
                    <div class="flex items-center gap-3">
                        @auth
                            <span class="text-gray-700 text-sm">{{ auth()->user()->name }}</span>

                            @if (auth()->user()->photo)
                                <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                                    alt="profile"
                                    class="w-10 h-10 rounded-full object-cover border border-gray-300">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                                    ?
                                </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-blue-600 text-sm hover:underline">Login</a>
                        @endauth
                    </div>
            </header>

            <!-- Content -->
            <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
