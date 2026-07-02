<?php

namespace App\Models;

use App\Enums\TypeMembre;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\MembreActifScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Membre extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'email',
        'type',
        'actif'
    ];

    protected $casts = [
        'type' => TypeMembre::class,
        'actif' => 'boolean'
    ];

    protected static function booted(): void
    {
        static::addGlobalScope(new MembreActifScope);
    }

    public function livres()
    {
        return $this->belongsToMany(Livre::class, 'emprunts')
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

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    protected function nombreEmpruntsRetard(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->emprunts_retard_count
                ?? $this->emprunts()->enRetard()->count()
        );
    }
}