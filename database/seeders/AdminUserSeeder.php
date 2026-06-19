<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

/**
 * Creates the first super-admin from ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD
 * in .env and gives it the Admin role on the default store. Skips if a
 * super-admin already exists. Runs after RolesSeeder and CompanySeeder.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('users')->where('is_super_admin', true)->exists()) {
            return;
        }

        $admin = config('pos.admin');
        if (blank($admin['email']) || blank($admin['password'])) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env, then run the seeder again.');
        }

        $now     = now();
        $storeId = DB::table('stores')->where('is_default', true)->value('id');

        $userId = DB::table('users')->insertGetId([
            'name'              => $admin['name'] ?: 'Admin',
            'email'             => $admin['email'],
            'password'          => Hash::make($admin['password']),
            'email_verified_at' => $now,
            'is_super_admin'    => true,
            'is_active'         => true,
            'locale'            => 'en',
            'default_store_id'  => $storeId,
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        DB::table('store_user')->insert([
            'store_id'   => $storeId,
            'user_id'    => $userId,
            'role_id'    => DB::table('roles')->where('name', 'Admin')->value('id'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
