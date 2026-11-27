<?php

namespace App\Enums;

/**
 * Liste prédéfinie des motifs d'absence (cf. cahier des charges, § 4).
 */
enum MotifAbsence: string
{
    case MALADIE = 'maladie';
    case EVENEMENT_FAMILIAL = 'evenement_familial';
    case FORMATION = 'formation';
    case CONGE_PERSONNEL = 'conge_personnel';
    case AUTRE = 'autre';

    public function libelle(): string
    {
        return match ($this) {
            self::MALADIE => 'Maladie',
            self::EVENEMENT_FAMILIAL => 'Événement familial',
            self::FORMATION => 'Formation',
            self::CONGE_PERSONNEL => 'Congé personnel',
            self::AUTRE => 'Autre',
        };
    }

    /**
     * Motifs pour lesquels le justificatif est obligatoire
     * (cf. cahier des charges, § 4 : « obligatoire selon le motif »).
     */
    public function justificatifObligatoire(): bool
    {
        return in_array($this, [self::MALADIE, self::FORMATION], true);
    }

    /** Tableau ['valeur' => 'Libellé'] pour alimenter les listes déroulantes. */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->libelle();
        }

        return $options;
    }
}
