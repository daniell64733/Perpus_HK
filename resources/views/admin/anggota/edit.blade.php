<x-admin-layout>
    <h1 class="text-xl font-bold mb-4">Edit Anggota</h1>

<form action="{{ route('admin.anggota.update', $anggota->id) }}" method="POST"
          class="space-y-4 max-w-md">
        @csrf
        @method('PUT')

        <input name="nama" class="input input-bordered w-full" value="{{ $anggota->nama }}">
        <input name="nis" class="input input-bordered w-full" value="{{ $anggota->nis }}">
        <input name="kelas" class="input input-bordered w-full" value="{{ $anggota->kelas }}">
        <input name="alamat" class="input input-bordered w-full" value="{{ $anggota->alamat }}">
        <input name="no_hp" class="input input-bordered w-full" value="{{ $anggota->no_hp }}">

        <button class="btn btn-warning w-full">Update</button>
    </form>
</x-admin-layout>
