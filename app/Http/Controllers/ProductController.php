<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = Product::with('category')->get();
            return view('products.index',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create',compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
   
public function store(Request $request)
{
    
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // 2. Store the uploaded image, if one was provided
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')
                                 ->store('products', 'public');
    }

    // 3. Create the product in the database
    Product::create($data);

    // 4. Return to the products page
    return redirect()->route('products.index')
        ->with('success', 'Product created successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
           return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
       $categories = Category::all();
       return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    
public function update(Request $request, Product $product)
{
    // 1. Validate the submitted information
    $data = $request->validate([
        'name'        => 'required|string|max:255',
        'description' => 'nullable|string',
        'price'       => 'required|numeric|min:0',
        'stock'       => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // 2. Check whether a new image was uploaded
    if ($request->hasFile('image')) {

        // Save the new image
        $newImagePath = $request->file('image')
                                ->store('products', 'public');

        // Delete the old image, if one exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Put the new image path in the data
        $data['image'] = $newImagePath;
    }

    // 3. Update the existing product in the database
    $product->update($data);

    // 4. Redirect to products page
    return redirect()->route('products.index')
        ->with('success', 'Product updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)      // not "string $id" like in the TP
{
  if ($product->image) {
        Storage::disk('public')->delete($product->image);
    }

    $product->delete();
    return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès.');
}

    public function byCategory(Category $category)
{
    $products = $category->products;
    return view('products.by-category', compact('category', 'products'));
}
}
