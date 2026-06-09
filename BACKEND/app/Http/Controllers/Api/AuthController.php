<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        try {
            // Validate login credentials - allow username OR email
            $credentials = $request->validate([
                'login' => ['required', 'string'], // Can be username or email
                'password' => ['required', 'string'],
            ]);

            // Determine if login is email or username
            $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            
            $attempt = Auth::attempt([
                $field => $credentials['login'],
                'password' => $credentials['password']
            ], $request->boolean('remember'));

            if (!$attempt) {
                if ($request->expectsJson() && !$request->hasHeader('X-Inertia')) {
                    return response()->json([
                        'error' => 'Invalid credentials',
                        'message' => 'The provided credentials do not match our records.'
                    ], 401);
                }
                
                throw ValidationException::withMessages([
                    'login' => ['The provided credentials do not match our records.'],
                ]);
            }

            // Regenerate session
            $request->session()->regenerate();

            $user = Auth::user();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Login successful',
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role->slug ?? 'student',
                    ],
                    'redirect' => $this->getRedirectUrl($user)
                ]);
            }

            return redirect($this->getRedirectUrl($user));

        } catch (ValidationException $e) {
            if ($request->expectsJson() && !$request->hasHeader('X-Inertia')) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            if ($request->expectsJson() && !$request->hasHeader('X-Inertia')) {
                return response()->json([
                    'error' => 'Login failed',
                    'message' => 'Please try again.'
                ], 500);
            }
            return back()->withErrors(['error' => 'Login failed. Please try again.'])->withInput();
        }
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        try {
            // Validate registration data matching your User model
            $validated = $request->validate([
                'first_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
                'last_name' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role_id' => ['required', 'integer', 'in:2,3'],
                'organization_name' => ['required', 'string', 'max:255'],
            ], [
                'email.unique' => 'This email is already registered.',
                'first_name.regex' => 'First name must contain only letters and spaces.',
                'last_name.regex' => 'Last name must contain only letters and spaces.',
                'password.min' => 'Password must be at least 8 characters long.',
                'password.confirmed' => 'Password confirmation does not match.',
                'role_id.required' => 'Please select a role.',
                'role_id.in' => 'Selected role is invalid.',
                'organization_name.required' => 'Organization name is required.',
            ]);

            // Generate clean username from first name
            $baseUsername = preg_replace('/[^a-zA-Z0-9_]/', '', $validated['first_name']);
            if (empty($baseUsername)) {
                $baseUsername = 'user';
            }
            
            // To ensure uniqueness, check if the username already exists.
            $username = $baseUsername;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            // Begin database transaction
            DB::beginTransaction();

            try {
                $orgName = trim($validated['organization_name']);
                $slug = \Illuminate\Support\Str::slug($orgName);
                $organization = \App\Models\Organization::firstOrCreate(
                    ['slug' => $slug],
                    ['name' => $orgName]
                );

                // Create new user
                $user = User::create([
                    'username' => $username,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role_id' => $validated['role_id'],
                    'organization_id' => $organization->id,
                    'is_active' => true,
                ]);

                DB::commit();

                // Log the user in
                Auth::login($user);
                $request->session()->regenerate();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Registration successful',
                        'user' => [
                            'id' => $user->id,
                            'username' => $user->username,
                            'first_name' => $user->first_name,
                            'last_name' => $user->last_name,
                            'email' => $user->email,
                            'role' => $user->role->slug ?? 'student',
                        ],
                        'redirect' => $this->getRedirectUrl($user)
                    ]);
                }

                return redirect($this->getRedirectUrl($user))->with('success', 'Registration successful! Welcome to ' . config('app.name'));

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Registration failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Registration failed',
                    'message' => 'Please try again later.'
                ], 500);
            }
            return back()->withErrors(['error' => 'Registration failed. Please try again later.'])->withInput();
        }
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Logged out successfully',
                'redirect' => '/'
            ]);
        }

        return redirect('/');
    }

    /**
     * Get redirect URL based on user role
     */
    private function getRedirectUrl($user)
    {
        if ($user->isAdministrator()) {
            return '/admin/dashboard';
        } elseif ($user->isExaminer()) {
            return '/examiner/dashboard';
        } else {
            return '/student/dashboard';
        }
    }

    /**
     * Get authenticated user data
     */
    public function user(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user) {
                return response()->json(['error' => 'Unauthenticated'], 401);
            }

            return response()->json([
                'id' => $user->id,
                'username' => $user->username,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'role' => $user->role->slug ?? 'student',
                'is_active' => $user->is_active,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch user data'], 500);
        }
    }
}