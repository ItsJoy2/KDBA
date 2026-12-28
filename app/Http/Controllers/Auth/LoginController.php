<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $identifier = trim(
            $request->string('login')->toString()
        );

        $password = $request->input('password');

        $user = $this->findUser($identifier);

        if (
            ! $user
            || ! Hash::check($password, $user->password)
            || ! in_array($user->status, ['Active', 'Member'], true)
        ) {
            throw ValidationException::withMessages([
                'login' => [
                    'The supplied credentials are invalid.',
                ],
            ]);
        }

        /*
         * Do not authenticate until the required 2FA check succeeds.
         */
        $authenticatorEnabled = $user->hasTwoFactorAuthenticator();
        $smsEnabled = $user->hasTwoFactorPhone();

        if (
            $user->two_factor_enabled
            && ($authenticatorEnabled || $smsEnabled)
        ) {
            $request->session()->regenerate();

            $request->session()->put([
                'auth.pending_user_id' => $user->id,
                'auth.pending_remember' => $request->boolean('remember'),
                'auth.pending_method' => $authenticatorEnabled
                    ? 'authenticator'
                    : 'sms',
                'auth.pending_expires_at' => now()
                    ->addMinutes(5)
                    ->timestamp,
            ]);

            return redirect()->route('auth.2fa.create');
        }

        /*
         * Clear any previous pending authentication state.
         */
        $request->session()->forget([
            'auth.pending_user_id',
            'auth.pending_remember',
            'auth.pending_method',
            'auth.pending_expires_at',
        ]);

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        return redirect()->to($this->dashboardPath($user));
    }

    /**
     * Find user using email or normalized mobile number.
     */
    private function findUser(string $identifier): ?User
    {
        /*
         * Email login.
         */
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return User::query()
                ->whereRaw(
                    'LOWER(TRIM(email)) = ?',
                    [strtolower($identifier)]
                )
                ->first();
        }

        /*
         * Mobile login.
         */
        $mobile = $this->normalizeMobileNumber($identifier);

        if ($mobile === '') {
            return null;
        }

        return User::query()
            ->where('mobile', $mobile)
            ->first();
    }

    /**
     * Normalize Bangladeshi mobile number formats.
     *
     * Examples:
     * 01576574450    => 01576574450
     * +8801576574450 => 01576574450
     * 8801576574450  => 01576574450
     * 1576574450     => 01576574450
     */
    private function normalizeMobileNumber(string $mobile): string
    {
        $banglaDigits = [
            '০', '১', '২', '৩', '৪',
            '৫', '৬', '৭', '৮', '৯',
        ];

        $englishDigits = [
            '0', '1', '2', '3', '4',
            '5', '6', '7', '8', '9',
        ];

        $mobile = str_replace(
            $banglaDigits,
            $englishDigits,
            $mobile
        );

        $mobile = preg_replace('/\D+/', '', $mobile) ?? '';

        if (str_starts_with($mobile, '8801')) {
            $mobile = '0' . substr($mobile, 2);
        } elseif (
            str_starts_with($mobile, '1')
            && strlen($mobile) === 10
        ) {
            $mobile = '0' . $mobile;
        }

        return $mobile;
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'You have been logged out.');
    }

    private function dashboardPath(User $user): string
    {
        return route('dashboard');
    }
}
