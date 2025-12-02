<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = Setting::all()->groupBy('group')->map(function ($group) {
            return $group->pluck('value', 'key');
        });

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    public function analytics(): JsonResponse
    {
        $analytics = Setting::where('group', 'analytics')->pluck('value', 'key');

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }
}