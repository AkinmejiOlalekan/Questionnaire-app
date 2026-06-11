<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

class SessionTabTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabs_have_isolated_sessions()
    {
        // Disable cookie encryption middleware to pass raw session IDs in cookies
        $this->withoutMiddleware(\Illuminate\Cookie\Middleware\EncryptCookies::class);

        // Use database session driver
        config(['session.driver' => 'database']);

        // Create roles
        $adminRole = Role::create(['name' => 'Administrator', 'slug' => 'administrator']);
        $studentRole = Role::create(['name' => 'Student', 'slug' => 'student']);

        // Create users
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role_id' => $adminRole->id,
        ]);
        $student = User::factory()->create([
            'email' => 'student@test.com',
            'role_id' => $studentRole->id,
        ]);

        $sessionId1 = str_repeat('1', 40);
        $sessionId2 = str_repeat('2', 40);

        // Generate base64 payloads representing the active sessions
        $payload1 = base64_encode(json_encode([
            Auth::getName() => $admin->id,
            '_token' => 'token_11111111111111111111111111111111',
            '_flash' => ['old' => [], 'new' => []],
        ]));

        $payload2 = base64_encode(json_encode([
            Auth::getName() => $student->id,
            '_token' => 'token_22222222222222222222222222222222',
            '_flash' => ['old' => [], 'new' => []],
        ]));

        // Insert the sessions directly into the database
        DB::table('sessions')->insert([
            [
                'id' => $sessionId1,
                'user_id' => $admin->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Symfony',
                'payload' => $payload1,
                'last_activity' => time(),
            ],
            [
                'id' => $sessionId2,
                'user_id' => $student->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Symfony',
                'payload' => $payload2,
                'last_activity' => time(),
            ],
        ]);

        $this->assertDatabaseHas('sessions', [
            'id' => $sessionId1,
            'user_id' => $admin->id,
        ]);

        $this->assertDatabaseHas('sessions', [
            'id' => $sessionId2,
            'user_id' => $student->id,
        ]);

        // Clear in-memory singleton states to simulate a fresh request
        app()->forgetInstance('session.store');
        app()->forgetInstance('session');
        app()->forgetInstance(\Illuminate\Session\SessionManager::class);
        app()->forgetInstance(\Illuminate\Session\Middleware\StartSession::class);
        app()->forgetInstance('auth');
        app()->forgetInstance(\Illuminate\Contracts\Auth\Guard::class);
        app()->forgetInstance(\Illuminate\Auth\AuthManager::class);
        Auth::forgetGuards();
        $this->defaultCookies = [];
        $this->unencryptedCookies = [];

        // 3. Make a request as Tab 1 (tab=t_111) sending its corresponding cookie
        config(['session.driver' => 'database']);
        config(['session.cookie' => 'laravel_session_t_111']);
        
        $responseTab1 = $this->withUnencryptedCookie('laravel_session_t_111', $sessionId1)
            ->get('/dashboard?tab=t_111');
        
        $responseTab1->assertStatus(200);
        $responseTab1->assertInertia(fn (Assert $page) => $page
            ->component('Admin/Dashboard')
        );

        // Clear in-memory singleton states to simulate a fresh request
        app()->forgetInstance('session.store');
        app()->forgetInstance('session');
        app()->forgetInstance(\Illuminate\Session\SessionManager::class);
        app()->forgetInstance(\Illuminate\Session\Middleware\StartSession::class);
        app()->forgetInstance('auth');
        app()->forgetInstance(\Illuminate\Contracts\Auth\Guard::class);
        app()->forgetInstance(\Illuminate\Auth\AuthManager::class);
        Auth::forgetGuards();
        $this->defaultCookies = [];
        $this->unencryptedCookies = [];

        // 4. Make a request as Tab 2 (tab=t_222) sending its corresponding cookie
        config(['session.driver' => 'database']);
        config(['session.cookie' => 'laravel_session_t_222']);

        $responseTab2 = $this->withUnencryptedCookie('laravel_session_t_222', $sessionId2)
            ->get('/dashboard?tab=t_222');

        $responseTab2->assertStatus(200);
        $responseTab2->assertInertia(fn (Assert $page) => $page
            ->component('Student/Dashboard')
        );
    }
}
