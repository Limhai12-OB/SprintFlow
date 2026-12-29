<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_users_list_and_working_navigation_link(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ada Admin',
            'email' => 'ada@sprintflow.test',
        ]);
        $developer = User::factory()->developer()->create([
            'name' => 'Devon Developer',
            'email' => 'devon@sprintflow.test',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertOk();
        $response->assertSee('Team Accounts (2)');
        $response->assertSee($admin->name);
        $response->assertSee($admin->email);
        $response->assertSee($developer->name);
        $response->assertSee($developer->email);
        $response->assertSee('Developer');
        $response->assertSee(route('admin.users.create'), false);
        $response->assertSee(route('admin.users.edit', $developer), false);
        $response->assertSee('href="'.route('admin.users.index').'"', false);
        $response->assertSee('bg-primary-container text-primary-container-text', false);
    }

    public function test_admin_can_access_create_user_form(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.users.create'));

        $response->assertOk();
        $response->assertSee('Create User');
        $response->assertSee(route('admin.users.store'), false);
        foreach (UserRole::cases() as $role) {
            $response->assertSee($role->label());
        }
    }

    public function test_admin_can_create_user_with_normalized_email_explicit_role_and_hashed_password(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => '  Jordan Lee  ',
            'email' => '  Jordan.Lee@SprintFlow.TEST  ',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => UserRole::ProjectManager->value,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $created = User::query()->where('email', 'jordan.lee@sprintflow.test')->firstOrFail();

        $this->assertSame('Jordan Lee', $created->name);
        $this->assertSame('jordan.lee@sprintflow.test', $created->email);
        $this->assertSame(UserRole::ProjectManager, $created->role);
        $this->assertNotSame('secret123', $created->password);
        $this->assertTrue(Hash::check('secret123', $created->password));
    }

    public function test_admin_can_access_edit_form_without_exposing_password_or_hash(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->qa()->create([
            'name' => 'Quinn Qa',
            'email' => 'quinn@sprintflow.test',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.users.edit', $target));

        $response->assertOk();
        $response->assertSee('Edit User');
        $response->assertSee('Quinn Qa');
        $response->assertSee('quinn@sprintflow.test');
        $response->assertSee('Leave both password fields blank to keep the current password.');
        $response->assertDontSee($target->password);
    }

    public function test_admin_can_update_user_information_and_role_while_preserving_empty_password(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create([
            'name' => 'Old Name',
            'email' => 'old@sprintflow.test',
        ]);
        $originalPasswordHash = $target->password;

        $response = $this->actingAs($admin)->patch(route('admin.users.update', $target), [
            'name' => '  New Name  ',
            'email' => '  NEW@SprintFlow.test  ',
            'password' => '',
            'password_confirmation' => '',
            'role' => UserRole::ProductOwner->value,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHas('success');

        $target->refresh();
        $this->assertSame('New Name', $target->name);
        $this->assertSame('new@sprintflow.test', $target->email);
        $this->assertSame(UserRole::ProductOwner, $target->role);
        $this->assertSame($originalPasswordHash, $target->password);
    }

    public function test_admin_can_update_user_password_and_new_password_is_hashed(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create();
        $originalHash = $target->password;

        $response = $this->actingAs($admin)->patch(route('admin.users.update', $target), [
            'name' => $target->name,
            'email' => $target->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
            'role' => $target->role->value,
        ]);

        $response->assertRedirect(route('admin.users.index'));

        $target->refresh();
        $this->assertNotSame($originalHash, $target->password);
        $this->assertNotSame('new-secure-password', $target->password);
        $this->assertTrue(Hash::check('new-secure-password', $target->password));
    }

    public function test_admin_can_keep_existing_email_during_update(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create([
            'email' => 'same@sprintflow.test',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.users.update', $target), [
            'name' => 'Updated Same Email',
            'email' => 'SAME@SprintFlow.test',
            'password' => '',
            'password_confirmation' => '',
            'role' => UserRole::Developer->value,
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $response->assertSessionHasNoErrors();
        $this->assertSame('Updated Same Email', $target->fresh()->name);
        $this->assertSame('same@sprintflow.test', $target->fresh()->email);
    }

    public function test_duplicate_email_fails_validation_on_create_and_update(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = User::factory()->developer()->create([
            'email' => 'existing@sprintflow.test',
        ]);
        $other = User::factory()->qa()->create([
            'email' => 'other@sprintflow.test',
        ]);

        $createResponse = $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Duplicate User',
                'email' => 'Existing@SprintFlow.test',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'role' => UserRole::Developer->value,
            ]);

        $createResponse->assertRedirect(route('admin.users.create'));
        $createResponse->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('users', 3);

        $updateResponse = $this->actingAs($admin)
            ->from(route('admin.users.edit', $other))
            ->patch(route('admin.users.update', $other), [
                'name' => $other->name,
                'email' => strtoupper($existing->email),
                'password' => '',
                'password_confirmation' => '',
                'role' => $other->role->value,
            ]);

        $updateResponse->assertRedirect(route('admin.users.edit', $other));
        $updateResponse->assertSessionHasErrors(['email']);
        $this->assertSame('other@sprintflow.test', $other->fresh()->email);
    }

    public function test_missing_name_fails_validation_on_create_and_update(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => '   ',
                'email' => 'valid@sprintflow.test',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'role' => UserRole::Developer->value,
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['name']);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $target))
            ->patch(route('admin.users.update', $target), [
                'name' => '',
                'email' => $target->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => $target->role->value,
            ])
            ->assertRedirect(route('admin.users.edit', $target))
            ->assertSessionHasErrors(['name']);
    }

    public function test_invalid_role_fails_validation_on_create_and_update(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create();

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Bad Role User',
                'email' => 'badrole@sprintflow.test',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'role' => 'super_admin',
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['role']);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $target))
            ->patch(route('admin.users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => 'owner',
            ])
            ->assertRedirect(route('admin.users.edit', $target))
            ->assertSessionHasErrors(['role']);

        $this->assertSame(UserRole::Developer, $target->fresh()->role);
    }

    public function test_invalid_password_length_and_confirmation_fail_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->developer()->create();
        $originalHash = $target->password;

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Short Pass',
                'email' => 'short@sprintflow.test',
                'password' => 'short',
                'password_confirmation' => 'short',
                'role' => UserRole::Developer->value,
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['password']);

        $this->actingAs($admin)
            ->from(route('admin.users.create'))
            ->post(route('admin.users.store'), [
                'name' => 'Mismatch Pass',
                'email' => 'mismatch@sprintflow.test',
                'password' => 'validpass123',
                'password_confirmation' => 'different123',
                'role' => UserRole::Developer->value,
            ])
            ->assertRedirect(route('admin.users.create'))
            ->assertSessionHasErrors(['password']);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $target))
            ->patch(route('admin.users.update', $target), [
                'name' => $target->name,
                'email' => $target->email,
                'password' => 'validpass123',
                'password_confirmation' => 'wrongconfirm',
                'role' => $target->role->value,
            ])
            ->assertRedirect(route('admin.users.edit', $target))
            ->assertSessionHasErrors(['password']);

        $this->assertSame($originalHash, $target->fresh()->password);
    }

    public function test_last_remaining_admin_cannot_be_demoted(): void
    {
        $soleAdmin = User::factory()->admin()->create();

        $editResponse = $this->actingAs($soleAdmin)->get(route('admin.users.edit', $soleAdmin));
        $editResponse->assertOk();
        $editResponse->assertSee('Last Admin safeguard active');

        $response = $this->actingAs($soleAdmin)
            ->from(route('admin.users.edit', $soleAdmin))
            ->patch(route('admin.users.update', $soleAdmin), [
                'name' => $soleAdmin->name,
                'email' => $soleAdmin->email,
                'password' => '',
                'password_confirmation' => '',
                'role' => UserRole::Developer->value,
            ]);

        $response->assertRedirect(route('admin.users.edit', $soleAdmin));
        $response->assertSessionHasErrors(['role']);
        $this->assertSame(UserRole::Admin, $soleAdmin->fresh()->role);
    }

    public function test_admin_can_demote_self_when_another_admin_exists(): void
    {
        $adminOne = User::factory()->admin()->create();
        $adminTwo = User::factory()->admin()->create();

        $response = $this->actingAs($adminOne)->patch(route('admin.users.update', $adminOne), [
            'name' => $adminOne->name,
            'email' => $adminOne->email,
            'password' => '',
            'password_confirmation' => '',
            'role' => UserRole::ProjectManager->value,
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertSame(UserRole::ProjectManager, $adminOne->fresh()->role);
        $this->assertSame(UserRole::Admin, $adminTwo->fresh()->role);

        $this->actingAs($adminOne->fresh())->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_can_search_paginate_and_see_empty_state(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Alpha Admin',
            'email' => 'alpha@sprintflow.test',
        ]);

        for ($i = 1; $i <= 12; $i++) {
            User::factory()->developer()->create([
                'name' => sprintf('SearchTarget %02d', $i),
                'email' => sprintf('target%02d@sprintflow.test', $i),
            ]);
        }

        User::factory()->qa()->create([
            'name' => 'Zelda Quality',
            'email' => 'zelda@sprintflow.test',
        ]);

        // Search filters by name and preserves ?q= across pagination
        $pageOne = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'SearchTarget']));
        $pageOne->assertOk();
        $pageOne->assertSee('Team Accounts (12)');
        $pageOne->assertSee('SearchTarget 01');
        $pageOne->assertDontSee('Zelda Quality');
        $pageOne->assertSee('q=SearchTarget', false);

        $pageTwo = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'SearchTarget', 'page' => 2]));
        $pageTwo->assertOk();
        $pageTwo->assertSee('SearchTarget 11');
        $pageTwo->assertSee('SearchTarget 12');

        // Search matches email address
        $emailMatch = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'zelda@sprintflow.test']));
        $emailMatch->assertOk();
        $emailMatch->assertSee('Zelda Quality');
        $emailMatch->assertDontSee('SearchTarget 01');

        // No-results empty state displays reset link
        $noResults = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'nonexistent-person']));
        $noResults->assertOk();
        $noResults->assertSee('nonexistent-person');
        $noResults->assertSee('Reset search');
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function userManagementRoutesProvider(): array
    {
        return [
            'index' => ['GET', 'admin.users.index'],
            'create' => ['GET', 'admin.users.create'],
            'store' => ['POST', 'admin.users.store'],
            'edit' => ['GET', 'admin.users.edit'],
            'update_patch' => ['PATCH', 'admin.users.update'],
            'update_put' => ['PUT', 'admin.users.update'],
        ];
    }

    #[DataProvider('userManagementRoutesProvider')]
    public function test_guests_are_redirected_to_login_on_all_user_management_routes(string $method, string $routeName): void
    {
        $target = User::factory()->developer()->create();
        $url = in_array($routeName, ['admin.users.edit', 'admin.users.update'], true)
            ? route($routeName, $target)
            : route($routeName);

        $this->call($method, $url)->assertRedirect(route('login'));
    }

    /**
     * @return array<string, array{0: UserRole, 1: string, 2: string}>
     */
    public static function nonAdminRoleRouteMatrixProvider(): array
    {
        $roles = [
            UserRole::ProjectManager,
            UserRole::ProductOwner,
            UserRole::Developer,
            UserRole::Qa,
        ];

        $routes = [
            'index' => ['GET', 'admin.users.index'],
            'create' => ['GET', 'admin.users.create'],
            'store' => ['POST', 'admin.users.store'],
            'edit' => ['GET', 'admin.users.edit'],
            'update_patch' => ['PATCH', 'admin.users.update'],
        ];

        $cases = [];
        foreach ($roles as $role) {
            foreach ($routes as $label => [$method, $routeName]) {
                $cases["{$role->value}_{$label}"] = [$role, $method, $routeName];
            }
        }

        return $cases;
    }

    #[DataProvider('nonAdminRoleRouteMatrixProvider')]
    public function test_non_admin_roles_receive_403_on_all_user_management_routes(
        UserRole $role,
        string $method,
        string $routeName,
    ): void {
        $actor = User::factory()->withRole($role)->create();
        $target = User::factory()->developer()->create([
            'name' => 'Target User',
            'email' => 'target@sprintflow.test',
        ]);

        $url = in_array($routeName, ['admin.users.edit', 'admin.users.update'], true)
            ? route($routeName, $target)
            : route($routeName);

        $payload = in_array($method, ['POST', 'PATCH', 'PUT'], true)
            ? [
                'name' => 'Escalated User',
                'email' => 'escalated@sprintflow.test',
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
                'role' => UserRole::Admin->value,
            ]
            : [];

        $this->actingAs($actor)->call($method, $url, $payload)->assertForbidden();

        // Confirm unauthorized direct requests never mutate user data or escalate roles.
        $this->assertDatabaseMissing('users', ['email' => 'escalated@sprintflow.test']);
        $this->assertSame('Target User', $target->fresh()->name);
        $this->assertSame(UserRole::Developer, $target->fresh()->role);
    }

    public function test_non_admin_does_not_see_user_management_sidebar_link_and_delete_route_is_absent(): void
    {
        $developer = User::factory()->developer()->create();
        $target = User::factory()->qa()->create();

        $dashboard = $this->actingAs($developer)->get(route('dashboard'));
        $dashboard->assertOk();
        $dashboard->assertDontSee(route('admin.users.index'), false);

        $this->assertFalse(Route::has('admin.users.show'));
        $this->assertFalse(Route::has('admin.users.destroy'));

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->delete("/admin/users/{$target->id}")->assertMethodNotAllowed();
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }
}
