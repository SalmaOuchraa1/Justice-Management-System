<?php

namespace Database\Factories;

use App\Models\Reduction;
use \App\Models\Detenu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reduction>
 */
class ReductionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
public function definition() {
    return [
        'detenu_id' => Detenu::factory(),
        'annees' => 1,
        'mois' => 0,
        'jours' => 0,
    ];
}
}
