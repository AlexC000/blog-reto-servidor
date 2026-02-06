<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(6),
            'contenido' => $this->faker->paragraph(4),
            'autor' => $this->faker->randomElement([
                'Juan',
                'Andrea',
                'Cristian',
                'Ricardo',
                'Victro',
                'Izan',
                'Jesus',
                'Israel',
                'Unax'
            ]),
            'fecha' => now()
        ];
    }
}
