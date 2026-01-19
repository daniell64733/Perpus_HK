<x-admin-layout>
    <h1 class="text-xl font-bold mb-4">Tambah Anggota</h1>

    <form method="POST" action="{{ route('admin.anggota.store') }}"
          class="space-y-4 max-w-md">
        @csrf

        <input name="nama" class="input input-bordered w-full" placeholder="Nama">
        <input name="nis" class="input input-bordered w-full" placeholder="NIS">
        <input name="kelas" class="input input-bordered w-full" placeholder="Kelas">
        <input name="alamat" class="input input-bordered w-full" placeholder="Alamat">
        <input name="no_hp" class="input input-bordered w-full" placeholder="No HP">

        <button class="btn btn-primary w-full">Simpan</button>
    </form>
</x-admin-layout>
