<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_five_roles_persist_and_cast_to_user_role_enum(): void
    {
        $expected = [
            'admin' => UserRole::Admin,
            'project_manager' => UserRole::ProjectManager,
            'product_owner' => UserRole::ProductOwner,
            'developer' => UserRole::Developer,
            'qa' => UserRole::Qa,
        ];

        foreach ($expected as $rawValue => $enumCase) {
            $user = User::factory()->withRole($enumCase)->create();

            $this->assertSame($rawValue, DB::table('users')->where('id', $user->id)->value('role'));
            $fresh = $user->fresh();
            $this->assertInstanceOf(UserRole::class, $fresh->role);
            $this->assertSame($enumCase, $fresh->role);
        }
    }

    public function test_users_role_defaults_to_developer_at_database_level(): void
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Default Role User',
            'email' => 'default@sprintflow.test',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = User::query()->findOrFail($id);

        $this->assertSame('developer', DB::table('users')->where('id', $id)->value('role'));
        $this->assertSame(UserRole::Developer, $user->role);
    }

    public function test_role_cannot_be_changed_via_mass_assignment(): void
    {
        $user = User::factory()->developer()->create();

        $user->fill([
            'name' => 'Updated Name',
            'role' => UserRole::Admin,
        ])->save();

        $this->assertSame('Updated Name', $user->fresh()->name);
        $this->assertSame(UserRole::Developer, $user->fresh()->role);
    }

    public function test_global_authorization_gates_enforce_approved_roles(): void
    {
        $admin = User::factory()->admin()->create();
        $pm = User::factory()->projectManager()->create();
        $po = User::factory()->productOwner()->create();
        $dev = User::factory()->developer()->create();
        $qa = User::factory()->qa()->create();

        // manage-users: Admin only
        $this->assertTrue(Gate::forUser($admin)->allows('manage-users'));
        $this->assertFalse(Gate::forUser($pm)->allows('manage-users'));
        $this->assertFalse(Gate::forUser($po)->allows('manage-users'));
        $this->assertFalse(Gate::forUser($dev)->allows('manage-users'));
        $this->assertFalse(Gate::forUser($qa)->allows('manage-users'));

        // view-all-projects: Admin only
        $this->assertTrue(Gate::forUser($admin)->allows('view-all-projects'));
        $this->assertFalse(Gate::forUser($pm)->allows('view-all-projects'));
        $this->assertFalse(Gate::forUser($po)->allows('view-all-projects'));
        $this->assertFalse(Gate::forUser($dev)->allows('view-all-projects'));
        $this->assertFalse(Gate::forUser($qa)->allows('view-all-projects'));

        // create-projects: Admin and Project Manager only
        $this->assertTrue(Gate::forUser($admin)->allows('create-projects'));
        $this->assertTrue(Gate::forUser($pm)->allows('create-projects'));
        $this->assertFalse(Gate::forUser($po)->allows('create-projects'));
        $this->assertFalse(Gate::forUser($dev)->allows('create-projects'));
        $this->assertFalse(Gate::forUser($qa)->allows('create-projects'));
    }

    public function test_demo_user_seeder_creates_exactly_five_unique_role_accounts_and_is_repeatable(): void
    {
        $this->seed(DemoUserSeeder::class);
        $this->seed(DemoUserSeeder::class);

        $users = User::query()->get();

        $this->assertCount(5, $users);
        $this->assertCount(5, $users->pluck('email')->unique());

        $roles = $users->map(fn (User $user): string => $user->role->value)->sort()->values()->all();
        $expectedRoles = collect(UserRole::cases())->map(fn (UserRole $role): string => $role->value)->sort()->values()->all();

        $this->assertSame($expectedRoles, $roles);

        foreach ($users as $user) {
            $this->assertTrue(Hash::check('password', $user->password));
        }
    }

    public function test_database_seeder_creates_only_the_five_demo_role_accounts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }
}
