<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'ticket_tiers.view',
            'ticket_tiers.create',
            'ticket_tiers.update',
            'ticket_tiers.delete',
            'ticket_tiers.publish',
        ])->each(fn ($permission) => Permission::create(['name' => $permission]));

        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());
    }
}
