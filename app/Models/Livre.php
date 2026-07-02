<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'isbn',
        'auteur_id',
        'stock',
        'prix'
    ];

    protected $appends = [
        'prix_ttc'
    ];

    public function auteur()
    {
        return $this->belongsTo(Auteur::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class);
    }

    public function membres()
    {
        return $this->belongsToMany(Membre::class, 'emprunts')
            ->using(Emprunt::class)
            ->withPivot([
                'id',
                'date_emprunt',
                'date_retour_prevue',
                'date_retour_effective',
                'amende'
            ])
            ->withTimestamps();
    }

    public function avis()
    {
        return $this->morphMany(Avis::class, 'avisable');
    }

    protected function prixTtc(): Attribute
    {
        return Attribute::make(
            get: fn () => round($this->prix * 1.20, 2)
        );
    }

    protected function titre(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::title($value)
        );
    }

    public function scopeDisponible(Builder $query): Builder
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeRecherche(Builder $query, string $terme): Builder
    {
        return $query->where(function ($q) use ($terme) {

            $q->whereRaw('LOWER(titre) LIKE ?', ['%'.strtolower($terme).'%'])

            ->orWhereHas('auteur', function ($auteur) use ($terme) {

                $auteur->whereRaw('LOWER(nom) LIKE ?', ['%'.strtolower($terme).'%']);

            });

        });
    }
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

}