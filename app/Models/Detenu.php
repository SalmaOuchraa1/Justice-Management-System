<?php

namespace App\Models;

use App\Models\SituationPenale;
use App\Models\Reduction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Detenu extends Model
{
    use  HasFactory,SoftDeletes;

    protected $fillable = [
        'nom_complet',
        'num_ecrou',
        'date_naissance',
        'num_dossier',
        'accusation',
        'verdict_details',
        'date_debut_peine',
        'date_fin_initiale',
        'user_id'
    ];

    public function situationPenale() {
        return $this->hasOne(SituationPenale::class,'detenu_id');
    }

    public function reductions() {
        return $this->hasMany(Reduction::class,'detenu_id');
    }

    public function user() {
        return $this->belongsTo(User::class,'user_id');
    }
}
