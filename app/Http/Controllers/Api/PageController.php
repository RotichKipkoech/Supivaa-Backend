<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    public function index(): JsonResponse
    {
        $pages = Page::published()
            ->orderBy('order')
            ->select('id', 'title', 'slug', 'meta_title', 'meta_description')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pages,
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $page = Page::where('slug', $slug)
            ->published()
            ->with(['sections' => function ($query) {
                $query->active()->with('items');
            }])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $page,
        ]);
    }
}