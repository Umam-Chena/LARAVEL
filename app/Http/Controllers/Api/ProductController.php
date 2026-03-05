<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // INDEX (Menampilkan Semua Data)
    public function index()
    {
        $products = Product::paginate(10);

        return new ProductCollection($products);
    }

    // STORE (Menambahkan Data Baru)
    public function store(ProductRequest $request)
    {
        $data = $request->validated();

        // upload image
        $data['image'] = $request->file('image')->store('products', 'public');

        $product = Product::create($data);

        return new ProductResource($product);
    }

    // SHOW (Menampilkan 1 Data)
    public function show(Product $product)
    {
        return new ProductResource($product);
    }

    // UPDATE (Mengubah Data)
    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            // Jangan timpa gambar lama jika tidak ada gambar baru
            unset($data['image']);
        }

        $product->update($data);

        return new ProductResource($product);
    }

    // DELETE (Menghapus Data)
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product deleted successfully'
        ]);
    }
}