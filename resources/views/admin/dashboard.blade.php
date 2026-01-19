<x-admin-layout>
    <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">Total Buku</h2>
                <p class="text-3xl font-bold">{{ \App\Models\Buku::count() }}</p>
            </div>
        </div>

        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">Kategori</h2>
                <p class="text-3xl font-bold">{{ \App\Models\KategoriBuku::count() }}</p>
            </div>
        </div>

        <div class="card bg-base-100 shadow">
            <div class="card-body">
                <h2 class="card-title">Peminjaman</h2>
                <p class="text-3xl font-bold">
                    {{ \App\Models\Peminjaman::count() }}
                </p>
            </div>
        </div>

    </div>

    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <h2 class="card-title mb-4">Akses Cepat</h2>

            <div class="flex gap-4">
                <a href="{{ route('admin.buku.index') }}" class="btn btn-primary">
                    Kelola Buku
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                    Kelola Kategori
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
