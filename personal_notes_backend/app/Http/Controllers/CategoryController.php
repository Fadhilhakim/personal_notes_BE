<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function show($id)
    {
        return response()->json(Category::findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|min:3']);

        return response()->json(Category::create($request->only('name', 'description')), 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|min:3']);

        $category = Category::findOrFail($id);
        $category->update($request->only('name', 'description'));

        return response()->json($category);
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}