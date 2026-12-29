<?php

namespace App\Http\Controllers;

use App\Models\ShirtCampaign;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private const MAX_FAILED_ATTEMPTS = 5;
    private const LOCKOUT_MINUTES = 15;

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $loginInput = trim($request->input('login'));
        $password   = (string) $request->input('password');

        // Support username (FR-01) and email fallback
        $userQuery = User::query();
        if (Schema::hasColumn('users', 'username')) {
            $userQuery->where(function ($q) use ($loginInput) {
                $q->where('username', $loginInput)
                  ->orWhere('email', $loginInput);
            });
        } else {
            $userQuery->where('email', $loginInput);
        }

        $user = $userQuery->first();

        if (!$user) {
            return back()
                ->withErrors(['login' => 'Invalid username/email or password.'])
                ->withInput($request->only('login'));
        }

        // Check if account is deactivated (FR-05)
        if (Schema::hasColumn('users', 'is_active') && !$user->is_active) {
            return back()
                ->withErrors(['login' => 'Your account has been deactivated. Please contact the administrator.'])
                ->withInput($request->only('login'));
        }

        // Check if account is currently locked (FR-02)
        if (Schema::hasColumn('users', 'locked_until') && !empty($user->locked_until)) {
            $lockedUntil = Carbon::parse($user->locked_until);
            if (Carbon::now()->lt($lockedUntil)) {
                $minutesLeft = max(1, (int) ceil(Carbon::now()->diffInSeconds($lockedUntil) / 60));
                return back()
                    ->withErrors([
                        'login' => "Account is locked due to multiple failed login attempts. Try again in {$minutesLeft} minute(s).",
                    ])
                    ->withInput($request->only('login'));
            }

            // Lock expired: reset counter
            $resetData = [];
            if (Schema::hasColumn('users', 'failed_login_attempts')) {
                $resetData['failed_login_attempts'] = 0;
            }
            $resetData['locked_until'] = null;
            $user->forceFill($resetData)->save();
        }

        // Verify password
        if (!Hash::check($password, $user->password)) {
            if (Schema::hasColumn('users', 'failed_login_attempts')) {
                $attempts = ((int) $user->failed_login_attempts) + 1;
                $updates = ['failed_login_attempts' => $attempts];

                if ($attempts >= self::MAX_FAILED_ATTEMPTS && Schema::hasColumn('users', 'locked_until')) {
                    $updates['locked_until'] = Carbon::now()->addMinutes(self::LOCKOUT_MINUTES);
                    $user->forceFill($updates)->save();

                    return back()
                        ->withErrors([
                            'login' => 'Account locked for 15 minutes after 5 consecutive failed login attempts.',
                        ])
                        ->withInput($request->only('login'));
                }

                $user->forceFill($updates)->save();
                $remaining = max(0, self::MAX_FAILED_ATTEMPTS - $attempts);

                return back()
                    ->withErrors([
                        'login' => "Invalid username/email or password. ({$remaining} attempt(s) remaining before 15-minute lockout.)",
                    ])
                    ->withInput($request->only('login'));
            }

            return back()
                ->withErrors(['login' => 'Invalid username/email or password.'])
                ->withInput($request->only('login'));
        }

        // Successful login: reset failed attempts and lock
        $clearData = [];
        if (Schema::hasColumn('users', 'failed_login_attempts')) {
            $clearData['failed_login_attempts'] = 0;
        }
        if (Schema::hasColumn('users', 'locked_until')) {
            $clearData['locked_until'] = null;
        }
        if (!empty($clearData)) {
            $user->forceFill($clearData)->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $role = strtolower((string) ($user->role ?? 'student'));
        if (in_array($role, ['admin', 'administrator', 'treasurer'], true)) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    public function showRegister()
    {
        $campaigns = ShirtCampaign::query()
            ->when(Schema::hasColumn('shirt_campaigns', 'is_active'), fn ($q) => $q->where('is_active', 1))
            ->when(Schema::hasColumn('shirt_campaigns', 'created_at'), fn ($q) => $q->latest(), fn ($q) => $q->orderByDesc('id'))
            ->get();

        return view('auth.register', compact('campaigns'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'username'              => 'required|string|max:100|alpha_dash|unique:users,username',
            'email'                 => 'required|email|max:255|unique:users,email',
            'password'              => 'required|string|min:6|confirmed',
            'department'            => 'nullable|string|max:100',
            'year_level'            => 'nullable|string|max:50',
            'section'               => 'nullable|string|max:100',
            'preferred_campaign_id' => 'nullable|integer|exists:shirt_campaigns,id',
            'preferred_design'      => 'nullable|string|max:255',
        ]);

        $preferredDesign = $validated['preferred_design'] ?? null;
        if (!$preferredDesign && !empty($validated['preferred_campaign_id'])) {
            $campaign = ShirtCampaign::find($validated['preferred_campaign_id']);
            $preferredDesign = $campaign?->title;
        }

        $userData = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ];

        $candidates = [
            'username'              => $validated['username'],
            'role'                  => 'Student',
            'is_active'             => 1,
            'failed_login_attempts' => 0,
            'locked_until'          => null,
            'department'            => $validated['department'] ?? null,
            'year_level'            => $validated['year_level'] ?? null,
            'section'               => $validated['section'] ?? null,
            'preferred_campaign_id' => $validated['preferred_campaign_id'] ?? null,
            'preferred_design'      => $preferredDesign,
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn('users', $col)) {
                $userData[$col] = $val;
            }
        }

        $user = User::create($userData);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Account created! You can now select and order your org shirt.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]
        );

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $request->email,
        ])->with('status', 'Reset token generated. Enter your new password below.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();
        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired reset token.'])->withInput();
        }

        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()
            ->route('login')
            ->with('success', 'Password updated successfully! You can now log in.');
    }
}