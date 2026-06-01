<?php

namespace Database\Seeders;

use App\Enums\UserPermission;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (UserPermission::values() as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $roles = UserRole::values();

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        Role::findByName(UserRole::SuperAdmin->value)->syncPermissions(UserPermission::values());
        Role::findByName(UserRole::Admin->value)->syncPermissions([
            UserPermission::ViewDashboard->value,
            UserPermission::ManageContents->value,
            UserPermission::PublishContents->value,
            UserPermission::ViewPublicContents->value,
            UserPermission::UpdateProfile->value,
        ]);
        Role::findByName(UserRole::User->value)->syncPermissions([
            UserPermission::ViewDashboard->value,
            UserPermission::ViewPublicContents->value,
            UserPermission::UpdateProfile->value,
        ]);

        $this->migrateLegacyRoles();

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.test'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('SuperAdmin#12345'),
            ]
        );
        $superAdmin->syncRoles([UserRole::SuperAdmin->value]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Admin Default',
                'password' => Hash::make('Admin#12345'),
            ]
        );
        $admin->syncRoles([UserRole::Admin->value]);

        $user = User::firstOrCreate(
            ['email' => 'user@example.test'],
            [
                'name' => 'User Default',
                'password' => Hash::make('User#12345'),
            ]
        );
        $user->syncRoles([UserRole::User->value]);
    }

    private function migrateLegacyRoles(): void
    {
        $legacyRoleMap = [
            'dosen' => UserRole::Admin->value,
            'mahasiswa' => UserRole::User->value,
        ];

        foreach ($legacyRoleMap as $legacyRole => $newRole) {
            $role = Role::where('name', $legacyRole)->first();

            if (! $role) {
                continue;
            }

            User::role($legacyRole)->get()->each(function (User $user) use ($newRole): void {
                $user->syncRoles([$newRole]);
            });

            $role->delete();
        }
    }
}
