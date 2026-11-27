<?php

namespace Tests\Feature;

use App\Enums\MotifAbsence;
use App\Enums\RoleAgent;
use App\Enums\StatutDemande;
use App\Models\Agent;
use App\Models\Demande;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests des principales regles de gestion du cahier des charges.
 * Lancer avec : php artisan test
 */
class DemandeTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_agent_peut_deposer_une_demande(): void
    {
        $agent = Agent::factory()->create();

        $reponse = $this->actingAs($agent)->post(route('agent.demandes.store'), [
            'date_debut' => now()->addDays(3)->format('Y-m-d'),
            'date_fin' => now()->addDays(5)->format('Y-m-d'),
            'motif' => MotifAbsence::CONGE_PERSONNEL->value,
        ]);

        $reponse->assertRedirect();
        $this->assertDatabaseHas('demandes', [
            'agent_id' => $agent->id,
            'statut' => StatutDemande::EN_ATTENTE->value,
        ]);
    }

    public function test_le_justificatif_est_obligatoire_pour_le_motif_maladie(): void
    {
        $agent = Agent::factory()->create();

        $reponse = $this->actingAs($agent)->post(route('agent.demandes.store'), [
            'date_debut' => now()->addDays(1)->format('Y-m-d'),
            'date_fin' => now()->addDays(2)->format('Y-m-d'),
            'motif' => MotifAbsence::MALADIE->value,
        ]);

        $reponse->assertSessionHasErrors('justificatif');
    }

    public function test_une_demande_traitee_n_est_plus_modifiable(): void
    {
        $agent = Agent::factory()->create();
        $demande = Demande::factory()->acceptee()->create(['agent_id' => $agent->id]);

        $this->actingAs($agent)
            ->get(route('agent.demandes.edit', $demande))
            ->assertForbidden();
    }

    public function test_le_refus_exige_un_motif(): void
    {
        $dsi = Agent::factory()->dsi()->create();
        $demande = Demande::factory()->create();

        $this->actingAs($dsi)
            ->post(route('dsi.demandes.refuser', $demande), ['motif_refus' => ''])
            ->assertSessionHasErrors('motif_refus');
    }

    public function test_l_agent_est_notifie_quand_sa_demande_est_traitee(): void
    {
        $dsi = Agent::factory()->dsi()->create();
        $agent = Agent::factory()->create();
        $demande = Demande::factory()->create(['agent_id' => $agent->id]);

        $this->actingAs($dsi)->post(route('dsi.demandes.accepter', $demande));

        $this->assertCount(1, $agent->fresh()->notifications);
    }

    public function test_la_secretaire_ne_peut_pas_traiter_une_demande(): void
    {
        $secretaire = Agent::factory()->secretaire()->create();
        $demande = Demande::factory()->create();

        $this->actingAs($secretaire)
            ->post(route('dsi.demandes.accepter', $demande))
            ->assertForbidden();
    }

    public function test_chaque_role_arrive_sur_son_tableau_de_bord(): void
    {
        foreach ([RoleAgent::AGENT, RoleAgent::DSI, RoleAgent::SECRETAIRE] as $role) {
            $utilisateur = Agent::factory()->create(['role' => $role]);

            $this->actingAs($utilisateur)
                ->get(route('tableau-de-bord'))
                ->assertRedirect(route($role->routeTableauDeBord()));
        }
    }
}
