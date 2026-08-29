<?php

namespace App\Http\Controllers;


use App\Models\Category;

use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::paginate(5);
        return view('categories.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //jab domlai pii form
        $validated=$request->validate([
            'name'=>'required |string| max:100',
            'description'=> 'nullable'
        ]);
        Category::create($validated);
        return redirect()->route('categories.index')->with('message','category create successfully');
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
        $category = Category::findOrFail($id);
        return view('categories.update',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category= Category::findOrFail($id);
        $validated=$request->validate([
            'name'=>'required |string| max:100',
            'description'=> 'nullable'
        ]);
        $category->update($validated);
        return redirect()->route('categories.index')->with('message','Category updated successfully');;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('categories.index')->with('message',"Category deleted successfully");
    }
   
}
