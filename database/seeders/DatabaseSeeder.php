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
        User::factory(5)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

     User::create([
    'name'              => 'Barangay Admin',
    'email'             => 'admin@bdms.com',
    'password'          => bcrypt('Admin_12345678'),
    'role'              => 'admin', // ← make sure this is here
    'email_verified_at' => now(),
    ]);



         $this->call([
            ResidentsSeeder::class,
            AppointmentSeeder::class,
            ComplaintsSeeder::class,
            CertificatesSeeder::class,
          ]
        );

       
    }
}
