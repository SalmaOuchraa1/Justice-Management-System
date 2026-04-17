<?php

namespace Database\Factories;

use App\Models\Detenu;
use \App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Detenu>
 */
class DetenuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom_complet'      => $this->faker->name(),
            'num_ecrou'        => $this->faker->unique()->numerify('#####'),
            'num_dossier'      => $this->faker->unique()->numerify('D-####'),
            'date_naissance'   => '1990-01-01',
            'accusation'       => 'Vol qualifié',
            'verdict_details'  => 'Condamnation de 2 ans',
            'date_debut_peine' => '2026-01-01',
            'date_fin_initiale'=> '2028-03-20',
            'user_id'          => User::factory(),
        ];
    }
}
