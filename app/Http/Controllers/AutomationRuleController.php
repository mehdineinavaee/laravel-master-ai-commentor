<?php

namespace App\Http\Controllers;

use App\Models\AutomationRule;
use App\Services\Automation\AutomationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AutomationRuleController extends Controller
{
    public function __construct(
        protected AutomationService $automationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', AutomationRule::class);

        $rules = $this->automationService->listRulesForUser(
            $request->user(),
            [
                'scope' =>
                $request->query('scope'),

                'automation_id' =>
                $request->query('automation_id'),

                'account_id' =>
                $request->query('account_id'),

                'search' =>
                $request->query('search'),

                'per_page' =>
                $request->integer('per_page', 15),
            ]
        );

        return response()->json([
            'status' => true,
            'data' => $rules,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', AutomationRule::class);

        $data = $this->validated($request);

        $rule = $this->automationService->createRule(
            $request->user(),
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'قانون با موفقیت ایجاد شد.',
            'data' => $rule,
        ], 201);
    }

    public function update(
        Request $request,
        AutomationRule $rule
    ): JsonResponse {
        Gate::authorize('update', $rule);

        $data = $this->validated($request);

        $rule = $this->automationService->updateRule(
            $request->user(),
            $rule,
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'قانون با موفقیت به‌روزرسانی شد.',
            'data' => $rule,
        ]);
    }

    public function toggle(
        Request $request,
        AutomationRule $rule
    ): JsonResponse {
        Gate::authorize('toggle', $rule);

        $rule = $this->automationService->toggleRule($rule);

        return response()->json([
            'status' => true,
            'message' => $rule->is_active
                ? 'قانون فعال شد.'
                : 'قانون غیرفعال شد.',
            'data' => $rule,
        ]);
    }

    public function destroy(
        Request $request,
        AutomationRule $rule
    ): JsonResponse {
        Gate::authorize('delete', $rule);

        $this->automationService->deleteRule($rule);

        return response()->json([
            'status' => true,
            'message' => 'قانون حذف شد.',
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'instagram_account_id' => [
                'nullable',
                'integer',
                'exists:instagram_accounts,id',
            ],

            'automation_id' => [
                'nullable',
                'integer',
                'exists:automations,id',
            ],

            'scope' => [
                'nullable',
                'string',
                'in:comment,direct,story,mention,any',
            ],

            'title' => [
                'nullable',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'condition' => [
                'nullable',
                'string',
                'in:keyword,question,sentiment,language,always',
            ],

            'operator' => [
                'nullable',
                'string',
                'in:contains,equals,starts_with,ends_with,regex,any',
            ],

            'value' => [
                'nullable',
                'string',
                'max:255',
            ],

            'action' => [
                'nullable',
                'string',
                'in:reply,send_direct,like,hide,delete,notify',
            ],

            'response' => [
                'nullable',
                'string',
            ],

            'config' => [
                'nullable',
                'array',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],

            'priority' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
        ]);
    }
}
