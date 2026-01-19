<x-admin-layout>
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-bold">Data Anggota</h1>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">
            + Tambah Anggota
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    <table class="table table-zebra">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggotas as $anggota)
            <tr>
                <td>{{ $anggota->nama }}</td>
                <td>{{ $anggota->nis }}</td>
                <td>{{ $anggota->kelas }}</td>
                <td>{{ $anggota->no_hp }}</td>
                <td class="flex gap-2">
                    <a href="{{ route('admin.anggota.edit', $anggota) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form method="POST"
                          action="{{ route('admin.anggota.destroy', $anggota) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-error"
                                onclick="return confirm('Hapus anggota?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $anggotas->links() }}
</x-admin-layout>