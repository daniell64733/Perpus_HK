<?php   

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\PeminjamanDetail;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('anggota')->latest()->get();
        return view('admin.peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        return view('admin.peminjaman.create', [
            'anggotas' => Anggota::all(),
            'bukus' => Buku::where('stok', '>', 0)->get(),
        ]);
    }

    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {

            $peminjaman = Peminjaman::create([
    'anggota_id' => $request->anggota_id,
    'tanggal_pinjam' => now(),
    'status' => 'dipinjam',
    'denda' => 0,
    // tanggal_kembali DIKOSONGKAN
]);

            foreach ($request->buku_id as $i => $bukuId) {
                PeminjamanDetail::create([
                    'peminjaman_id' => $peminjaman->id,
                    'buku_id' => $bukuId,
                    'jumlah' => $request->jumlah[$i],
                ]);

                Buku::where('id', $bukuId)
                    ->decrement('stok', $request->jumlah[$i]);
            }
        });

        

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Transaksi peminjaman berhasil dibuat');
    }

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load('anggota', 'details.buku');
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman->load('details.buku');
        return view('admin.peminjaman.edit', compact('peminjaman'));
    }

    public function update(Peminjaman $peminjaman)
{
    DB::transaction(function () use ($peminjaman) {

        $tanggalKembali = Carbon::now();
        $batasKembali = Carbon::parse($peminjaman->tanggal_pinjam)->addDays(7);


        // hitung keterlambatan
        $hariTerlambat = 0;
        if ($tanggalKembali->greaterThan($batasKembali)) {
            $hariTerlambat = $tanggalKembali->diffInDays($batasKembali);
        }

        // 🔥 INI BARIS YANG KAMU TANYA
        $status = $hariTerlambat > 0 ? 'terlambat' : 'kembali';

        // hitung denda
        $dendaPerHari = 1000;
        $totalDenda = $hariTerlambat * $dendaPerHari;

        // kembalikan stok buku
        foreach ($peminjaman->details as $detail) {
            $detail->buku->increment('stok', $detail->jumlah);
        }

        // update data peminjaman
        $peminjaman->update([
            'status' => $status,
            'tanggal_kembali' => $tanggalKembali,
            'denda' => $totalDenda,
        ]);
    });

    return redirect()->route('admin.peminjaman.index')
        ->with('success', 'Buku berhasil dikembalikan');
}

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return back()->with('success', 'Data peminjaman dihapus');
    }
}
