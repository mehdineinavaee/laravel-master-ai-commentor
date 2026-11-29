<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\InstagramAccount;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserRole;
use App\Models\UserSecurity;
use App\Models\VerificationCode;
use Illuminate\Database\Seeder;

class DevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Development User
        |--------------------------------------------------------------------------
        */

        $user = User::query()->first();

        if (!$user) {
            $user = User::create([
                'is_active' => true,
                'current_role_id' => 2,
                'first_name' => 'مهدی',
                'last_name' => 'نینوایی',
                'username' => '9191785593',
                'password' => '12345678',
            ]);

            $user = UserProfile::create([
                'user_id' => 1,
            ]);

            $user = UserRole::create([
                'user_id' => 1,
                'role_id' => 2,
            ]);

            $user = UserSecurity::create([
                'user_id' => 1,
            ]);

            $user = VerificationCode::create([
                'user_id' => 1,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Plans
        |--------------------------------------------------------------------------
        */

        $freePlan = Plan::updateOrCreate(
            ['slug' => 'free'],
            [
                'name' => 'Free',
                'description' => 'Free development plan',
                'price' => 0,
                'currency' => 'USD',
                'billing_period' => 'monthly',
                'limits' => [
                    'instagram_accounts' => 1,
                    'messages_per_month' => 100,
                    'ai_requests_per_month' => 50,
                ],
                'is_active' => true,
            ]
        );

        $proPlan = Plan::updateOrCreate(
            ['slug' => 'pro'],
            [
                'name' => 'Pro',
                'description' => 'Professional development plan',
                'price' => 29.00,
                'currency' => 'USD',
                'billing_period' => 'monthly',
                'limits' => [
                    'instagram_accounts' => 5,
                    'messages_per_month' => 5000,
                    'ai_requests_per_month' => 2000,
                ],
                'is_active' => true,
            ]
        );

        Plan::updateOrCreate(
            ['slug' => 'business'],
            [
                'name' => 'Business',
                'description' => 'Business development plan',
                'price' => 99.00,
                'currency' => 'USD',
                'billing_period' => 'monthly',
                'limits' => [
                    'instagram_accounts' => 20,
                    'messages_per_month' => 50000,
                    'ai_requests_per_month' => 20000,
                ],
                'is_active' => true,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Active Subscription
        |--------------------------------------------------------------------------
        */

        Subscription::updateOrCreate(
            [
                'user_id' => $user->id,
                'status' => 'active',
            ],
            [
                'plan_id' => $proPlan->id,
                'starts_at' => now(),
                'ends_at' => now()->addYear(),
                'cancelled_at' => null,
                'provider' => 'fake',
                'provider_subscription_id' => 'dev-sub-' . $user->id,
                'metadata' => [
                    'environment' => 'development',
                ],
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Development Instagram Account
        |--------------------------------------------------------------------------
        */

        $account = InstagramAccount::withTrashed()
            ->where('external_id', 'fake-instagram-001')
            ->first();

        if ($account) {
            if ($account->trashed()) {
                $account->restore();
            }

            $account->update([
                'owner_user_id' => $user->id,
                'provider' => 'fake',
                'username' => 'master_ai_demo',
                'display_name' => 'Master AI Demo',
                'status' => 'connected',
                'access_token' => 'fake-access-token',
                'connected_at' => now(),
            ]);
        } else {
            $account = InstagramAccount::create([
                'owner_user_id' => $user->id,
                'provider' => 'fake',
                'external_id' => 'fake-instagram-001',
                'username' => 'master_ai_demo',
                'display_name' => 'Master AI Demo',
                'profile_picture' => null,
                'status' => 'connected',
                'access_token' => 'fake-access-token',
                'token_expires_at' => now()->addYear(),
                'provider_data' => [
                    'environment' => 'development',
                ],
                'connected_at' => now(),
                'last_synced_at' => now(),
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Account User / Owner Access
        |--------------------------------------------------------------------------
        */

        $account->users()->syncWithoutDetaching([
            $user->id => [
                'role' => 'owner',
                'deleted_at' => null,
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Development Conversation
        |--------------------------------------------------------------------------
        */

        Conversation::withTrashed()
            ->where('instagram_account_id', $account->id)
            ->where('external_id', 'fake-conversation-001')
            ->restore();

        Conversation::updateOrCreate(
            [
                'instagram_account_id' => $account->id,
                'external_id' => 'fake-conversation-001',
            ],
            [
                'participant_external_id' => 'fake-user-001',
                'participant_username' => 'test_customer',
                'participant_name' => 'Test Customer',
                'participant_profile_picture' => null,
                'status' => 'active',
                'last_message_at' => null,
                'last_message_preview' => 'گفتگوی تستی',
                'unread_count' => 0,
                'metadata' => [
                    'environment' => 'development',
                ],
            ]
        );
    }
}
