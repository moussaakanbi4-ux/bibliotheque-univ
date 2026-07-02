<?php
namespace App\Services;

use App\Models\Livre;
use App\Models\Membre;
use App\Exceptions\StockIndisponibleException;
use Illuminate\Support\Facades\DB;

class EmpruntService
{
    public function creerEmprunt(Membre $membre, Livre $livre): void
    {
        DB::transaction(function () use ($membre, $livre) {
            
            $livreSelectionne = Livre::where('id', $livre->id)->lockForUpdate()->first();

            if ($livreSelectionne->stock <= 0) {
                throw new StockIndisponibleException("Le livre '{$livre->titre}' n'a plus de stock disponible.");
            }

       
            $livreSelectionne->decrement('stock');

            // Création de l'écriture pivot
            $membre->livres()->attach($livreSelectionne->id, [
                'date_emprunt' => now(),
                'date_retour_prevue' => now()->addDays(14),
            ]);
        });
    }
}