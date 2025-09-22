<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\agenda>
 */
class AgendaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             'creado_en' => $this->faker->sentence(),
            'actualizado' => now(),
            'nombre' => $this->faker->text(),
            'activo' => $this->faker->boolean(),

            'user_id' => User::inRandomOrder()->first()?->id,
             'bussines_id' => User::inRandomOrder()->first()?->id,


        ];
    }
}
