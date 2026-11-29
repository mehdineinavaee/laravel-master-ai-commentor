<?php

namespace App\Services\Automation;

use App\Models\Automation;
use App\Models\AutomationRule;
use App\Models\InstagramAccount;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AutomationService
{
    /*
     * فهرست اتوماسیون‌های قابل دسترس برای کاربر.
     */
    public function listForUser(
        User $user,
        array $filters = []
    ) {
        $automations = Automation::query()
            ->with('instagramAccount:id,username,display_name')
            ->where(function (Builder $query) use ($user) {
                $query
                    ->whereNull('instagram_account_id')
                    ->orWhereHas(
                        'instagramAccount',
                        function (Builder $accountQuery) use ($user) {
                            $accountQuery->where(
                                'owner_user_id',
                                $user->id
                            )->orWhereHas(
                                'users',
                                fn(Builder $userQuery) =>
                                $userQuery->where(
                                    'users.id',
                                    $user->id
                                )
                            );
                        }
                    );
            })
            ->when(
                isset($filters['type']),
                fn(Builder $query) =>
                $query->where('type', $filters['type'])
            )
            ->when(
                isset($filters['account_id']),
                fn(Builder $query) =>
                $query->where(
                    'instagram_account_id',
                    $filters['account_id']
                )
            )
            ->when(
                !empty($filters['search']),
                fn(Builder $query) =>
                $query->where(
                    'title',
                    'like',
                    '%' . $filters['search'] . '%'
                )
            )
            ->orderByDesc('is_active')
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 15);


        $automations->getCollection()->transform(
            function (Automation $automation) {
                $automation->setAttribute(
                    'response',
                    data_get(
                        $automation->action_config,
                        'response',
                        ''
                    )
                );

                return $automation;
            }
        );

        return $automations;
    }


    public function create(User $user, array $data): Automation
    {
        return DB::transaction(function () use ($user, $data) {
            $accountId = $data['instagram_account_id'] ?? null;

            if ($accountId !== null) {
                $this->assertAccountAccessible($user, (int) $accountId);
            }

            return Automation::create([
                'instagram_account_id' => $accountId,

                'type' =>
                $data['type'] ?? 'comment',

                'title' =>
                $data['title'],

                'description' =>
                $data['description'] ?? null,

                'trigger_type' =>
                $data['trigger_type'] ?? 'keyword',

                'trigger_operator' =>
                $data['trigger_operator'] ?? 'contains',

                'trigger_value' =>
                $data['trigger_value'] ?? null,

                'action_type' =>
                $data['action_type'] ?? 'reply',

                'action_config' =>
                $data['action_config'] ?? null,

                'is_active' =>
                $data['is_active'] ?? false,

                'priority' =>
                $data['priority'] ?? 0,
            ]);
        });
    }

    public function update(
        User $user,
        Automation $automation,
        array $data
    ): Automation {
        return DB::transaction(
            function () use ($user, $automation, $data) {
                if (
                    isset(
                        $data['instagram_account_id']
                    ) &&
                    $data['instagram_account_id'] !==
                    $automation->instagram_account_id
                ) {
                    $this->assertAccountAccessible(
                        $user,
                        (int) $data['instagram_account_id']
                    );
                }

                $automation->fill(
                    collect($data)->only([
                        'instagram_account_id',
                        'type',
                        'title',
                        'description',
                        'trigger_type',
                        'trigger_operator',
                        'trigger_value',
                        'action_type',
                        'action_config',
                        'is_active',
                        'priority',
                    ])->all()
                );

                $automation->save();

                return $automation->fresh();
            }
        );
    }

    public function toggle(Automation $automation): Automation
    {
        $automation->update([
            'is_active' => !$automation->is_active,
        ]);

        return $automation->fresh();
    }

    public function delete(Automation $automation): void
    {
        $automation->delete();
    }

    /*
     * فهرست قوانین (اتوماسیون یا مستقل) برای کاربر.
     */
    public function listRulesForUser(
        User $user,
        array $filters = []
    ) {
        return AutomationRule::query()
            ->with('instagramAccount:id,username,display_name')
            ->when(
                isset($filters['scope']),
                fn(Builder $query) =>
                $query->where('scope', $filters['scope'])
            )
            ->when(
                isset($filters['automation_id']),
                fn(Builder $query) =>
                $query->where(
                    'automation_id',
                    $filters['automation_id']
                )
            )
            ->when(
                isset($filters['account_id']),
                fn(Builder $query) =>
                $query->where(
                    'instagram_account_id',
                    $filters['account_id']
                )
            )
            ->when(
                !empty($filters['search']),
                fn(Builder $query) =>
                $query->where(
                    'value',
                    'like',
                    '%' . $filters['search'] . '%'
                )
            )
            ->orderByDesc('is_active')
            ->orderByDesc('priority')
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function createRule(User $user, array $data): AutomationRule
    {
        return DB::transaction(function () use ($user, $data) {
            $accountId = $data['instagram_account_id'] ?? null;

            if ($accountId !== null) {
                $this->assertAccountAccessible($user, (int) $accountId);
            }

            return AutomationRule::create([
                'instagram_account_id' => $accountId,

                'automation_id' =>
                $data['automation_id'] ?? null,

                'scope' =>
                $data['scope'] ?? 'any',

                'title' =>
                $data['title'] ?? null,

                'description' =>
                $data['description'] ?? null,

                'condition' =>
                $data['condition'] ?? 'keyword',

                'operator' =>
                $data['operator'] ?? 'contains',

                'value' =>
                $data['value'] ?? null,

                'action' =>
                $data['action'] ?? 'reply',

                'response' =>
                $data['response'] ?? null,

                'config' =>
                $data['config'] ?? null,

                'is_active' =>
                $data['is_active'] ?? true,

                'priority' =>
                $data['priority'] ?? 0,
            ]);
        });
    }

    public function updateRule(
        User $user,
        AutomationRule $rule,
        array $data
    ): AutomationRule {
        return DB::transaction(
            function () use ($user, $rule, $data) {
                if (
                    isset(
                        $data['instagram_account_id']
                    ) &&
                    $data['instagram_account_id'] !==
                    $rule->instagram_account_id
                ) {
                    $this->assertAccountAccessible(
                        $user,
                        (int) $data['instagram_account_id']
                    );
                }

                $rule->fill(
                    collect($data)->only([
                        'instagram_account_id',
                        'automation_id',
                        'scope',
                        'title',
                        'description',
                        'condition',
                        'operator',
                        'value',
                        'action',
                        'response',
                        'config',
                        'is_active',
                        'priority',
                    ])->all()
                );

                $rule->save();

                return $rule->fresh();
            }
        );
    }

    public function toggleRule(AutomationRule $rule): AutomationRule
    {
        $rule->update([
            'is_active' => !$rule->is_active,
        ]);

        return $rule->fresh();
    }

    public function deleteRule(AutomationRule $rule): void
    {
        $rule->delete();
    }

    /*
     * اولین قانون فعال که با متن داده‌شده
     * مطابقت دارد را برمی‌گرداند.
     */
    public function matchRule(
        ?InstagramAccount $account,
        string $text,
        string $scope = 'comment'
    ): ?AutomationRule {
        if (blank(trim($text))) {
            return null;
        }

        $rules = AutomationRule::query()
            ->where('is_active', true)
            ->where('condition', 'keyword')
            ->where(function (Builder $query) use ($scope) {
                $query->where('scope', 'any')
                    ->orWhere('scope', $scope);
            })
            ->where(function (Builder $query) use ($account) {
                $query->whereNull('instagram_account_id');

                if ($account) {
                    $query->orWhere(
                        'instagram_account_id',
                        $account->id
                    );
                }
            })
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();

        foreach ($rules as $rule) {
            if (
                $this->matches(
                    $text,
                    $rule->operator,
                    (string) $rule->value
                )
            ) {
                return $rule;
            }
        }

        return null;
    }

    public function markRuleMatched(AutomationRule $rule): void
    {
        $rule->increment('matched_count');

        $rule->update([
            'last_matched_at' => now(),
        ]);
    }

    public function markAutomationRun(Automation $automation): void
    {
        $automation->increment('run_count');

        $automation->update([
            'last_run_at' => now(),
        ]);
    }

    private function matches(
        string $text,
        string $operator,
        string $value
    ): bool {
        if ($operator === 'any' || blank($value)) {
            return $operator === 'any';
        }

        return match ($operator) {
            'contains' =>
            mb_stripos($text, $value) !== false,

            'equals' =>
            mb_strtolower(trim($text)) ===
                mb_strtolower(trim($value)),

            'starts_with' =>
            mb_stripos(
                trim($text),
                $value
            ) === 0,

            'ends_with' =>
            mb_substr(
                mb_strtolower(trim($text)),
                -mb_strlen($value)
            ) === mb_strtolower($value),

            'regex' =>
            @preg_match(
                '/' . $value . '/iu'
            ) === 1 &&
                preg_match(
                    '/' . $value . '/iu',
                    $text
                ) === 1,

            default => false,
        };
    }

    private function assertAccountAccessible(
        User $user,
        int $accountId
    ): void {
        $exists = InstagramAccount::query()
            ->where('id', $accountId)
            ->where(function (Builder $query) use ($user) {
                $query->where(
                    'owner_user_id',
                    $user->id
                )->orWhereHas(
                    'users',
                    fn(Builder $q) =>
                    $q->where('users.id', $user->id)
                );
            })
            ->exists();

        if (!$exists) {
            throw new \InvalidArgumentException(
                'Instagram account is not accessible.'
            );
        }
    }
}
