<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggotas = Anggota::latest()->paginate(10);
        return view('admin.anggota.index', compact('anggotas'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:anggotas,nis',
            'kelas' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        Anggota::create([
    'user_id' => Auth::id(), 
    'nama' => $request->nama,
    'nis' => $request->nis,
    'kelas' => $request->kelas,
    'alamat' => $request->alamat,
    'no_hp' => $request->no_hp,
]);
        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit(Anggota $anggotum)
    {
        // return view('admin.anggota.edit', compact('anggota'));
        return view('admin.anggota.edit', [
        'anggota' => $anggotum
    ]);
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:anggotas,nis,' . $anggotum->id,
            'kelas' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required',
        ]);

        $anggotum->update($request->all());

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil diperbarui');
    }

    public function destroy(Anggota $anggotum)
    {
        $anggotum->delete();

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
