<?php

namespace App\Models;

use App\Models\Detenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SituationPenale extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'detenu_id',
        'etat_penal',
        'recidive',
        'infractions'
    ];

    public function detenu()
    {
        return $this->belongsTo(Detenu::class,'id');
    }
}
