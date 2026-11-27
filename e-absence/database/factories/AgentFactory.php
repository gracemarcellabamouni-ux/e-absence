<?php

namespace Database\Factories;

use App\Enums\RoleAgent;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Agent>
 */
class AgentFactory extends Factory
{
    /** Noms de famille courants au Burkina Faso, pour des données de démonstration crédibles. */
    private const NOMS = [
        'Tiendrébéogo', 'Zoungrana', 'Tapsoba', 'Ilboudo', 'Bationo', 'Somé', 'Sanou', 'Dabiré',
        'Zerbo', 'Nacoulma', 'Congo', 'Yoda', 'Lompo', 'Barry', 'Sédogo', 'Palenfo',
    ];

    private const PRENOMS = [
        'Adjaratou', 'Salifou', 'Nathalie', 'Ousséni', 'Léontine', 'Wendkouni', 'Karim', 'Sylvie',
        'Abdoulaye', 'Bintou', 'Rodrigue', 'Delphine', 'Yacouba', 'Georgette', 'Souleymane', 'Pélagie',
    ];

    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(self::NOMS),
            'prenom' => fake()->randomElement(self::PRENOMS),
            'matricule' => 'MAT-'.fake()->unique()->numerify('#####'),
            'email' => fake()->unique()->numerify('agent.###@mfsnah.gov.bf'),
            'password' => 'password',
            'service' => fake()->randomElement(['DSI', 'DRH', 'DAF', 'DGSN', 'DPEF']),
            'fonction' => fake()->randomElement(['Chargé d\'études', 'Technicien', 'Gestionnaire', 'Assistant']),
            'role' => RoleAgent::AGENT,
            'remember_token' => Str::random(10),
        ];
    }

    public function dsi(): static
    {
        return $this->state(fn () => ['role' => RoleAgent::DSI, 'service' => 'DSI']);
    }

    public function secretaire(): static
    {
        return $this->state(fn () => ['role' => RoleAgent::SECRETAIRE, 'service' => 'DSI']);
    }
}
