<?php

namespace Tests\Feature;

use App\Models\Detenu;
use App\Models\Reduction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class DetenuTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function calcul_automatique_date_sortie() {
        $detenu = Detenu::factory()->create(['date_fin_initiale' => '2028-03-20']);
        $reduction = new Reduction([
            'annees' => 1,
            'mois' => 2,
            'jours' => 0
        ]);
        $resultat = $reduction->calculeNewDate($detenu->date_fin_initiale);
        $this->assertEquals('2027-01-20', $resultat);
    }

    #[Test]
    public function recherche_et_filtrage_detenus()
    {
        $user = User::factory()->create(['role' => 'user']);
        Detenu::factory()->create(['nom_complet' => 'Salma Code', 'num_ecrou' => '100']);
        Detenu::factory()->create(['nom_complet' => 'Hasnae Test', 'num_ecrou' => '200']);
        $response = $this->actingAs($user)->get(route('detenus.index', ['search' => '100']));
        $response->assertStatus(200);
        $response->assertSee('Salma Code');
        $response->assertDontSee('Ahmed Test');
    }

    #[Test]
    public function test_recherche_par_date_flash()
        {
            $user = User::factory()->create(['role' => 'user']);
            Detenu::factory()->create(['date_debut_peine' => now()]);
            $response = $this->actingAs($user)->get('/detenus/index', [
                'date_debut' => now()->format('Y-m-d'),
                'date_fin'   => now()->format('Y-m-d')
            ]);
            $response->assertStatus(200);
            $this->assertCount(1, $response['detenus']);
        }

    #[Test]
    public function generation_export_pdf_correcte()
    {
        $user = User::factory()->create(['role' => 'user']);
        Detenu::factory()->count(3)->create();
        $response = $this->actingAs($user)->get('/detenus/export-pdf');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    #[Test]
    public function test_authentification_requise(){
        $response = $this->get('/detenus/archive');
        $response->assertRedirect('/login');
    }

    #[Test]
    public function test_gestion_des_roles_employee_limitation()
    {
        $user=User::factory()->create(['role'=>'user']);
        $response = $this->actingAs($user)->get('/users');
        $response->assertRedirect();

    }

    #[Test]
    public function detenu_is_soft_deleted_and_not_permanently_removed()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $detenu = Detenu::factory()->create();

        $response = $this->actingAs($user)->delete('/detenus/' . $detenu->id);

        $this->assertSoftDeleted($detenu);
    }

    #[Test]
    public function test_restauration_depuis_archive()
            {
                $admin = User::factory()->create(['role' => 'admin']);
                $detenu = Detenu::factory()->create(['deleted_at' => now()]);
                $response = $this->actingAs($admin)->post('/detenus/restore/' . $detenu->id);

                $this->assertDatabaseHas('detenus', [
                    'id' => $detenu->id,
                    'deleted_at' => null
                ]);
            }
}
