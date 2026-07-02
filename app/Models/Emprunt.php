<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Builder;

class Emprunt extends Pivot
{
    use HasFactory;

    protected $table = 'emprunts';

    protected $fillable = [
        'livre_id',
        'membre_id',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour_effective',
        'amende'
    ];

    protected $casts = [
    'date_emprunt' => 'immutable_date',
    'date_retour_prevue' => 'immutable_date',
    'date_retour_effective' => 'immutable_date',
    'amende' => 'decimal:2',
    ];

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }

    public function membre()
    {
        return $this->belongsTo(Membre::class);
    }

    public function scopeEnRetard(Builder $query): Builder
    {
        return $query
            ->whereNull('date_retour_effective')
            ->whereDate('date_retour_prevue', '<', now());
    }
}