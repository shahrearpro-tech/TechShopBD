<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PCBuilderController extends Controller
{
    protected $builderService;

    public function __construct(\App\Services\PCBuilderService $builderService)
    {
        $this->builderService = $builderService;
    }

    public function getComponents($type)
    {
        // Fetch components of a specific type with all necessary relationships
        $components = \App\Models\PcComponent::with(['product.images', 'product.brand', 'product.category'])
            ->where('component_type', $type)
            ->get();
        
        return response()->json($components);
    }

    public function checkCompatibility(Request $request)
    {
        $componentIds = $request->input('components', []);
        $result = $this->builderService->checkCompatibility($componentIds);
        return response()->json($result);
    }

    public function saveBuild(Request $request)
    {
        // Logic to save build to database
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $build = new \App\Models\PcBuild();
        $build->user_id = $user->id;
        $build->build_name = $request->input('build_name', 'My Custom PC');
        // Calculate total price if needed or let client send it? Better calculate server side.
        // For now, simpler.
        $build->save();
        
        $componentIds = $request->input('components', []); // Array of PcComponent IDs
        
        foreach ($componentIds as $componentId) {
            \App\Models\PcBuildComponent::create([
                'pc_build_id' => $build->id,
                'pc_component_id' => $componentId,
                // 'quantity' => 1, // Default to 1
                // 'price_at_time' => ... // Could fetch current price
            ]);
        }
        
        return response()->json(['message' => 'Build saved', 'build_id' => $build->id]);
    }
    public function getAiRecommendation(Request $request)
    {
        $request->validate([
            'budget' => 'required|numeric',
            'usage' => 'required|string', // e.g., Gaming, Workstation
            'preferences' => 'nullable|string'
        ]);

        $geminiService = new \App\Services\GeminiService();
        $recommendation = $geminiService->getPcRecommendation(
            $request->budget,
            $request->usage,
            $request->preferences
        );

        return response()->json(['recommendation' => $recommendation]);
    }
}
