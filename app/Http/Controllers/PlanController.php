<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    public function index(): JsonResponse
    {
        $plans = Plan::query()
            ->where('is_active', true)
            ->orderBy('price')
            ->get([
                'id',
                'name',
                'slug',
                'description',
                'price',
                'currency',
                'billing_period',
                'limits',
            ]);

        return response()->json([
            'status' => true,
            'data' => $plans,
        ]);
    }
}
