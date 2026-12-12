<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Pest\Support\View;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return View('categories.index', compact('categories'));
    }

    public function create(){
        return View('categories.create');
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required | string |max:255',
            'description' => 'nullable|string'
        ]);

        Category::create($data);
        
        return redirect()->route('categories.index')->with('success','Category created successfully');
    }

    public function show(Category $category){
        $products = $category->products;
        
        return view('categories.show', compact('category','products'));
    }

    public function edit(Category $category){
        return view('categories.edit' , compact('category'));
    }

    public function update(Request $request, Category $category){

        $validated = $request->validate([
            'name'=>'required|string|max:255',
            'describtion'=> 'nullable|string',
            ]);

            $category->update($validated);

            return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
    if ($category->products()->exists()) {
        return redirect()
            ->route('categories.index')
            ->with('error', 'You cannot delete a category that contains products.');
    }

    $category->delete();

    return redirect()
        ->route('categories.index')
        ->with('success', 'Category deleted successfully.');
   }

}

?>