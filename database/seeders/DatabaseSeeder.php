<?php

namespace Database\Seeders;

use App\Models\BloodType;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            BloodTypeSeeder::class,
            PermissionSeeder::class,
            SpecialitySeeder::class,
            RoleSeeder::class,
        ]);

        $user = User::factory()->create([
            'name' => 'Carlos Rodrigez',
            'email' => 'carlos@gmail.com',
            'password' => bcrypt("12345678"),
            'document' => '11334455',
            'phone' => '3160000123',
            'address' => 'Calle 99a #1-2',
        ]);
        $user->assignRole('Administrador');
        $user->doctor()->create([]);
    }
}
