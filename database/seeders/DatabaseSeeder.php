<?php
namespace Database\seeders;

use App\Models;
use App\Enums\TypeMembre;
use Illuminate\Database\Seeder;
use App\Models\Categorie;
use App\Models\Auteur;
use App\Models\Livre;
use App\Models\Membre;
use App\Models\Avis;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Informatique', 'Sciences', 'Littérature', 'Histoire', 'Art', 'BD'])
            ->map(fn($nom) => Categorie::factory()->create(['nom' => $nom, 'slug' => strtolower($nom)]));

        $auteurs = Auteur::factory(10)->create();
        
        $livres = Livre::factory(50)->recycle($auteurs)->create()->each(function ($livre) use ($categories) {
            $livre->categories()->attach($categories->random(rand(1, 3))->pluck('id'));
        });

        $membres = Membre::factory(30)->create();

        for ($i = 0; $i < 80; $i++) {
            $membre = $membres->random();
            $livre = $livres->random();
            
            if ($i < 12) { 
                $membre->livres()->attach($livre->id, [
                    'date_emprunt' => now()->subDays(20),
                    'date_retour_prevue' => now()->subDays(6),
                    'date_retour_effective' => null,
                ]);
            } else {
           
                $rendu = rand(0, 1) === 1;
                $membre->livres()->attach($livre->id, [
                    'date_emprunt' => now()->subDays(10),
                    'date_retour_prevue' => now()->addDays(4),
                    'date_retour_effective' => $rendu ? now()->subDays(1) : null,
                ]);
            }
        }
        for ($i = 0; $i < 20; $i++) {
            Avis::factory()->create(['avisable_id' => $livres->random()->id, 'avisable_type' => Livre::class]);
            Avis::factory()->create(['avisable_id' => $auteurs->random()->id, 'avisable_type' => Auteur::class]);
        }
    }
}