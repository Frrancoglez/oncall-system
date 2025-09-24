<?php
use Illuminate\Database\Seeder;
use App\Models\User;
use Database\Seeders\EngineersSeeder;
use Database\Seeders\OncallsSeeder;
use Database\Seeders\OncallTypesSeeder;
use Database\Seeders\TeamsSeeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TeamsSeeder::class,
            OncallTypesSeeder::class,
            EngineersSeeder::class,
            OncallsSeeder::class
        ]);

        $permissions = [
            'user-index', 'user-show', 'user-update', 'user-delete',

            'team-index', 'team-show', 'team-create', 'team-update', 'team-delete',

            'oncallType-index', 'oncallType-show', 'oncallType-create', 'oncallType-update', 'oncallType-delete',

            'engineer-index', 'engineer-show', 'engineer-create', 'engineer-update', 'engineer-delete',

            'oncall-index', 'oncall-show', 'oncall-create', 'oncall-update', 'oncall-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => 'api'
            ]);
        }

        $superAdminRole = Role::firstOrCreate([
            'name'       => 'super admin',
            'guard_name' => 'api'
        ]);
        $adminRole = Role::firstOrCreate([
            'name'       => 'admin',
            'guard_name' => 'api'
        ]);

        $superAdminRole->syncPermissions(Permission::all());

        $adminPermissions = Permission::whereNotIn('name', [
            'user-index', 'user-show', 'user-update', 'user-delete'
        ])->get();
        $adminRole->syncPermissions($adminPermissions);

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'     => 'Super Admin',
                'password' => bcrypt('password')
            ]
        );
        $superAdmin->assignRole($superAdminRole);

        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('password')
            ]
        );
        $admin->assignRole($adminRole);
    }
}