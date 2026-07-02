<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Auteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'nationalite',
        'date_naissance',
    ];

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class);
    }

    public function avis(): MorphMany
    {
        return $this->morphMany(Avis::class, 'avisable');
    }
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

}