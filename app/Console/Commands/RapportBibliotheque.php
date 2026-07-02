<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Livre;
use App\Models\Auteur;
use App\Models\Membre;
use App\Models\Emprunt;
use Illuminate\Support\Facades\DB;

class RapportBibliotheque extends Command
{
    protected $signature = 'bibliotheque:rapport';
    protected $description = 'Rapport statistique de la bibliothèque universitaire';

    public function handle()
    {
        $this->info("=== RAPPORT BIBLIOTHÈQUE ===");
        $this->info("\n16) Livres jamais empruntés :");
        $livresSansEmprunt = Livre::whereDoesntHave('membres')->get(['id', 'titre']);
        $this->table(['ID', 'Titre'], $livresSansEmprunt->toArray());
        $this->info("\n17) Top 5 auteurs par nombre d'emprunts :");

        $topAuteurs = Auteur::withCount([
            'livres as emprunts_total' => function ($q) {
                $q->join('emprunts', 'livres.id', '=', 'emprunts.livre_id');
            }
        ])
        ->orderByDesc('emprunts_total')
        ->limit(5)
        ->get(['id', 'nom']);

        $this->table(['ID', 'Nom', 'Emprunts total'], $topAuteurs->toArray());

        $this->info("\n18) Membres avec plus de 3 emprunts en retard :");

        $membresEnRetard = Membre::withCount([
            'emprunts as retards_count' => function ($q) {
                $q->enRetard();
            }
        ])
        ->having('retards_count', '>', 3)
        ->orderByDesc('retards_count')
        ->get(['id', 'nom', 'email']);

        $this->table(['ID', 'Nom', 'Email', 'Retards'], $membresEnRetard->toArray());
        $this->info("\n19) Moyenne des avis (livres avec ≥ 3 avis) :");

        $notes = Livre::withAvg('avis', 'note')
            ->withCount('avis')
            ->having('avis_count', '>=', 3)
            ->orderByDesc('avis_avg_note')
            ->get(['id', 'titre']);

        $this->table(['ID', 'Titre', 'Avis (count)', 'Note moyenne'], $notes->map(function ($l) {
            return [
                'id' => $l->id,
                'titre' => $l->titre,
                'avis_count' => $l->avis_count,
                'note_moyenne' => round($l->avis_avg_note, 2),
            ];
        })->toArray());

        $this->info("\n20) Chiffre d'affaires potentiel :");

        $ca = Livre::select(DB::raw('SUM(prix * 1.20 * stock) as ca_total'))
            ->value('ca_total');

        $this->info("CA potentiel total : " . number_format($ca, 2) . " €");

        return Command::SUCCESS;
    }
}
