<?php

namespace App\Policies;

use App\Models\Agent;
use App\Models\Demande;

/**
 * Règles d'accès aux demandes.
 */
class DemandePolicy
{
    /** Consultation : le propriétaire, le DSI et la secrétaire. */
    public function view(Agent $agent, Demande $demande): bool
    {
        return $demande->agent_id === $agent->id
            || $agent->estDsi()
            || $agent->estSecretaire();
    }

    /** Modification : uniquement le propriétaire, et tant que la demande est en attente. */
    public function update(Agent $agent, Demande $demande): bool
    {
        return $demande->agent_id === $agent->id && $demande->estModifiable();
    }

    /** Suppression : mêmes conditions que la modification. */
    public function delete(Agent $agent, Demande $demande): bool
    {
        return $this->update($agent, $demande);
    }

    /** Traitement (accepter / refuser) : uniquement le DSI, sur une demande en attente. */
    public function traiter(Agent $agent, Demande $demande): bool
    {
        return $agent->estDsi() && $demande->estEnAttente();
    }
}
