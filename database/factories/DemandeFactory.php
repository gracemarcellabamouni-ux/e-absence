<?php

namespace Database\Factories;

use App\Enums\MotifAbsence;
use App\Enums\StatutDemande;
use App\Models\Agent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Demande>
 */
class DemandeFactory extends Factory
{
    public function definition(): array
    {
        $debut = fake()->dateTimeBetween('-3 months', '+1 month');
        $fin = (clone $debut)->modify('+'.fake()->numberBetween(0, 10).' days');

        return [
            'agent_id' => Agent::factory(),
            'date_debut' => $debut,
            'date_fin' => $fin,
            'motif' => fake()->randomElement(MotifAbsence::cases()),
            'justificatif' => null,
            'statut' => StatutDemande::EN_ATTENTE,
            'motif_refus' => null,
            'traite_par' => null,
            'traite_le' => null,
        ];
    }

    public function acceptee(?Agent $dsi = null): static
    {
        return $this->state(fn () => [
            'statut' => StatutDemande::ACCEPTEE,
            'traite_par' => $dsi?->id,
            'traite_le' => fake()->dateTimeBetween('-2 months', 'now'),
        ]);
    }

    public function refusee(?Agent $dsi = null): static
    {
        return $this->state(fn () => [
            'statut' => StatutDemande::REFUSEE,
            'motif_refus' => fake()->randomElement([
                'Effectif insuffisant sur la période demandée.',
                'Justificatif non conforme : merci de joindre un document officiel.',
                'Période incompatible avec le calendrier des activités du service.',
            ]),
            'traite_par' => $dsi?->id,
            'traite_le' => fake()->dateTimeBetween('-2 months', 'now'),
        ]);
    }
}
