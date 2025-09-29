<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\CategoriesResource;

class CategoriesController extends Controller
{


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $categories = Categories::all();

            return response()->json([
                'message' => 'Categories retrieved successfully',
                'data' => CategoriesResource::collection($categories),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve categories',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        try {
            $category = Categories::create([
                'name' => $request->name,
            ]);

            return response()->json([
                'message' => 'Category created successfully',
                'data' => new CategoriesResource($category),
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create category',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $category = Categories::findOrFail($id);

            return response()->json([
                'message' => 'Category retrieved successfully',
                'data' => new CategoriesResource($category),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to retrieve category',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $category = Categories::findOrFail($id);

            $category->name = $request->name;

            $category->save();

            DB::commit();

            return response()->json([
                'message' => 'Category updated successfully',
                'data' => new CategoriesResource($category),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update category',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            Categories::find($id)->delete();

            return response()->json([
                'message' => 'Category deleted successfully',
                'data' => null,
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete category',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
