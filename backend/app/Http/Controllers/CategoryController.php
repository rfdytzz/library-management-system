<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index () {
        $data = Category::withCount('book')->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function store (Request $request) {
        $data = $request->validate([
            'name' => 'required|unique:categories,name',
            'description' => 'nullable'
        ]);

        Category::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Category successfully added'
        ]);
    }

    public function update (Request $request, $id) {
        $data = $request->validate([
            'name' => 'required|unique:categories,name',
            'description' => 'nullable'
        ]);

        $category = Category::findOrFail($id);
        $category->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Category successfully added'
        ]);
    }

    public function destroy ($id) {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category successfully deleted'
        ]);
    }
}
