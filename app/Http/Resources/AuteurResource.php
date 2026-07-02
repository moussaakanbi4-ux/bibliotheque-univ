<?php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuteurResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'nationalite' => $this->nationalite,
        ];
    }
}

// app/Http/Resources/LivreResource.php
namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'isbn' => $this->isbn,
            'prix_ttc' => $this->prix_ttc, // Accessor Partie 2
            'stock' => $this->stock,
            'disponible' => $this->stock > 0, // Champ calculé
            'auteur' => new AuteurResource($this->whenLoaded('auteur')),
            'categories' => $this->categories->pluck('nom'), // Tableau simple de chaînes
        ];
    }
}