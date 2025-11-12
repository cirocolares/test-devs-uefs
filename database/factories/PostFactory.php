<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'id_usuario' => Usuario::factory(),
            'data' => $this->faker->date(),
            'conteudo' => $this->faker->paragraph(),
        ];
    }
}