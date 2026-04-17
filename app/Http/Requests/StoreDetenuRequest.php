<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDetenuRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [

            'nom_complet'       => 'required|string|max:255',
            'num_ecrou'         => 'required|unique:detenus,num_ecrou',
            'date_naissance'    => 'required|date',
            'num_dossier'       => 'required|string',
            'accusation'        => 'required|string',
            'verdict_details'   => 'nullable|string',
            'date_debut_peine'  => 'required|date',
            'date_fin_initiale' => 'required|date',

            'etat_penal'        => 'required|string',
            'recidive'          => 'nullable|string',
            'infractions'       => 'nullable|string',

            'annees'            =>'nullable|integer|min:0',
            'mois'              =>'nullable|integer|min:0|max:12',
            'jours'             =>'nullable|integer|min:0|max:31',
        ];
    }

    public function messages()
    {
        return [
            'nom_complet.required'       => 'الاسم الكامل ضروري جداً.',
            'num_ecrou.unique'           => 'رقم الاعتقال هذا مسجل مسبقاً لمسجون آخر.',
            'num_ecrou.required'         => 'رقم الاعتقال مطلوب.',
            'date_fin_initiale.required' => 'تاريخ نهاية العقوبة الأصلي إلزامي.',
            'etat_penal.required'        => 'يجب تحديد الوضعية الجنائية.',
            'num_dossier.required'       => 'رقم القضية مطلوب.',
        ];
    }
}
