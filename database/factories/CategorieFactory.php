<?php

namespace Database\Factories;

use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategorieFactory extends Factory
{
    protected $model = Categorie::class;

    public function definition(): array
    {
        $nom = $this->faker->unique()->word;
        return [
            'nom' => ucfirst($nom),
            'slug' => strtolower($nom),
        ];
    }
}