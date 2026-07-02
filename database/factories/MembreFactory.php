<?php

namespace Database\Factories;

use App\Models\Membre;
use App\Enums\TypeMembre;
use Illuminate\Database\Eloquent\Factories\Factory;

class MembreFactory extends Factory
{
    protected $model = Membre::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'type' => $this->faker->randomElement([TypeMembre::ETUDIANT, TypeMembre::ENSEIGNANT]),
            'actif' => $this->faker->boolean(90), 
        ];
    }
}