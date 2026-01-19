<x-admin-layout>
<h1 class="text-xl font-bold mb-3">Detail Peminjaman</h1>
<p><strong>Anggota:</strong> {{ $peminjaman->anggota->nama }}</p>
<p><strong>Status:</strong> {{ $peminjaman->status }}</p>
<p>
    <strong>Denda:</strong>
    @if ((int) $peminjaman->denda < 0)
        <span class="text-red-600 font-bold">
            Rp {{ number_format((int) $peminjaman->denda, 0, ',', '.') }}
        </span>
    @else
        -
    @endif
</p>

<table class="table mt-4">
    <thead>
        <tr>
            <th>Buku</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($peminjaman->details as $detail)
        <tr>
            <td>{{ $detail->buku->judul }}</td>
            <td>{{ $detail->jumlah }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</x-admin-layout>
