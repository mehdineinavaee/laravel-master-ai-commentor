<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AITestController extends Controller
{
    public function __construct(protected AIService $aiService) {}
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:10000',],]);
        try {
            $response = $this->aiService->test($request->user(), $data['message']);
            return response()->json(['status' => true, 'data' => ['message' => $data['message'], 'response' => $response,],]);
        } catch (RuntimeException $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage(),], 422);
        }
    }
}
