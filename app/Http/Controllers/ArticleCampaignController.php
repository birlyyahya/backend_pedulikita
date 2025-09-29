<?php

namespace App\Http\Controllers;

use App\Models\Campaigns;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ArticleCampaigns;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\ArticleRequest;
use App\Http\Resources\ArticleResource;
use Illuminate\Support\Facades\Storage;

class ArticleCampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = ArticleCampaigns::all();

        return response()->json([
            'message' => 'Articles retrieved successfully',
            'data' => $articles,
            'error' => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArticleRequest $request)
    {
        $campaign = Campaigns::findOrFail($request->campaign_id);
        Gate::authorize('create', [ArticleCampaigns::class, $campaign]);

        $validated = $request->validated();

        try {
            if ($request->hasFile('thumbnail')) {
                $filename = Str::slug($validated['title']) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $thumbnailPath = $request->file('thumbnail')->storeAs('articles/' . now()->format('Y-m-d'), $filename, 'public');
                $validated['thumbnail'] = $thumbnailPath;
            }
            $article = ArticleCampaigns::create($validated);

            return response()->json([
                'message' => 'Article created successfully',
                'data' => new ArticleResource($article),
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Article creation failed',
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
        $article = ArticleCampaigns::findOrFail($id);

        return response()->json([
            'message' => 'Article retrieved successfully',
            'data' => new ArticleResource($article),
            'error' => null
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ArticleRequest $request, string $id)
    {
        $article = ArticleCampaigns::findOrFail($id);
        $campaign = Campaigns::findOrFail($request->campaign_id);
        Gate::authorize('update', [ArticleCampaigns::class, $campaign]);

        $validated = $request->validated();

        try {
            if ($request->hasFile('thumbnail')) {
                // Hapus file lama kalau ada
                if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                    Storage::disk('public')->delete($article->thumbnail);
                }
                $filename = Str::slug($validated['title']) . '.' . $request->file('thumbnail')->getClientOriginalExtension();
                $thumbnailPath = $request->file('thumbnail')->storeAs('articles/' . now()->format('Y-m-d'), $filename, 'public');
                $validated['thumbnail'] = $thumbnailPath;
            }

            $article->update($validated);

            return response()->json([
                'message' => 'Article updated successfully',
                'data' => new ArticleResource($article),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Article update failed',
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
        $article = ArticleCampaigns::findOrFail($id);
        $campaign = Campaigns::findOrFail($article->campaign_id);
        Gate::authorize('delete', [ArticleCampaigns::class, $campaign]);
        Storage::disk('public')->delete($article->thumbnail);

        $article->delete();

        return response()->json([
            'message' => 'Article deleted successfully',
            'data' => null,
            'error' => null
        ], 200);
    }
}
