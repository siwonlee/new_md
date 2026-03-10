<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\EmailLoginCode;
use App\Models\User;
use App\Notifications\EmailLoginCodeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmailLoginController extends Controller
{
    public function create(): View
    {
        return view('pages::auth.login-email');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $request->string('email')->lower())->first();

        if (! $user) {
            return back()
                ->withErrors(['email' => __('We could not find an account with that email address.')])
                ->onlyInput('email');
        }

        if (! Hash::check($request->string('password'), $user->password)) {
            return back()
                ->withErrors(['password' => __('The provided password is incorrect.')])
                ->onlyInput('email');
        }

        $this->ensureIsNotRateLimited($request);

        $code = (string) random_int(100000, 999999);

        EmailLoginCode::query()->create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        $user->notify(new EmailLoginCodeNotification($code));

        session()->put('email_login.email', $user->email);

        return redirect()->route('login.email.verify')
            ->with('status', __('We have emailed your login code.'));
    }

    public function createVerify(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('email_login.email');

        if (! $email) {
            return redirect()->route('login.email');
        }

        return view('pages::auth.login-email-verify', [
            'email' => $email,
        ]);
    }

    public function storeVerify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $email = $request->session()->get('email_login.email');

        if (! $email) {
            return redirect()->route('login.email');
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            return redirect()->route('login.email');
        }

        $loginCode = EmailLoginCode::query()
            ->where('user_id', $user->id)
            ->where('code', $request->string('code'))
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if (! $loginCode || $loginCode->isExpired()) {
            return back()->withErrors([
                'code' => __('The provided code is invalid or has expired.'),
            ]);
        }

        $loginCode->update([
            'used_at' => Carbon::now(),
        ]);

        RateLimiter::clear($this->throttleKey($request));

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('email_login.email');

        return redirect()->intended(config('fortify.home', '/dashboard'));
    }

    private function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        abort(429, __('Too many requests. Please try again later.'));
    }

    private function throttleKey(Request $request): string
    {
        return Str::lower($request->string('email').'|'.$request->ip());
    }
}
