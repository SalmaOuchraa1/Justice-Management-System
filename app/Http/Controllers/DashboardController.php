<?php

namespace App\Http\Controllers;

use App\Models\Detenu;
use App\Models\SituationPenale;

class DashboardController extends Controller
{
    public function index()
    {
        $countMustanaf = SituationPenale::where('etat_penal', 'مستأنف')->count();
        $countNaqis = SituationPenale::where('etat_penal', 'ناقص')->count();
        $countNiha2i = SituationPenale::where('etat_penal', 'محكوم نهائي')->count();
        $countMobtadi = SituationPenale::where('recidive', 'مبتدئ')->count();
        $countA2id = SituationPenale::where('recidive', 'عائد')->count();
        $totalDetenus = Detenu::count();
        $countArchived = Detenu::onlyTrashed()->count();
        return view('dashboard', compact(
            'countMustanaf', 'countNaqis', 'countNiha2i',
            'countMobtadi', 'countA2id', 'totalDetenus', 'countArchived'
        ));
    }
}

