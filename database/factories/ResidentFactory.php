<?php
// database/factories/ResidentFactory.php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'        => User::factory(),
            'first_name'     => fake()->firstName(),
            'last_name'      => fake()->lastName(),
            'gender'         => fake()->randomElement(['male', 'female', 'other']),
            'voter_status'   => fake()->randomElement(['registered', 'not_registered']),
            'birthdate'      => fake()->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
            'address'        => fake()->address(),
            'contact_number' => fake()->numerify('09#########'),
            'civil_status'   => fake()->randomElement(['single', 'married', 'widowed', 'separated', 'annulled']),
            'occupation'     => fake()->jobTitle(),
        ];
    }
}