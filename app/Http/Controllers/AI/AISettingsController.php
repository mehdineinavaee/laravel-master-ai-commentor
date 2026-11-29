<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AISettingsController extends Controller
{
    public function __construct(protected AIService $aiService) {}
    public function show(Request $request): JsonResponse
    {
        return response()->json(['status' => true, 'data' => $this->aiService->getSettings($request->user()),]);
    }
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate(['model' => ['sometimes', 'string', Rule::in(['gpt', 'gemini', 'claude']),], 'creativity' => ['sometimes', 'integer', 'min:0', 'max:100',], 'enabled' => ['sometimes', 'boolean',],]);
        $settings = $this->aiService->updateSettings($request->user(), $data);
        return response()->json(['status' => true, 'message' => 'تنظیمات هوش مصنوعی با موفقیت ذخیره شد.', 'data' => $settings,]);
    }
}
