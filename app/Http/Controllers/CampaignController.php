<?php

namespace App\Http\Controllers;

use App\Models\Campaigns;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\CampaignRequest;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\CampaignResource;

class CampaignController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $campaigns = Campaigns::all();

        return response()->json([
            'message' => 'Campaigns retrieved successfully',
            'data' => CampaignResource::collection($campaigns),
            'error' => null
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CampaignRequest $request)
    {
        $validated = $request->validated();

        try {
            if ($request->hasFile('image')) {
                $filename = Str::slug($validated['title']).'.'.$request->file('image')->getClientOriginalExtension();
                $imagePath = $request->file('image')->storeAs('campaign_images/' . now()->format('Y-m-d'), $filename, 'public');
                $validated['image'] = $imagePath;
            }


            $campaign = Campaigns::create($validated);

            return response()->json([
                'message' => 'Campaign created successfully',
                'data' => new CampaignResource($campaign),
                'error' => null
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to create campaign',
                'data' => null,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Campaigns $campaign)
    {
        return response()->json([
            'message' => 'Campaign retrieved successfully',
            'data' => new CampaignResource($campaign),
            'error' => null
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CampaignRequest $request, string $id)
    {
        $campaigns = Campaigns::findOrFail($id);

        Gate::authorize('update', $campaigns);

        $validated = $request->validated();

        try {
            if ($request->hasFile('image')) {
                // Hapus file lama kalau ada
                if ($campaigns->image && Storage::disk('public')->exists($campaigns->image)) {
                    Storage::disk('public')->delete($campaigns->image);
                }
                $filename = Str::slug($validated['title']).'.'.$request->file('image')->getClientOriginalExtension();
                $imagePath = $request->file('image')->storeAs('campaign_images/' . now()->format('Y-m-d'), $filename, 'public');
                $validated['image'] = $imagePath;
            }

            $campaigns->update($validated);

            return response()->json([
                'message' => 'Campaign updated successfully',
                'data' => new CampaignResource($campaigns),
                'error' => null
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to update campaign',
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
        $campaign = Campaigns::findOrFail($id);
        Gate::authorize('delete', $campaign);
        Storage::disk('public')->delete($campaign->image);

        $campaign->delete();

        return response()->json([
            'message' => 'Campaign deleted successfully',
            'data' => null,
            'error' => null
        ], 200);
    }
}
