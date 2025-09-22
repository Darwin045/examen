<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\user>
 */
class UserFactory extends Factory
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
            'actualizado' => text(),
            'nombre' => $this->faker->text(),
            'apellidos' => $this->faker->text(),
            'email' => $this->faker->text(),
            'fecha_nacimiento' => $this->faker->text(),
            'genero' => $this->faker->text(),
            'password' => $this->faker->text(),
            'tipo_idetinficacion' => $this->faker->text(),
            'identificacion' => $this->faker->text(),
            'celular' => $this->faker->text(),
            'direccion' => $this->faker->text(),
            'terminos_co' => $this->faker->text(),

            'status_id' => User::inRandomOrder()->first()?->id,
             'rol_id' => User::inRandomOrder()->first()?->id,
             'bussines_id' => User::inRandomOrder()->first()?->id,


        ];
    }
}