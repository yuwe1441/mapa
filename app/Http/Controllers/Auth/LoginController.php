<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the application's login form.
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        // Attempt to log the user in
        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful
        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the user login request.
     */
    protected function validateLogin(Request $request)
    {
        // Accept either email or username via the "login" field
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * The maximum number of attempts to allow.
     *
     * @return int
     */
    protected $maxAttempts = 5;

    /**
     * The number of minutes to throttle for.
     *
     * @return int
     */
    protected $decayMinutes = 15;

    /**
     * Get the rate limiter instance.
     *
     * @return \Illuminate\Cache\RateLimiter
     */
    protected function limiter()
    {
        return app('Illuminate\Cache\RateLimiter');
    }

    /**
     * Get the throttle key for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function throttleKey(Request $request)
    {
        return strtolower($request->input($this->username())).'|'.$request->ip();
    }

    /**
     * Attempt to log the user into the application.
     */
    protected function attemptLogin(Request $request)
    {
        $credentials = $this->credentials($request);
        $login = $credentials['login'] ?? null;
        $password = $credentials['password'] ?? null;

        if (!$login || !$password) {
            return false;
        }

        // Find user by the single "email" column (it stores email OR username)
        $user = User::where('email', $login)->first();

        if (!$user) {
            return false;
        }

        // Verify password first
        if (!Hash::check($password, $user->password)) {
            return false;
        }

        // If hashing algorithm changed, rehash the password
        if (Hash::needsRehash($user->password)) {
            $user->password = Hash::make($password);
            $user->save();
        }

        // Log the user in
        Auth::login($user, $request->filled('remember'));

        // Update last login info if method exists
        if (method_exists($user, 'updateLastLogin')) {
            $user->updateLastLogin();
        }

        return true;
    }
    
    /**
     * Handle a failed login attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }
    
    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        // Change to 'login' so rate limiting and validation messages use the same key
        return 'login';
    }

    /**
     * Get the needed authorization credentials from the request.
     */
    protected function credentials(Request $request)
    {
        // Return login + password (login may be email or username)
        return $request->only('login', 'password');
    }

    /**
     * Send the response after the user was authenticated.
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();

        $this->clearLoginAttempts($request);

        $user = $this->guard()->user();
        
        // Log the successful login
        activity('auth')
            ->causedBy($user)
            ->withProperties([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('User logged in');

        if ($response = $this->authenticated($request, $user)) {
            return $response;
        }

        // Redirect based on user role
        $redirectRoute = 'admin.dashboard'; // Default to admin dashboard
        
        // Check if user is a desk officer
        if ($user->position === 'Desk Officer') {
            $redirectRoute = 'admin-barangay-cases'; // Redirect desk officers to cases page
        }

        return $request->wantsJson()
                    ? new JsonResponse([], 204)
                    : redirect()->intended(route($redirectRoute));
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        \Log::info('Logout method called', [
            'user_id' => $this->guard()->id(),
            'session_id' => $request->session()->getId()
        ]);
        
        $user = $this->guard()->user();
        
        // Log the logout action before actually logging out
        if ($user) {
            try {
                \Log::info('Attempting to log logout activity', [
                    'user_id' => $user->id,
                    'user_email' => $user->email
                ]);
                
                $activity = activity('auth')
                    ->causedBy($user)
                    ->withProperties([
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'timestamp' => now()->toDateTimeString(),
                        'url' => $request->fullUrl(),
                        'method' => $request->method()
                    ])
                    ->log('User logged out');
                    
                \Log::info('Logout activity logged', [
                    'activity_id' => $activity->id ?? 'no_id',
                    'log_name' => $activity->log_name ?? 'no_log_name'
                ]);
                
            } catch (\Exception $e) {
                // Log any errors that occur during activity logging
                \Log::error('Failed to log user logout activity', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        
        // Perform the actual logout
        $this->guard()->logout();

        // Invalidate the session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Perform the actual logout
        $this->guard()->logout();

        // Check if there's a custom logged out response
        if ($response = $this->loggedOut($request)) {
            return $response;
        }

        // Return appropriate response based on request type
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect()->route('login')->with('status', 'You have been successfully logged out.');
    }

    /**
     * Get the guard to be used during authentication.
     */
    protected function guard()
    {
        return Auth::guard();
    }

    /**
     * Clear the list of login attempts from the user's session.
     */
    protected function clearLoginAttempts(Request $request)
    {
        if ($this->maxAttempts > 0) {
            $this->limiter()->clear($this->throttleKey($request));
        }

        $request->session()->forget($this->throttleKey($request));
    }

    /**
     * The user has been authenticated.
     */
    protected function authenticated(Request $request, $user)
{
    if (strtolower($user->position) === 'administrator') {
        return redirect()->route('admin-dashboard'); // ✅ this exists
    } elseif (strtolower($user->position) === 'desk officer') {
        return redirect()->route('desk-officer.dashboard'); // ✅ this exists
    }

    return redirect()->intended('/');
}


    /**
     * The user has logged out of the application.
     */
    protected function loggedOut(Request $request)
    {
        return redirect()->route('login');
    }
}
