<x-admin-layout>
    <h1 class="text-xl font-bold mb-4">Tambah Kategori</h1>

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-4 max-w-md">
        @csrf
        <input name="nama" class="input input-bordered w-full" placeholder="Nama Kategori">
        <button class="btn btn-primary">Simpan</button>
    </form>
</x-admin-layout>
