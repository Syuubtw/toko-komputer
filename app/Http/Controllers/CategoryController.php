<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function create(){
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $req){
        Category::create($req->validated());
        return redirect()->route('categories.index');
    }

    public function edit(Category $category){
        return view('categories.edit', compact('category'));
    }

    public function update(StoreCategoryRequest $req, Category $category){
        $category->update($req->validated());
        return redirect()->route('categories.index');
    }

    public function destroy(Category $category){
        $category->delete();
        return redirect()->route('categories.index');
    }
}
