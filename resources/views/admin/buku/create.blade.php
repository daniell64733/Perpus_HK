<x-app-layout>
    <div class="p-6 max-w-xl mx-auto">
        <h1 class="text-xl font-bold mb-4">Tambah Buku</h1>

        <form method="POST" action="{{ route('admin.buku.store') }}" class="space-y-4">
            @csrf

            <input class="input input-bordered w-full" name="kode_buku" placeholder="Kode Buku">
            <input class="input input-bordered w-full" name="judul" placeholder="Judul">
            <input class="input input-bordered w-full" name="penulis" placeholder="Penulis">
            <input class="input input-bordered w-full" name="penerbit" placeholder="Penerbit">
            <input class="input input-bordered w-full" name="tahun_terbit" placeholder="Tahun Terbit">
            <input class="input input-bordered w-full" name="stok" placeholder="Stok">

            <button class="btn btn-primary w-full">Simpan</button>
        </form>
    </div>
</x-app-layout>
