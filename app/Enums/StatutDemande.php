<?php

namespace App\Enums;

/**
 * Statuts d'une demande (cf. cahier des charges, § 3.1).
 */
enum StatutDemande: string
{
    case EN_ATTENTE = 'en_attente';
    case ACCEPTEE = 'acceptee';
    case REFUSEE = 'refusee';

    public function libelle(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'En attente',
            self::ACCEPTEE => 'Acceptée',
            self::REFUSEE => 'Refusée',
        };
    }

    /** Variante du composant <x-badge> (pastille douce de la charte). */
    public function couleur(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'warning',
            self::ACCEPTEE => 'success',
            self::REFUSEE => 'danger',
        };
    }

    /** Nom d'icône Bootstrap Icons (sans le préfixe « bi- »). */
    public function icone(): string
    {
        return match ($this) {
            self::EN_ATTENTE => 'hourglass-split',
            self::ACCEPTEE => 'check-circle',
            self::REFUSEE => 'x-circle',
        };
    }
}
