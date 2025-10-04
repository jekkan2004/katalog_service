<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Produk::all();
        //return response()->json(Produk::latest()->Paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:produk,slug',
            'deskripsi_produk' => 'nullable|string',
            'harga_produk' => 'nullable|integer',
            'gambar' => 'nullable|string|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('produks', 'public');
            $data['gambar'] = $path;
        }

        $produk = Produk::create($data);

        return response()->json($produk, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return response()->json($produk);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'slug' => "required|string|max:255|unique:products,slug,{$product->id}",
            'deskripsi_produk' => 'nullable|string',
            'harga_produk' => 'nullable|integer',
            'gambar' => 'nullable|string|max:2048',
        ]);

        if ($request->hasFile('gambar')) {

            //hapus gambar lama
            if ($produk->gambar) {
                \Storage::disk('public')->delete($produk->gambar);
            }
            $path = $request->file('gambar')->store('produks', 'public');
            $data['gambar'] = $path;
        }

        $produk->update($data);

        return response()->json($produk);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if ($produk->gambar) {
            \Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();
        return response()->json(null, 204);
    }
}
