<?php

namespace Database\Factories;

use App\Models\Avis;
use Illuminate\Database\Eloquent\Factories\Factory;

class AvisFactory extends Factory
{
    protected $model = Avis::class;

    public function definition(): array
    {
        return [
            'note' => $this->faker->numberBetween(1, 5),
            'commentaire' => $this->faker->paragraph,
            // Les champs polymorphiques (avisable_id/type) sont gérés dynamiquement dans le Seeder
            'avisable_id' => 1,
            'avisable_type' => 'App\Models\Livre',
        ];
    }
}