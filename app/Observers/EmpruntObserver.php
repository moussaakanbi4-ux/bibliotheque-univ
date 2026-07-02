<?php
namespace App\Observers;

use App\Models\Emprunt;
use Carbon\Carbon;

class EmpruntObserver
{
    public function updating(Emprunt $emprunt): void
    {
    
        if ($emprunt->isDirty('date_retour_effective') && !is_null($emprunt->date_retour_effective) && is_null($emprunt->getOriginal('date_retour_effective'))) {
            
            $prevue = Carbon::parse($emprunt->date_retour_prevue);
            $effective = Carbon::parse($emprunt->date_retour_effective);

            if ($effective->greaterThan($prevue)) {
                $joursRetard = $effective->diffInDays($prevue);
                
            } else {
                $emprunt->amende = 0;
            }
        }
    }
}