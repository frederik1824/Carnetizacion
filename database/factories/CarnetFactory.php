<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Carnet>
 */
class CarnetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'tracking_code' => strtoupper(\Illuminate\Support\Str::random(10)),
            'recipient_name' => fake()->name(),
            'recipient_cedula' => fake()->numerify('###-#######-#'),
            'recipient_phone' => fake()->phoneNumber(),
            'address_full' => fake()->address(),
            'sector' => fake()->citySuffix(), // Using citySuffix as sector proxy
            'city' => fake()->city(),
            'carnet_count' => 1,
            'status' => fake()->randomElement(['pending', 'dispatched', 'delivered']),
            'created_by' => 1,
        ];
    }
}
