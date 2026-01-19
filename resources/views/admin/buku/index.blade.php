<x-admin-layout>
    <div class="p-6">
        <div class="flex justify-between mb-4">
            <h1 class="text-xl font-bold">Data Buku</h1>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary">
                + Tambah Buku
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bukus as $buku)
                        <tr>
                            <td>{{ $buku->kode_buku }}</td>
                            <td>{{ $buku->judul }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>{{ $buku->stok }}</td>
                            <td class="flex gap-2">
                                <a href="{{ route('admin.buku.edit', $buku) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form method="POST" action="{{ route('admin.buku.destroy', $buku) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-error"
                                        onclick="return confirm('Hapus buku ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $bukus->links() }}
        </div>
    </div>
</x-admin-layout>
