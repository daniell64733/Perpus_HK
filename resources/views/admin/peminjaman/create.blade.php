<x-admin-layout>
<h1 class="text-xl font-bold mb-4">Tambah Peminjaman</h1>

<form action="{{ route('admin.peminjaman.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Anggota</label>
    <select name="anggota_id" class="select select-bordered w-full">
        @foreach ($anggotas as $anggota)
            <option value="{{ $anggota->id }}">{{ $anggota->nama }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Buku</label>

    @foreach ($bukus as $buku)
        <div class="flex gap-2 mb-1">
            <input type="checkbox" name="buku_id[]" value="{{ $buku->id }}">
            {{ $buku->judul }} (stok: {{ $buku->stok }})
            <input type="number" name="jumlah[]" value="1" min="1" class="input input-sm w-20">
        </div>
    @endforeach
</div>

<button class="btn btn-primary">Simpan</button>
</form>
</x-admin-layout>
