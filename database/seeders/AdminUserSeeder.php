<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Create Spatie roles ────────────────────────────────────────────────
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $adminRole      = Role::firstOrCreate(['name' => 'admin',       'guard_name' => 'web']);
        $editorRole     = Role::firstOrCreate(['name' => 'editor',      'guard_name' => 'web']);

        // ── Super Admin ────────────────────────────────────────────────────────
        $superAdmin = User::updateOrCreate(
            ['email' => 'hirushan@dayzsolutions.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('elakiri123'),
                'role'     => 'super_admin',
                'is_active' => true,
            ]
        );
        $superAdmin->syncRoles([$superAdminRole]);

        // ── Admin ──────────────────────────────────────────────────────────────
        $admin = User::updateOrCreate(
            ['email' => 'admin@gemstone.test'],
            [
                'name'     => 'Admin User',
                'password' => bcrypt('password'),
                'role'     => 'admin',
                'is_active' => true,
            ]
        );
        $admin->syncRoles([$adminRole]);

        // ── Editor ─────────────────────────────────────────────────────────────
        $editor = User::updateOrCreate(
            ['email' => 'editor@gemstone.test'],
            [
                'name'     => 'Content Editor',
                'password' => bcrypt('password'),
                'role'     => 'editor',
                'is_active' => true,
            ]
        );
        $editor->syncRoles([$editorRole]);

        $this->command->info('✅  Admin users created:');
        $this->command->table(
            ['Email', 'Role', 'Password'],
            [
                ['superadmin@gemstone.test', 'super_admin', 'password'],
                ['admin@gemstone.test',      'admin',       'password'],
                ['editor@gemstone.test',     'editor',      'password'],
            ]
        );
    }
}
