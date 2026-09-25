<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnectInstagramRequest;
use App\Models\InstagramAccount;
use App\Services\Instagram\InstagramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class InstagramAccountController extends Controller
{
    public function __construct(
        protected InstagramService $instagramService
    ) {}

    /**
     * List user's Instagram accounts.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $accounts = $user->instagramAccounts()
            ->withPivot('role')
            ->latest('instagram_accounts.created_at')
            ->paginate(12);

        return response()->json([
            'status' => true,
            'data' => $accounts,
        ]);
    }

    /**
     * Generate Instagram authorization URL.
     */
    public function connect(Request $request): JsonResponse
    {
        $url = $this->instagramService
            ->getAuthorizationUrl([
                'user_id' => $request->user()->id,
            ]);

        return response()->json([
            'status' => true,
            'data' => [
                'authorization_url' => $url,
            ],
        ]);
    }

    /**
     * Handle provider callback.
     */
    public function callback(
        ConnectInstagramRequest $request
    ): JsonResponse {
        $account = $this->instagramService->connect(
            $request->user(),
            $request->validated('code')
        );

        return response()->json([
            'status' => true,
            'message' => 'حساب اینستاگرام با موفقیت متصل شد.',
            'data' => [
                'account' => $account->load('owner'),
            ],
        ], 201);
    }

    /**
     * Show one Instagram account.
     */
    public function show(
        Request $request,
        InstagramAccount $account
    ): JsonResponse {
        Gate::authorize('view', $account);

        $account->load([
            'owner:id,username,first_name,last_name',
            'users:id,username,first_name,last_name',
        ]);

        return response()->json([
            'status' => true,
            'data' => [
                'account' => $account,
            ],
        ]);
    }

    /**
     * Disconnect Instagram account.
     */
    public function disconnect(
        Request $request,
        InstagramAccount $account
    ): JsonResponse {
        Gate::authorize('disconnect', $account);

        $this->instagramService->disconnect($account);

        return response()->json([
            'status' => true,
            'message' => 'حساب اینستاگرام با موفقیت قطع شد.',
        ]);
    }
}
