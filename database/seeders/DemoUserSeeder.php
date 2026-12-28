<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Seed one fictional, development-only demo account per approved role.
     * Repeatable: running this seeder multiple times keeps exactly 5 accounts.
     */
    public function run(): void
    {
        $demoPassword = Hash::make('password');

        $accounts = [
            [
                'name' => 'Demo Admin',
                'email' => 'admin@sprintflow.test',
                'role' => UserRole::Admin,
            ],
            [
                'name' => 'Demo Project Manager',
                'email' => 'pm@sprintflow.test',
                'role' => UserRole::ProjectManager,
            ],
            [
                'name' => 'Demo Product Owner',
                'email' => 'po@sprintflow.test',
                'role' => UserRole::ProductOwner,
            ],
            [
                'name' => 'Demo Developer',
                'email' => 'developer@sprintflow.test',
                'role' => UserRole::Developer,
            ],
            [
                'name' => 'Demo QA',
                'email' => 'qa@sprintflow.test',
                'role' => UserRole::Qa,
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrNew(['email' => $account['email']]);

            // Use forceFill() explicitly here because `role` is excluded from
            // mass assignment (G-03) to protect against self-role escalation.
            $user->forceFill([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => $demoPassword,
                'role' => $account['role'],
            ])->save();
        }
    }
}
