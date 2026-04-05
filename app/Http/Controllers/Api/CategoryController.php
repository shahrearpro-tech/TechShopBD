<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return \App\Models\Category::with('children')->whereNull('parent_id')->get();
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'slug' => 'required|string|unique:categories,slug',
        ]);

        $category = \App\Models\Category::create($request->all());

        return response($category, 201);
    }

    public function show($id)
    {
        return \App\Models\Category::with('children', 'products')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $category = \App\Models\Category::findOrFail($id);
        $category->update($request->all());
        return $category;
    }

    public function destroy($id)
    {
        \App\Models\Category::destroy($id);
        return response(['message' => 'Category deleted']);
    }}
