<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AIPersonalityController extends Controller
{
    public function __construct(protected AIService $aiService) {}
    public function show(Request $request): JsonResponse
    {
        return response()->json(['status' => true, 'data' => $this->aiService->getPersonality($request->user()),]);
    }
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate(['tone' => ['sometimes', 'string', Rule::in(['friendly', 'formal', 'professional', 'short',]),], 'instructions' => ['nullable', 'string', 'max:10000',], 'tags' => ['nullable', 'array',], 'tags.*' => ['string', 'max:100',],]);
        $personality = $this->aiService->updatePersonality($request->user(), $data);
        return response()->json(['status' => true, 'message' => 'شخصیت هوش مصنوعی با موفقیت ذخیره شد.', 'data' => $personality,]);
    }
}
