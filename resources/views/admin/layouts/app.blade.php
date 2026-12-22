
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin XI RPL 1</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white flex flex-col">

            <div class="p-6 border-b border-slate-700">
                <h1 class="text-xl font-bold">XI RPL 1</h1>
                <p class="text-sm text-slate-400">Admin Panel</p>
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Dashboard
                </a>

                <a href="{{ route('admin.class-profile.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Profil Kelas
                </a>

                <a href="{{ route('admin.members.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Anggota Kelas
                </a>

                <a href="{{ route('admin.structures.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Struktur Kelas
                </a>

                <a href="{{ route('admin.albums.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Album Kegiatan
                </a>

                <a href="{{ route('admin.site-settings.index') }}"
                   class="block px-4 py-3 rounded-lg hover:bg-slate-700">
                    Pengaturan Website
                </a>

            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-slate-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-3 rounded-lg hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main Content -->
        <main class="flex-1">

            <header class="bg-white shadow-sm px-8 py-5">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('header')
                </h2>
            </header>

            <div class="p-8">
                @if (session('success'))
                    <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>

        </main>

    </div>

</body>
</html>
