<?php

namespace App\Enums;

/**
 * Rôles possibles d'un agent (cf. MCD : champ « rôle » de l'entité AGENT).
 */
enum RoleAgent: string
{
    case AGENT = 'agent';
    case DSI = 'dsi';
    case SECRETAIRE = 'secretaire';

    public function libelle(): string
    {
        return match ($this) {
            self::AGENT => 'Agent',
            self::DSI => 'DSI',
            self::SECRETAIRE => 'Secrétaire',
        };
    }

    /** Route du tableau de bord correspondant au rôle. */
    public function routeTableauDeBord(): string
    {
        return match ($this) {
            self::AGENT => 'agent.dashboard',
            self::DSI => 'dsi.dashboard',
            self::SECRETAIRE => 'secretaire.dashboard',
        };
    }
}
