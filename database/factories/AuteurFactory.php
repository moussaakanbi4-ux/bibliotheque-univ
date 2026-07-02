<?php

namespace Database\Factories;

use App\Models\Auteur;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuteurFactory extends Factory
{
    protected $model = Auteur::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->name,
            'nationalite' => $this->faker->country,
            'date_naissance' => $this->faker->date('Y-m-d', '-30 years'),
        ];
    }
}