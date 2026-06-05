<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function halamanUmum()
    {
        $layanans = Layanan::all();
        $pelanggans = Pelanggan::all();

        return view('umum.index', compact('layanans', 'pelanggans'));
    }

    public function index()
    {
        $layanans = Layanan::all();
        return view('layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'estimasi' => 'required',
            'keterangan' => 'nullable'
        ]);

        Layanan::create($request->all());

        return redirect('/layanan')->with('success', 'Data layanan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required',
            'harga' => 'required|numeric',
            'estimasi' => 'required',
            'keterangan' => 'nullable'
        ]);

        $layanan = Layanan::findOrFail($id);
        $layanan->update($request->all());

        return redirect('/layanan')->with('success', 'Data layanan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect('/layanan')->with('success', 'Data layanan berhasil dihapus');
    }
}
