<x-admin-layout>
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-bold">Kategori Buku</h1>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <table class="table table-zebra">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategoris as $kategori)
            <tr>
                <td><span class="badge badge-primary">
            {{ $kategori->nama_kategori }}
        </span></td>
                <td class="flex gap-2">
                    <a href="{{ route('admin.kategori.edit', $kategori) }}"
                        class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-error"
                            onclick="return confirm('Hapus kategori?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $kategoris->links() }}
</x-admin-layout>
