<?php

namespace App\Http\Controllers;

use App\Models\Automation;
use App\Services\Automation\AutomationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AutomationController extends Controller
{
    public function __construct(
        protected AutomationService $automationService
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Automation::class);

        $automations = $this->automationService->listForUser(
            $request->user(),
            [
                'type' =>
                $request->query('type'),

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
            'data' => $automations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('create', Automation::class);

        $data = $request->validate([
            'instagram_account_id' => [
                'nullable',
                'integer',
                'exists:instagram_accounts,id',
            ],

            'type' => [
                'required',
                'string',
                'in:comment,direct,story,mention,keyword,rule',
            ],

            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'trigger_type' => [
                'nullable',
                'string',
                'in:keyword,ai,welcome,follow_up,any',
            ],

            'trigger_operator' => [
                'nullable',
                'string',
                'in:contains,equals,starts_with,ends_with,regex,any',
            ],

            'trigger_value' => [
                'nullable',
                'string',
                'max:255',
            ],

            'action_type' => [
                'nullable',
                'string',
                'in:reply,send_direct,like,hide,delete,notify',
            ],

            'action_config' => [
                'nullable',
                'array',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],

            'priority' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
        ]);

        $automation = $this->automationService->create(
            $request->user(),
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'اتوماسیون با موفقیت ایجاد شد.',
            'data' => $automation,
        ], 201);
    }

    public function show(
        Request $request,
        Automation $automation
    ): JsonResponse {
        Gate::authorize('view', $automation);

        return response()->json([
            'status' => true,
            'data' => $automation,
        ]);
    }

    public function update(
        Request $request,
        Automation $automation
    ): JsonResponse {
        Gate::authorize('update', $automation);

        $data = $request->validate([
            'instagram_account_id' => [
                'nullable',
                'integer',
                'exists:instagram_accounts,id',
            ],

            'type' => [
                'sometimes',
                'string',
                'in:comment,direct,story,mention,keyword,rule',
            ],

            'title' => [
                'sometimes',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'trigger_type' => [
                'sometimes',
                'string',
                'in:keyword,ai,welcome,follow_up,any',
            ],

            'trigger_operator' => [
                'sometimes',
                'string',
                'in:contains,equals,starts_with,ends_with,regex,any',
            ],

            'trigger_value' => [
                'nullable',
                'string',
                'max:255',
            ],

            'action_type' => [
                'sometimes',
                'string',
                'in:reply,send_direct,like,hide,delete,notify',
            ],

            'action_config' => [
                'nullable',
                'array',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],

            'priority' => [
                'sometimes',
                'integer',
                'min:0',
                'max:9999',
            ],
        ]);

        $automation = $this->automationService->update(
            $request->user(),
            $automation,
            $data
        );

        return response()->json([
            'status' => true,
            'message' => 'اتوماسیون با موفقیت به‌روزرسانی شد.',
            'data' => $automation,
        ]);
    }

    public function toggle(
        Request $request,
        Automation $automation
    ): JsonResponse {
        Gate::authorize('toggle', $automation);

        $automation = $this->automationService->toggle(
            $automation
        );

        return response()->json([
            'status' => true,
            'message' => $automation->is_active
                ? 'اتوماسیون فعال شد.'
                : 'اتوماسیون غیرفعال شد.',
            'data' => $automation,
        ]);
    }

    public function destroy(
        Request $request,
        Automation $automation
    ): JsonResponse {
        Gate::authorize('delete', $automation);

        $this->automationService->delete($automation);

        return response()->json([
            'status' => true,
            'message' => 'اتوماسیون حذف شد.',
        ]);
    }
}
