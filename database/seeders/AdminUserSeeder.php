<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create or update the local development administrator account.
     */
    public function run(): void
    {
        $email = 'admin@gmail.com';
        $admin = User::firstOrNew(['email' => $email]);
        $admin->name = 'Admin';
        $admin->password = 'admin1234';
        $admin->forceFill(['is_admin' => true])->save();

        $this->command?->info("Admin account seeded: {$email}");
    }
}
