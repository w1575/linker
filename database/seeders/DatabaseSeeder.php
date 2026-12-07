<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()
            ->admin()
            ->member()
            ->create([
            'name' => 'Test User',
            'email' => 'i@i.ru',
            'password' => bcrypt('12345'),
        ]);

        $this->call(LinkSeeder::class);
    }
}
