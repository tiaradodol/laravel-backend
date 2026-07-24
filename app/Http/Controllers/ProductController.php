<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json(Product::latest()->get(), 200);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required',
            'harga'=>'required',
            'stok'=>'required',
            'deskripsi'=>'required'
        ]);

        $product=Product::create([
            'nama'=>$request-> nama,
            'harga'=>$request-> harga,
            'stok'=>$request-> stok,
            'deskripsi'=>$request-> deskripsi,
            'gambar'=> '',
        ]);

        return response()->json([
            'message'=>'Data berhasil ditambah',
            'data'=> $product
        ],201);
    }


    public function show (string $id)
    {
        $product=Product::find($id);
        if(!$product){
            return response()-json([
                'message'=>'Data gagal ditemukan'
            ],404);
        }
    }

    public function edit(Product $product)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $product=Product::find($id);
        if($product){
            return response()-json([
                'message'=>'Data gagal ditemukan'
            ],404);
    }

    $product=Product::create([
            'nama'=>$request-> nama,
            'harga'=>$request-> harga,
            'stok'=>$request-> stok,
            'deslripsi'=>$request-> deskripsi,
            'gambar'=> '',
        ]);

        return response()->json([
            'message'=>'Data berhasil diubah',
            'data'=> $product
        ],201);
    }

    public function destroy(string $id)
    {
         $product=Product::find($id);
        if($product){
            return response()-json([
                'message'=>'Data gagal ditemukan'
            ],404);
        }
        $product=delete();
        return response()->json([
            'message'=>'Data berhasil dihapus'
        ],200);
    }
}
