<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'note',
        'commentaire'
    ];

    public function avisable(): MorphTo
    {
        return $this->morphTo();
    }
}