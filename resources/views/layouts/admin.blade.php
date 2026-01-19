<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200">

<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-base-100 shadow-lg">
        <div class="p-4 text-lg font-bold border-b">
             Admin Perpus
        </div>

        <ul class="menu p-4 gap-1">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
            </li>

            <li class="menu-title">Master Data</li>

            <li>
                <a href="{{ route('admin.buku.index') }}"
                   class="{{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                    Buku
                </a>
            </li>

            <li>
                <a href="{{ route('admin.kategori.index') }}"
                   class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    Kategori
                </a>
            </li>

            <li>
                <a href="{{ route('admin.anggota.index') }}"
                   class="{{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}">
                    Anggota
                </a>
            </li>

            <li>
                <a href="{{ route('admin.peminjaman.index') }}"
                  class="{{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                   Peminjaman
                </a>
            </li>
        </ul>
    </aside>

    {{-- CONTENT --}}
    <main class="flex-1 p-6">
        {{ $slot }}
    </main>

</div>

</body>
</html>
