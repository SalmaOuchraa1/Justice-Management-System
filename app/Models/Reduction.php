<?php

namespace App\Models;

use App\Models\Detenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Carbon\Carbon;

class Reduction extends Model
{
    use  HasFactory,SoftDeletes;

    protected $fillable = [
        'detenu_id',
        'annees',
        'mois',
        'jours',
        'date_sortie_finale'
    ];

    public function detenu()
    {
        return $this->belongsTo(Detenu::class,'detenu_id');
    }
    public function calculeNewDate($originalDate) {
        $date=Carbon::parse($originalDate);
        $date->subYears($this->annees ?? 0)->subMonths($this->mois ?? 0)->subDays($this->jours ?? 0);
        return $date->toDateString();
    }

}
