<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Models\AIKnowledgeSource;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AIKnowledgeController extends Controller
{
    public function __construct(protected AIService $aiService) {}
    public function index(Request $request): JsonResponse
    {
        return response()->json(['status' => true, 'data' => $this->aiService->getKnowledge($request->user()),]);
    }
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:255',], 'type' => ['nullable', 'string', 'max:50',], 'size' => ['nullable', 'integer', 'min:0',], 'path' => ['nullable', 'string', 'max:1000',], 'content' => ['nullable', 'string',], 'metadata' => ['nullable', 'array',],]);
        $source = $this->aiService->addKnowledge($request->user(), $data);
        return response()->json(['status' => true, 'message' => 'منبع دانش با موفقیت اضافه شد.', 'data' => $source,], 201);
    }
    public function destroy(Request $request, AIKnowledgeSource $source): JsonResponse
    {
        $this->aiService->deleteKnowledge($request->user(), $source);
        return response()->json(['status' => true, 'message' => 'منبع دانش حذف شد.',]);
    }
}
