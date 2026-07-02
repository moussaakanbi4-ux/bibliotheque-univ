<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Livre;

class LivreController extends Controller
{
    public function index()
        {
            $livres = Livre::query()
                ->with(['auteur', 'categories'])
                ->withCount('avis')
                ->withAvg('avis', 'note')
                ->get();

            return view('livres.index', compact('livres'));
        }

}
