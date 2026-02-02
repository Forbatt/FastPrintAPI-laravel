<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Status;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Tampilkan data, urutkan dari yang terbaru
        $products = Produk::with(['kategori', 'status'])
                    ->orderBy('id_produk', 'asc')
                    ->paginate(10);
                    
        return view('produk', compact('products'));
    }

    // tambah produk
    public function create(){
        $statuses = Status::all();
        $kategoris = Kategori::all();
        return view('create', compact('statuses', 'kategoris'));
    }
    //simpan produk baru
    public function store(Request $request){

        $request->validate([
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'kategori_id' => 'required',
            'status_id'   => 'required',
        ]);
        
        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'kategori_id' => $request->kategori_id,
            'status_id' => $request->status_id
        ]);
        return redirect()->route('produk.index')->with('success', 'Data berhasil ditambahkan!');
    }
    //form edit
    public function edit($id){
        
        $produk = Produk::findOrFail($id);
        $statuses = Status::all();
        $kategoris = Kategori::all();
        return view('edit', compact('produk', 'statuses', 'kategoris'));
    }

    //proses update data ke database
    public function update(Request $request, $id){
        
        $request->validate([
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'kategori_id' => 'required',
            'status_id'   => 'required',
        ]);

        $produk = Produk::where('id_produk', $id)->firstOrFail();
        
        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'kategori_id' => $request->kategori_id,
            'status_id'   => $request->status_id,
        ]);

        return redirect()->route('produk.index')->with('success', 'Data berhasil di ubah!');
    }

    // hapus data
    public function destroy($id){
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data berhasil dihapus!');
    }
}
