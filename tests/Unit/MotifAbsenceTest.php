<?php

namespace Tests\Unit;

use App\Enums\MotifAbsence;
use PHPUnit\Framework\TestCase;

class MotifAbsenceTest extends TestCase
{
    public function test_les_cinq_motifs_du_cahier_des_charges_sont_presents(): void
    {
        $this->assertCount(5, MotifAbsence::cases());
    }

    public function test_le_justificatif_est_obligatoire_pour_maladie_et_formation(): void
    {
        $this->assertTrue(MotifAbsence::MALADIE->justificatifObligatoire());
        $this->assertTrue(MotifAbsence::FORMATION->justificatifObligatoire());
        $this->assertFalse(MotifAbsence::CONGE_PERSONNEL->justificatifObligatoire());
    }
}
