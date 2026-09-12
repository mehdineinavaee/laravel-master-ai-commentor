<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use App\Helper\AuthTokenService;
use App\Helper\CheckCodeRequestLimit;
use App\Helper\EnsureUserAccountAccessible;
use App\Helper\PasswordValidator;
// use App\Helper\ShortMessageService;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    private $active_code_id;
    private $temporary_code_id;

    public function __construct()
    {
        $this->active_code_id = env("SMS_ACTIVE_CODE_ID");
        $this->temporary_code_id = env("SMS_TEMPORARY_CODE_ID");
    }

    protected function generateAuthResponse(User $user, bool $remember = false)
    {
        $user = $user->load([
            'profile.province',
            'profile.city',
            'roles.permissions',
        ]);

        if ($user->roles->count() === 1) {
            $user->current_role_id = $user->roles->first()->id;
        } else {
            $highestPriorityRole = $user->roles->sortByDesc('priority')->first();
            $user->current_role_id = $highestPriorityRole->id;
        }

        $user->save();

        $currentRole = $user->roles->firstWhere('id', $user->current_role_id);

        $ATS = new AuthTokenService($user);

        $accessToken = $ATS->setAccessTokenExp($remember);
        $refreshToken = $ATS->setRefreshTokenExp($remember);

        return response()->json([
            'status' => 200,
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'bearer',
            'expires_in' => $ATS->getAccessTTL($remember) * 60, // تبدیل دقیقه به ثانیه
            'user' => $user,
            'current_role' => $currentRole,
        ]);
    }

    public function activeAccount(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'active_code' => ['required', 'numeric', 'digits:4'],
        ]);

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user) {
            if ($user->is_active) {
                throw ValidationException::withMessages([
                    'popup' => ['حساب کاربری فعال است.'],
                ]);
            } else {
                $codeRequestLimit = new CheckCodeRequestLimit;
                $codeRequestLimit->timeOutActivation($user);

                $verificationCode = $user->verificationCode;

                if (!$verificationCode) {
                    throw ValidationException::withMessages([
                        'popup' => ['کد فعال‌سازی برای این کاربر یافت نشد'],
                    ]);
                }

                if ($verificationCode->code === (string)($request->active_code)) {
                    $user->update([
                        'is_active' => true,
                    ]);
                    $verificationCode->update([
                        'code' => null,
                        'sent_at' => null,
                        'expires_at' => null,
                        'requests_count' => 0,
                    ]);
                    return $this->generateAuthResponse($user, false);
                } else {
                    throw ValidationException::withMessages([
                        'popup' => ['کد فعال‌سازی وارد شده اشتباه است'],
                    ]);
                }
            }
        } else {
            throw ValidationException::withMessages([
                'popup' => ['کاربری با این شماره تماس یافت نشد'],
            ]);
        }
    }

    public function generateActivationCode(Request $request)
    {
        $request->validate([
            'username' => ['required'],
        ]);

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user) {
            if ($user->is_active) {
                throw ValidationException::withMessages([
                    'popup' => ['حساب کاربری فعال است.'],
                ]);
            } else {
                $codeRequestLimit = new CheckCodeRequestLimit;
                $codeRequestLimit->checkCodeRequestLimit($user);

                $verificationCode = $user->verificationCode;

                $active_code = random_int(1000, 9999);

                $verificationCode->update([
                    'code' => $active_code,
                    'sent_at' => time(),
                    'expires_at' => now()->addMinute(),
                    // 'expires_at' => now()->addMinutes(2),
                    'requests_count' => $verificationCode->requests_count + 1,
                ]);

                // $shortMessageService = new ShortMessageService(
                //     $this->active_code_id,
                //     $user,
                //     $active_code
                // );
                // $shortMessageService->sendMessage();

                return response()->json([
                    'status' => 200,
                    'message' => 'کد فعال‌سازی جدید ارسال شد'
                ]);
            }
        }

        throw ValidationException::withMessages([
            'popup' => ['کاربری با این شماره تماس یافت نشد'],
        ]);
    }

    public function generateTemporaryCode(Request $request)
    {
        $request->validate([
            'username' => ['required'],
        ]);

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user) {
            $codeRequestLimit = new CheckCodeRequestLimit;
            $codeRequestLimit->checkCodeRequestLimit($user);

            $verificationCode = $user->verificationCode;

            $temporary_code = random_int(1000, 9999);

            $verificationCode->update([
                'code' => $temporary_code,
                'sent_at' => time(),
                'expires_at' => now()->addMinute(),
                // 'expires_at' => now()->addMinutes(2),
                'requests_count' => $verificationCode->requests_count + 1,
            ]);

            // $shortMessageService = new ShortMessageService(
            //     $this->temporary_code_id,
            //     $user,
            //     $temporary_code
            // );
            // $shortMessageService->sendMessage();

            return response()->json([
                'status' => 200,
                'message' => 'رمز موقت جدید ارسال شد'
            ]);
        }

        throw ValidationException::withMessages([
            'popup' => ['کاربری با این شماره تماس یافت نشد'],
        ]);
    }

    public function recoveryPassword(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'temporary_code' => ['required', 'numeric', 'digits:4'],
            'new_password' => 'required|min:8|max:100',
            'confirm_password' => 'required|same:new_password'
        ]);

        $pv = new PasswordValidator($request->new_password, 'new_password');
        $pv->passwordValidates();

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user) {
            $codeRequestLimit = new CheckCodeRequestLimit;
            $codeRequestLimit->timeOutActivation($user);

            $verificationCode = $user->verificationCode;

            if ($verificationCode->code === (string)($request->temporary_code)) {
                $verificationCode->update([
                    'password' => bcrypt($request->new_password),
                    'code' => null,
                    'sent_at' => null,
                    'expires_at' => null,
                ]);

                return response()->json([
                    'status' => 200,
                    'message' => 'رمز عبور با موفقیت تغییر کرد'
                ]);
            }
        }

        throw ValidationException::withMessages([
            'popup' => ['رمز موقت وارد شده اشتباه است'],
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|min:8|max:100',
            'new_password' => 'required|min:8|max:100',
            'confirm_password' => 'required|same:new_password'
        ]);

        $pv = new PasswordValidator($request->new_password, 'new_password');
        $pv->passwordValidates();

        $user = auth('api')->user();

        if (Hash::check($request->current_password, $user->password)) {
            $user->update([
                'password' => bcrypt($request->new_password)
            ]);

            return response()->json([
                'status' => 200,
                'user' => $user,
                'message' => 'رمز عبور با موفقیت تغییر کرد'
            ]);
        } else {
            throw ValidationException::withMessages([
                'current_password' => ['رمز فعلی اشتباه است'],
            ]);
        }
    }

    public function recoveryPasswordRequest(Request $request)
    {
        $request->validate([
            // 'username' => ['required','digits:11','numeric','regex:/^[0][9][0-9]{9,9}$/'],
            'username' => ['required'],
        ]);

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user) {
            $ensureAccountAccessible = new EnsureUserAccountAccessible(
                $user->is_active,
                $user->is_blocked,
                $user->is_suspended
            );
            $ensureAccountAccessible->ensureAccountIsAccessible();

            $verificationCode = $user->verificationCode;

            $codeRequestLimit = new CheckCodeRequestLimit;
            $codeRequestLimit->checkCodeRequestLimit($user);

            $temporary_code = random_int(1000, 9999);

            $verificationCode->update([
                'code' => $temporary_code,
                'sent_at' => now(),
                'expires_at' => now()->addMinute(),
                // 'expires_at' => now()->addMinutes(2),
                'requests_count' => $verificationCode->requests_count + 1,
            ]);

            // $shortMessageService = new ShortMessageService(
            //     $this->temporary_code_id,
            //     $user,
            //     $temporary_code
            // );
            // $res = $shortMessageService->sendMessage();

            return response()->json([
                // 'res' => $res,
                'status' => 200,
                'message' => 'رمز موقت به شماره تماس شما ارسال شد'
            ]);
        }

        throw ValidationException::withMessages([
            'popup' => ['کاربری با این شماره تماس یافت نشد'],
        ]);
    }

    public function register(Request $request)
    {
        DB::beginTransaction();

        try {
            $request->validate([
                'username' => ['required'],
                'password' => ['required', 'min:8', 'max:100'],
                'password_confirmation' => 'required|same:password'
            ]);

            $username = Str::of($request->username)->trim()->toString();

            if (!ctype_digit($username) || Str::startsWith($username, '0')) {
                throw ValidationException::withMessages([
                    'username' => 'موبایل نامعتبر است.',
                ]);
            }

            $pv = new PasswordValidator($request->password, 'password');
            $pv->passwordValidates();

            $active_code = random_int(1000, 9999);

            $user = User::where('username', $username)->first();

            if ($user) {
                if ($user->is_active) {
                    throw ValidationException::withMessages([
                        'username' => ['این موبایل از قبل ثبت شده است'],
                    ]);
                } else {
                    $verificationCode = $user->verificationCode;

                    $codeRequestLimit = new CheckCodeRequestLimit;
                    $codeRequestLimit->checkCodeRequestLimit($user);

                    $user->update([
                        'password' => Hash::make($request->password),
                    ]);

                    $verificationCode->update([
                        'code' => $active_code,
                        'sent_at' => now(),
                        'expires_at' => now()->addMinute(),
                        // 'expires_at' => now()->addMinutes(2),
                        'requests_count' => $verificationCode->requests_count + 1,
                    ]);
                }
            } else {
                $user = User::create([
                    'username' => $username,
                    'password' => Hash::make($request->password),
                ]);

                // ایجاد پروفایل خالی
                $user->profile()->create();

                // ایجاد اطلاعات امنیتی اولیه
                $user->security()->create();

                // ایجاد کد فعال‌سازی
                $user->verificationCode()->create([
                    'code' => $active_code,
                    'sent_at' => now(),
                    'expires_at' => now()->addMinute(),
                    // 'expires_at' => now()->addMinutes(2),
                ]);

                $roles = [2];
                $user->roles()->attach($roles);
            }

            // $shortMessageService = new ShortMessageService(
            //     $this->active_code_id,
            //     $user,
            //     $active_code
            // );
            // $shortMessageService->sendMessage();

            DB::commit();

            return response()->json([
                'status' => 200,
                'message' => 'کد فعال‌سازی به شماره تماس شما ارسال شد'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (!ctype_digit($request->username) || Str::startsWith($request->username, '0')) {
            throw ValidationException::withMessages([
                'username' => 'موبایل نامعتبر است.',
            ]);
        }

        $user = User::where('username', Str::of($request->username)->trim())->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $ensureAccountAccessible = new EnsureUserAccountAccessible(
                $user->is_active,
                $user->is_blocked,
                $user->is_suspended,
            );
            $ensureAccountAccessible->ensureAccountIsAccessible();

            return $this->generateAuthResponse($user, $request->boolean('remember'));
        }

        throw ValidationException::withMessages([
            'username' => ['اطلاعات وارد شده صحیح نمی‌باشد'],
        ]);
    }

    public function logout()
    {
        if (auth('api')->check()) {
            $current_user = auth('api')->user();

            $current_user->current_role_id = 1;
            $current_user->save();

            auth('api')->logout();
            return response()->json([
                'status' => 200,
                'message' => 'شما با موفقیت خارج شدید'
            ]);
        } else {
            return abort(401);
        }
    }

    public function refreshAccessToken(Request $request)
    {
        $refreshToken = $request->bearerToken();

        if (!$refreshToken) {
            return response()->json(['error' => 'Refresh token not provided'], 401);
        }

        try {
            $payload = JWTAuth::setToken($refreshToken)->getPayload();
            if ($payload->get('type') !== 'refresh') {
                return response()->json(['error' => 'Invalid token type'], 401);
            }

            $user = JWTAuth::setToken($refreshToken)->toUser();

            $remember = filter_var($payload->get('remember', false), FILTER_VALIDATE_BOOLEAN);

            $ATS = new AuthTokenService($user);
            $accessToken = $ATS->setAccessTokenExp($remember);
            $refreshToken = $ATS->setRefreshTokenExp($remember);

            return response()->json([
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'token_type' => 'bearer',
                'expires_in' => $ATS->getAccessTTL($remember) * 60, // تبدیل دقیقه به ثانیه
            ]);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json(['error' => 'Refresh token expired'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json(['error' => 'Invalid refresh token'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json(['error' => 'Could not refresh token'], 500);
        } catch (Exception $e) {
            return response()->json(['error' => 'Invalid refresh token'], 401);
        }
    }

    public function me()
    {
        $user = auth('api')->user()->load([
            'profile.province',
            'profile.city',
            'roles.permissions',
        ]);

        $currentRole = $user->roles->firstWhere(
            'id',
            $user->current_role_id
        );

        return response()->json([
            'user' => $user,
            'current_role' => $currentRole,
        ]);
    }

    public function switchRole(Request $request)
    {
        $user = auth('api')->user();
        $roleId = $request->role_id;

        if (!$user->roles->pluck('id')->contains($roleId)) {
            return response()->json([
                'message' => 'نقش غیرمجاز',
            ], 403);
        }

        $user->current_role_id = $roleId;
        $user->save();

        $currentRole = $user->roles->firstWhere('id', $roleId);

        return response()->json([
            'message' => 'تغییر نقش با موفقیت انجام شد',
            'current_role' => $currentRole,
        ]);
    }
}
