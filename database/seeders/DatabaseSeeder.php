<?php

namespace Database\Seeders;

use App\Models\User;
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

        $seeds = [];
        switch(\App::Environment()) {

            /**
             * Local/testing seeds
             */
            case 'local':
            case 'staging':
            case 'production':
            case 'testing':
                $seeds = [
                    RolePermissionsSeeder::class,
                    TagsSeeder::class,
                    UsersSeeder::class,                    
                ];
                break;
        }
        /**
         * Run seeders
         */
        array_map(fn($s) => $this->call($s), $seeds);
    }
}
