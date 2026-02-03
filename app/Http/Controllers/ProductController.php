<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        
        $products = Product::when($search, function($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })->get();
        
        return view('admin.dashboard', compact('products'));
    }

    public function create()
    {
        return view('admin.tambah-produk');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required',
            'image1' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'image2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('image1')->store('products', 'public');

        $image2Path = null;
        if ($request->hasFile('image2')) {
            $image2Path = $request->file('image2')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imagePath,  
            'image2' => $image2Path, 
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Produk Berhasil Ditambahkan!');
    }

    
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

    
        $request->validate([
            'name' => 'required|string|max:255',
            'harga' => 'required|numeric',    
            'deskripsi' => 'nullable|string', 
            'image1' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'image2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        
        if ($request->hasFile('image1')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image1')->store('products', 'public');
        }

        
        if ($request->hasFile('image2')) {
            if ($product->image2) {
                Storage::disk('public')->delete($product->image2);
            }
            $product->image2 = $request->file('image2')->store('products', 'public');
        }

        $product->name = $request->name;
    $product->price = $request->harga;       
    $product->description = $request->deskripsi; 

    $product->save();

    return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui!');
}

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        if ($product->image2) {
            Storage::disk('public')->delete($product->image2);
        }

        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus!');
    }

  public function userIndex(Request $request)
{
    $search = $request->input('search');
    $category = $request->input('category'); 

    $products = Product::withAvg('ratings', 'rating')
                       ->withCount('ratings')
                       ->when($search, function($query, $search) {
                           return $query->where('name', 'like', "%{$search}%");
                       })
                       ->when($category, function($query, $category) {
                           return $query->where('category', $category); 
                       })
                       ->get();

   
    $categories = Product::distinct()->pluck('category');
                               
    return view('user.dashboard', compact('products', 'categories'));
}
   public function show($id)
{
    
    $product = Product::withAvg('ratings', 'rating')
                      ->withCount('ratings')
                      ->findOrFail($id);

    return view('user.detail-produk', compact('product')); 
}
    
public function ratingPage()
{
   
    $products = Product::all();
    $userRatings = [];
    if (auth()->check()) {
        $userRatings = Rating::where('user_id', auth()->id())
                             ->pluck('rating', 'product_id')
                             ->toArray();
    }

    return view('user.rating', compact('products', 'userRatings'));
}
    
    public function storeRating(Request $request)
    {
        
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        if (!auth()->check()) {
            return response()->json([
                'success' => false, 
                'message' => 'Anda harus login untuk memberi penilaian.'
            ], 401);
        }

        
        try {
            Rating::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'product_id' => $request->product_id,
                ],
                [
                    'rating' => $request->rating,
                ]
            );

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Gagal menyimpan ke database.'
            ], 500);
        }
    }
}
