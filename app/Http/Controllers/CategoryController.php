<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Category::latest()->get();

        return response()->json([
            'status' => 1,
            'data' => $category,
            'message' => 'category fetched successfully.'
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validated = $request->validate([
        //     'name' => 'required|string|max:255',
        //     'slug' => 'required|string|max:255|unique:categories,slug',
        // ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors()->first(), 422);
        }
        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
        ]);

        return response()->json([
            'status' => 1,
            'data' => $category,
            'message' => 'category data store successfully.'
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);

        return response()->json([
            'status' => 1,
            'data' => $category,
            'message' => 'category fetched successfully.'
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors()->first(), 422);
        }


        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => 0,
                'message' => 'category not found.'
            ], 404);
        }

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->slug),
        ]);

        return response()->json([
            'status' => 1,
            'data' => $category,
            'message' => 'category fetched successfully.'
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => 0,
                'message' => 'category not found.'
            ], 404);
        }

        $category->delete();

        return response()->json([
            'status' => 1,
            'data' => $category,
            'message' => 'category deleted successfully.'
        ], 200);
    }
}