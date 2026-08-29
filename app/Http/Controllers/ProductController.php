<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::all();
        $product = Product::with('category')->paginate(5);
        return view('product.index', compact('product', 'category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $category = Category::all();
        return view('product.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product)
    {
        //
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'code' => 'required|string|max:15',
            'description' => 'nullable|string|max:250',
            'status' => ' required|in:Available,Unavailable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',

        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {

            //delete old image form  folder product
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            //add new part
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;

        }
        Product::create($validated);
        return redirect()->route('product.index')->with('message', "Product create successfully ");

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
    public function edit(string $id)
    {
        //
        $category = Category::all();
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product', 'category'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'code' => 'required|string|max:15',
            'description' => 'nullable|string|max:250',
            'status' => 'required|in:Available,Unavailable',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,svg,webp|max:2048',

        ]);
       
        if ($request->hasfile('image')) {
            if ($product->image) {
                Storage::disk('public')
                    ->delete($product->image);
            }
            
            $imagepath=$request->file('image')->store('products', 'public');
            $validated['image'] = $imagepath;
        }
        $product->update($validated);
        return redirect()->route('product.index')->with('message', 'Product update successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('product.index')->with('message', "Your Product is delete successfully");
    }
}
