<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create'); //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDASI SESUAI SOAL UTS
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Validasi gagal. Periksa input Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Product::create($validator->validated());


        session()->flash('success', 'Produk berhasil disimpan.');
        return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
$product = Product::findOrFail($id); 
return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $validator = Validator::make($request->all(), [ 
'name'  => 'required|string|max:100', 
'price' => 'required|numeric|gt:0', 
'stock' => 'required|integer|min:0', 
]); 
if ($validator->fails()) { 
session()->flash('error', 'Validasi gagal. Periksa input Anda.'); 
return redirect()->back()->withErrors($validator)->withInput(); 
} 
$product = Product::findOrFail($id); 
$product->update($validator->validated()); 
session()->flash('success', 'Produk berhasil diperbarui.'); 
return redirect()->route('products.index'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id); 
$product->delete(); 
session()->flash('success', 'Produk berhasil dihapus.'); 
return redirect()->route('products.index');
    }
}