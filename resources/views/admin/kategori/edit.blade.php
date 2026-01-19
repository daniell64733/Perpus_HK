<x-admin-layout>
    <h1 class="text-xl font-bold mb-4">Edit Kategori</h1>

    <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}" class="space-y-4 max-w-md">
        @csrf
        @method('PUT')
        <input name="nama" class="input input-bordered w-full" value="{{ $kategori->nama }}">
        <button class="btn btn-warning">Update</button>
    </form>
</x-admin-layout>
