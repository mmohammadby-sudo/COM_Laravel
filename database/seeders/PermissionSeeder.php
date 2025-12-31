<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;


class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //  permissions
Permission::create(['name' => 'product.create', 'guard_name' => 'sanctum']);
Permission::create(['name' => 'product.delete', 'guard_name' => 'sanctum']);
Permission::create(['name' => 'product.update', 'guard_name' => 'sanctum']);
Permission::create(['name' => 'product.getProductById', 'guard_name' => 'sanctum']);
Permission::create(['name' => 'product.getAllProduct', 'guard_name' => 'sanctum']);



// Role
$adminRole = Role::create(['name' => 'admin', 'guard_name' => 'sanctum']);
$userRole = Role::create(['name' => 'user', 'guard_name' => 'sanctum']);

// givePermissionTo
$adminRole->givePermissionTo(['product.create',
'product.delete',
'product.update',
'product.getProductById',
'product.getAllProduct']);
$userRole->givePermissionTo(['product.getAllProduct','product.update']);


    }
}
