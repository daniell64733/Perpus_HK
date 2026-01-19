<x-admin-layout>
    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-bold">Data Peminjaman</h1>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
            + Peminjaman
        </a>
    </div>

    <table class="table table-zebra">
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Tanggal Pinjam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjamans as $p)
            <tr>
                <td>{{ $p->anggota->nama }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>
                    <span class="badge {{ $p->status === 'dipinjam' ? 'badge-warning' : 'badge-success' }}">
                        {{ $p->status }}
                    </span>
                </td>
                <td class="flex gap-1">
                    <a href="{{ route('admin.peminjaman.show', $p->id) }}" class="btn btn-xs">Detail</a>

                    @if ($p->status === 'dipinjam')
                    <form action="{{ route('admin.peminjaman.update', $p->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-xs btn-success">Kembalikan</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-admin-layout>
