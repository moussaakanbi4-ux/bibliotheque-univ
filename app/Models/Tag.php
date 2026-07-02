<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['nom'];

    public function livres()
    {
        return $this->morphedByMany(Livre::class, 'taggable');
    }

    public function auteurs()
    {
        return $this->morphedByMany(Auteur::class, 'taggable');
    }
}
