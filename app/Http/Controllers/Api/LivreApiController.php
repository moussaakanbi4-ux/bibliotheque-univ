<?php
namespace App\Http\Controllers\Api;

use App\Models\Livre;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\LivreResource;

class LivreApiController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = Livre::with(['auteur', 'categories']);

        if ($request->has('disponible') && $request->boolean('disponible')) {
            $query->disponible(); // Réutilisation Scope Local
        }

        if ($request->filled('recherche')) {
            $query->recherche($request->input('recherche')); // Réutilisation Scope Local
        }

        return LivreResource::collection($query->paginate(15));
    }
}