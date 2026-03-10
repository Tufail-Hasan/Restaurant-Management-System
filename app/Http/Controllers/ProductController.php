<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status',1)->get();
        return view('products.create', compact('categories'));
    }

    public function storetest(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'category_id'=>'required',
            'price'=>'required|numeric',
            'image'=>'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/products',$filename);
            $data['image'] = $filename;
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success','Product Added Successfully');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'category_id' => 'required',
        'price' => 'required|numeric',
        'image' => 'nullable|image|max:2048'
    ]);

    $data = $request->only(['name','category_id','price','status']);

    if ($request->hasFile('image')) {

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();

        // ✅ Correct Way
        $path = $file->storeAs('products', $filename, 'public');

        // DB তে save হবে: products/filename.jpg
        $data['image'] = $path;
    }

    Product::create($data);

    return redirect()->route('products.index')
        ->with('success','Product Added Successfully');
}

    public function edit(Product $product)
    {
        $categories = Category::where('status',1)->get();
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'=>'required',
            'category_id'=>'required',
            'price'=>'required|numeric',
            'image'=>'nullable|image|max:2048'
        ]);

        $data = $request->all();

        if($request->hasFile('image')){
            if($product->image){
                Storage::delete('public/products/'.$product->image);
            }
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('public/products',$filename);
            $data['image'] = $filename;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success','Product Updated Successfully');
    }

    public function destroy(Product $product)
    {
        if($product->image){
            Storage::delete('public/products/'.$product->image);
        }
        $product->delete();

        return back()->with('success','Product Deleted Successfully');
    }
}
