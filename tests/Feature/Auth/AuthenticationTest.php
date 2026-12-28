<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_login_page(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('Sign in to your account');
        $response->assertSee('SprintFlow');
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->developer()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_user_can_login_with_valid_credentials_and_session_regenerates(): void
    {
        $user = User::factory()->projectManager()->create([
            'email' => 'maya@sprintflow.test',
        ]);

        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->post(route('login'), [
            'email' => 'maya@sprintflow.test',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
        $response->assertRedirect(route('dashboard'));
    }

    public function test_remember_me_sets_recaller_cookie(): void
    {
        $user = User::factory()->developer()->create([
            'email' => 'dev@sprintflow.test',
        ]);

        $response = $this->post(route('login'), [
            'email' => 'dev@sprintflow.test',
            'password' => 'password',
            'remember' => '1',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
        $response->assertCookie(Auth::guard('web')->getRecallerName());
    }

    public function test_invalid_credentials_return_generic_error_without_revealing_account_existence(): void
    {
        $existingUser = User::factory()->developer()->create([
            'email' => 'real@sprintflow.test',
        ]);

        $wrongPasswordResponse = $this->from(route('login'))->post(route('login'), [
            'email' => $existingUser->email,
            'password' => 'wrong-password',
        ]);

        $unknownEmailResponse = $this->from(route('login'))->post(route('login'), [
            'email' => 'unknown@sprintflow.test',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $wrongPasswordResponse->assertRedirect(route('login'));
        $wrongPasswordResponse->assertSessionHasErrors('email');
        $unknownEmailResponse->assertRedirect(route('login'));
        $unknownEmailResponse->assertSessionHasErrors('email');

        $expectedMessage = trans('auth.failed');
        $this->assertSame($expectedMessage, session('errors')->first('email'));
    }

    public function test_login_requires_email_and_password(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => '',
            'password' => '',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_rejects_invalid_email_format(): void
    {
        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'not-an-email',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        Event::fake([Lockout::class]);

        $user = User::factory()->developer()->create([
            'email' => 'RateLimit@SprintFlow.test',
        ]);

        $throttleKey = Str::transliterate(Str::lower($user->email).'|127.0.0.1');
        RateLimiter::clear($throttleKey);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $response = $this->from(route('login'))->post(route('login'), [
                'email' => $user->email,
                'password' => 'wrong-password',
            ]);

            $response->assertSessionHasErrors('email');
        }

        $throttledResponse = $this->from(route('login'))->post(route('login'), [
            'email' => strtolower($user->email),
            'password' => 'password',
        ]);

        $this->assertGuest();
        $throttledResponse->assertRedirect(route('login'));
        $throttledResponse->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Too many login attempts',
            session('errors')->first('email'),
        );
        Event::assertDispatched(Lockout::class);

        RateLimiter::clear($throttleKey);
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_dashboard_and_sees_role_and_name(): void
    {
        $user = User::factory()->productOwner()->create([
            'name' => 'Sam Product',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Sam Product');
        $response->assertSee('Product Owner');
        $response->assertSee('Asia/Phnom_Penh');
        $response->assertDontSee('User Management');
    }

    public function test_admin_sees_planned_admin_navigation_item_on_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ada Admin',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Ada Admin');
        $response->assertSee('Admin');
        $response->assertSee('User Management');
    }

    public function test_user_can_logout_and_session_and_csrf_token_are_regenerated(): void
    {
        $user = User::factory()->developer()->create();

        $this->actingAs($user);
        $this->startSession();
        $previousSessionId = session()->getId();
        $previousToken = session()->token();

        $response = $this->post(route('logout'));

        $this->assertGuest();
        $this->assertNotSame($previousSessionId, session()->getId());
        $this->assertNotSame($previousToken, session()->token());
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'You have been signed out.');
    }

    public function test_out_of_scope_auth_routes_are_absent(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->assertFalse(Route::has('password.request'));
        $this->assertFalse(Route::has('password.email'));
        $this->assertFalse(Route::has('password.reset'));
        $this->assertFalse(Route::has('verification.notice'));

        $this->get('/register')->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
    }

    public function test_application_timezone_is_asia_phnom_penh(): void
    {
        $this->assertSame('Asia/Phnom_Penh', config('app.timezone'));
    }
}
