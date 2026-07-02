<?php

namespace Database\Factories;

use App\Models\Livre;
use App\Models\Auteur;
use Illuminate\Database\Eloquent\Factories\Factory;

class LivreFactory extends Factory
{
    protected $model = Livre::class;

    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3),
            'isbn' => $this->faker->unique()->isbn13,
            'auteur_id' => Auteur::factory(), // Fallback automatique si non recyclé
            'stock' => $this->faker->numberBetween(0, 10),
            'prix' => $this->faker->randomFloat(2, 10, 80),
        ];
    }
}