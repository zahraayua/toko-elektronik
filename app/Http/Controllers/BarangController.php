<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::with('kategori', 'supplier')->get();

        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('barang.create', compact('kategori', 'supplier'));
    }

    public function store(Request $request)
{
   $aturan = [
    'kategori_id' => 'required',
    'supplier_id' => 'required',
    'nama_barang' => 'required',
    'merk' => 'required|regex:/^[A-Za-z\s]+$/',
    'harga' => 'required|numeric',
    'stok' => 'required|numeric',
];
    $pesan = [
    'required' => 'Data ini wajib diisi!',
    'numeric' => 'Harus berupa angka!',
    'merk.regex' => 'Merk hanya boleh berisi huruf!'
];

    $request->validate($aturan, $pesan);

    Barang::create([
    'kategori_id' => $request->kategori_id,
    'supplier_id' => $request->supplier_id,
    'nama_barang' => $request->nama_barang,
    'merk' => $request->merk,
    'harga' => $request->harga,
    'stok' => $request->stok
]);

    return redirect('/barang')
        ->with('success', 'Data barang berhasil ditambahkan');
}
    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $barang = Barang::findOrFail($id);

        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('barang.edit', compact(
            'barang',
            'kategori',
            'supplier'
        ));
    }

    public function update(Request $request, string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->update([
            'kategori_id' => $request->kategori_id,
            'supplier_id' => $request->supplier_id,
            'nama_barang' => $request->nama_barang,
            'merk' => $request->merk,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        return redirect('/barang')
            ->with('success', 'Data barang berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        $barang->delete();

        return redirect('/barang')
            ->with('success', 'Data barang berhasil dihapus');
    }
}