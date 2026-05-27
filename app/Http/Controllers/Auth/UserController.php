<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class UserController extends Controller
{
    public function login(Request $request): Response
    {
        if ($request->session()->has('user_id')) {
            $request->session()->forget('user_id');
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function showUpdatePasswordForm(Request $request): View|RedirectResponse
    {
        $userId = (int) ($request->session()->get('user_id') ?? $request->input('user_id') ?? 0);
        $user = UserAccount::query()->find($userId);

        if (! $user) {
            return redirect()->route('login')->withErrors(['general' => 'User not found.']);
        }

        return view('auth.update-password', ['user' => $user]);
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ],
            [
                'username.required' => 'Please enter your username to continue.',
                'password.required' => 'Please enter your password to continue.',
            ]
        );

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $username = (string) $request->input('username');
        $password = (string) $request->input('password');

        try {
            $user = UserAccount::query()->where('username', $username)->where('is_active', true)->first();

            if ($user && Hash::check($password, $user->password)) {
                $request->session()->regenerate();
                $request->session()->put('user_id', $user->id);

                if ($user->role === 'student') {
                    if (! $user->is_password_changed) {
                        return redirect()->route('password.update.page')->with('user_id', $user->id);
                    }

                    return redirect()->route('student.dashboard');
                }

                if ($user->role === 'teacher') {
                    return redirect()->route('teacher.dashboard');
                }

                return redirect()->route('dashboard');
            }

            return redirect()->back()->withErrors([
                'credentials' => 'The username or password you entered is incorrect. Please try again.',
            ])->withInput();
        } catch (\Throwable $throwable) {
            return redirect()->back()->withErrors([
                'general' => 'An error occurred during login. Please try again or contact support.',
            ])->withInput();
        }
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $sessionUserId = (int) ($request->session()->get('user_id') ?? 0);
        $fallbackUserId = (int) ($request->input('user_id') ?? 0);
        $userId = $sessionUserId > 0 ? $sessionUserId : $fallbackUserId;

        if ($userId <= 0) {
            return redirect()->route('login')->withErrors(['general' => 'Your session expired. Please log in again.']);
        }

        $request->session()->put('user_id', $userId);

        $validator = Validator::make(
            $request->all(),
            [
                'current_password' => ['required', 'string'],
                'password' => ['required', 'string', 'min:8', 'different:current_password', 'confirmed'],
            ],
            [
                'current_password.required' => 'Please enter your current password.',
                'password.required' => 'Please enter your new password.',
                'password.min' => 'New password must be at least 8 characters.',
                'password.different' => 'New password must be different from your current password.',
                'password.confirmed' => 'Password confirmation does not match.',
            ]
        );

        if ($validator->fails()) {
            return redirect()->route('password.update.page')
                ->with('user_id', $userId)
                ->withErrors($validator)
                ->withInput();
        }

        $currentPassword = (string) $request->input('current_password');
        $newPassword = (string) $request->input('password');

        try {
            $user = UserAccount::query()->find($userId);

            if (! $user) {
                return redirect()->route('password.update.page')
                    ->with('user_id', $userId)
                    ->withErrors(['general' => 'User not found.'])
                    ->withInput();
            }

            if (! Hash::check($currentPassword, $user->password)) {
                return redirect()->route('password.update.page')
                    ->with('user_id', $userId)
                    ->withErrors(['current_password' => 'Current password is incorrect.'])
                    ->withInput();
            }

            $user->update([
                'password' => Hash::make($newPassword),
                'is_password_changed' => true,
            ]);

            $request->session()->put('user_id', $user->id);

            if ($user->role === 'student') {
                return redirect()->route('student.dashboard')
                    ->with('status', 'Your password has been updated successfully.');
            }

            if ($user->role === 'teacher') {
                return redirect()->route('teacher.dashboard')
                    ->with('status', 'Your password has been updated successfully.');
            }

            return redirect()->route('dashboard')
                ->with('status', 'Your password has been updated successfully.');
        } catch (\Throwable $throwable) {
            return redirect()->route('password.update.page')
                ->with('user_id', $userId)
                ->withErrors(['general' => 'An error occurred while updating your password. Please try again.'])
                ->withInput();
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('user_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
