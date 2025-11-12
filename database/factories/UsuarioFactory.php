<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UsuarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('password'), // senha padrão
            'data_nascimento' => $this->faker->date(),
        ];
    }

    // Factory state para criar usuário com senha específica
    public function withPassword(string $password = 'password')
    {
        return $this->state([
            'password' => Hash::make($password),
        ]);
    }
}
