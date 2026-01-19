<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::create([
            'name' => 'Admin',
            'email' => 'admin@perpus.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // SISWA
        $user = User::create([
            'name' => 'Siswa',
            'email' => 'siswa@perpus.test',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $anggota = Anggota::create([
            'user_id' => $user->id,
            'nama' => 'Budi Santoso',
            'nis' => '123456',
            'kelas' => 'XI RPL',
            'alamat' => 'Jl. Pendidikan',
            'no_hp' => '08123456789',
        ]);

        // KATEGORI
        $novel = KategoriBuku::create(['nama_kategori' => 'Novel']);
        $it    = KategoriBuku::create(['nama_kategori' => 'Teknologi']);
        $edu   = KategoriBuku::create(['nama_kategori' => 'Pendidikan']);

        // BUKU
        $buku1 = Buku::create([
            'kode_buku' => 'BK001',
            'judul' => 'Laravel untuk Pemula',
            'penulis' => 'John Doe',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2024,
            'stok' => 10,
        ]);

        $buku2 = Buku::create([
            'kode_buku' => 'BK002',
            'judul' => 'Algoritma dan Pemrograman',
            'penulis' => 'Jane Smith',
            'penerbit' => 'Erlangga',
            'tahun_terbit' => 2023,
            'stok' => 5,
        ]);

        // RELASI BUKU - KATEGORI
        $buku1->kategoris()->attach([$it->id, $edu->id]);
        $buku2->kategoris()->attach([$edu->id]);

        // PEMINJAMAN
        $peminjaman = Peminjaman::create([
            'anggota_id' => $anggota->id,
            'tanggal_pinjam' => Carbon::now(),
            'tanggal_kembali' => Carbon::now()->addDays(7),
            'status' => 'dipinjam',
        ]);

        // DETAIL PEMINJAMAN
        PeminjamanDetail::create([
            'peminjaman_id' => $peminjaman->id,
            'buku_id' => $buku1->id,
            'jumlah' => 1,
        ]);
    }
}
