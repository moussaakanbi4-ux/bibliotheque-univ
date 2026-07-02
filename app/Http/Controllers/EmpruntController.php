<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    public function store(Livre $livre)
    {
        $service = new EmpruntService();

        $emprunt = $service->emprunter($livre, auth()->id());

        return redirect()->back()->with('success', 'Emprunt enregistré.');
    }

}
