<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LivreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'titre'     => $this->titre,
            'isbn'      => $this->isbn,
            'prix_ttc'  => $this->prix_ttc, // accessor Partie 2
            'stock'     => $this->stock,

            // 37. Champ calculé disponible
            'disponible' => $this->stock > 0,

            // 35. Auteur uniquement si eager-loadé
            'auteur' => new AuteurResource($this->whenLoaded('auteur')),

            // 36. Catégories = tableau de noms
            'categories' => $this->whenLoaded('categories', function () {
                return $this->categories->pluck('nom');
            }),
        ];
    }
}
