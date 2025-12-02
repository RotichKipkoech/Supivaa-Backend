<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SectionItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SectionItemController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'link_text' => 'nullable|string',
            'extra_data' => 'nullable|array',
            'order' => 'integer',
        ]);

        $item = SectionItem::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Section item created successfully',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, SectionItem $item): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string',
            'link_url' => 'nullable|string',
            'link_text' => 'nullable|string',
            'extra_data' => 'nullable|array',
            'order' => 'integer',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Section item updated successfully',
            'data' => $item,
        ]);
    }

    public function destroy(SectionItem $item): JsonResponse
    {
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Section item deleted successfully',
        ]);
    }
}