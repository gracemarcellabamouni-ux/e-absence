<?php

namespace Database\Seeders;

use App\Enums\MotifAbsence;
use App\Enums\RoleAgent;
use App\Enums\StatutDemande;
use App\Models\Agent;
use App\Models\Demande;
use App\Notifications\DemandeTraiteeNotification;
use Illuminate\Database\Seeder;

/**
 * Jeu de données de démonstration.
 *
 * Tous les comptes créés ici utilisent le mot de passe : password
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------------------- Les trois acteurs ---------------------- */

        $dsi = Agent::create([
            'nom' => 'Tiendrébéogo',
            'prenom' => 'Ousséni',
            'matricule' => 'MAT-00001',
            'email' => 'dsi@mfsnah.gov.bf',
            'password' => 'password',
            'service' => 'DSI',
            'fonction' => "Directeur des Systèmes d'Information",
            'role' => RoleAgent::DSI,
        ]);

        $secretaire = Agent::create([
            'nom' => 'Tapsoba',
            'prenom' => 'Delphine',
            'matricule' => 'MAT-00002',
            'email' => 'secretaire@mfsnah.gov.bf',
            'password' => 'password',
            'service' => 'DSI',
            'fonction' => 'Secrétaire de direction',
            'role' => RoleAgent::SECRETAIRE,
        ]);

        $agent = Agent::create([
            'nom' => 'Zoungrana',
            'prenom' => 'Rodrigue',
            'matricule' => 'MAT-00003',
            'email' => 'agent@mfsnah.gov.bf',
            'password' => 'password',
            'service' => 'DSI',
            'fonction' => 'Technicien réseau',
            'role' => RoleAgent::AGENT,
        ]);

        /* ------------------- Quelques agents en plus ------------------- */

        $autresAgents = Agent::factory()->count(6)->create();

        /* ----------------- Demandes du compte de démo ----------------- */

        // Une demande en attente, encore modifiable par l'agent
        Demande::create([
            'agent_id' => $agent->id,
            'date_debut' => now()->addDays(5),
            'date_fin' => now()->addDays(8),
            'motif' => MotifAbsence::CONGE_PERSONNEL,
            'statut' => StatutDemande::EN_ATTENTE,
        ]);

        // Une demande déjà acceptée
        $acceptee = Demande::create([
            'agent_id' => $agent->id,
            'date_debut' => now()->subDays(30),
            'date_fin' => now()->subDays(28),
            'motif' => MotifAbsence::EVENEMENT_FAMILIAL,
            'statut' => StatutDemande::ACCEPTEE,
            'traite_par' => $dsi->id,
            'traite_le' => now()->subDays(32),
        ]);
        $agent->notify(new DemandeTraiteeNotification($acceptee));

        // Une demande refusée avec son motif
        $refusee = Demande::create([
            'agent_id' => $agent->id,
            'date_debut' => now()->subDays(60),
            'date_fin' => now()->subDays(50),
            'motif' => MotifAbsence::FORMATION,
            'statut' => StatutDemande::REFUSEE,
            'motif_refus' => "La formation n'est pas inscrite au plan de formation de la direction pour cet exercice.",
            'traite_par' => $dsi->id,
            'traite_le' => now()->subDays(62),
        ]);
        $agent->notify(new DemandeTraiteeNotification($refusee));

        /* ------------- Demandes des autres agents (volume) ------------- */

        foreach ($autresAgents as $autre) {
            Demande::factory()->count(2)->create(['agent_id' => $autre->id]);
            Demande::factory()->acceptee($dsi)->create(['agent_id' => $autre->id]);
            Demande::factory()->refusee($dsi)->create(['agent_id' => $autre->id]);
        }

        $this->command->info('Comptes de démonstration créés (mot de passe : password) :');
        $this->command->line('  DSI .......... '.$dsi->email);
        $this->command->line('  Secrétaire ... '.$secretaire->email);
        $this->command->line('  Agent ........ '.$agent->email);
    }
}
