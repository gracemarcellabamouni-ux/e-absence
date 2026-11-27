<?php

namespace App\Models;

use App\Enums\MotifAbsence;
use App\Enums\StatutDemande;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Entité DEMANDE du MCD.
 *
 * Une demande appartient à un seul agent (1,1).
 */
class Demande extends Model
{
    use HasFactory;

    protected $table = 'demandes';

    protected $fillable = [
        'agent_id',
        'date_debut',
        'date_fin',
        'motif',
        'justificatif',
        'statut',
        'motif_refus',
        'traite_par',
        'traite_le',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'traite_le' => 'datetime',
        'motif' => MotifAbsence::class,
        'statut' => StatutDemande::class,
    ];

    /** L'agent qui a déposé la demande. */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    /** Le DSI qui a traité la demande. */
    public function traitePar(): BelongsTo
    {
        return $this->belongsTo(Agent::class, 'traite_par');
    }

    /* ----------------------------------------------------------------
     | Règles de gestion
     | ---------------------------------------------------------------- */

    public function estEnAttente(): bool
    {
        return $this->statut === StatutDemande::EN_ATTENTE;
    }

    /**
     * L'agent ne peut modifier ou supprimer sa demande que
     * tant qu'elle est en attente (cf. cahier des charges, § 2).
     */
    public function estModifiable(): bool
    {
        return $this->estEnAttente();
    }

    /** Nombre de jours d'absence (bornes incluses). */
    public function getNombreJoursAttribute(): int
    {
        if (! $this->date_debut || ! $this->date_fin) {
            return 0;
        }

        return $this->date_debut->diffInDays($this->date_fin) + 1;
    }

    /* ----------------------------------------------------------------
     | Scopes
     | ---------------------------------------------------------------- */

    public function scopeEnAttente(Builder $query): Builder
    {
        return $query->where('statut', StatutDemande::EN_ATTENTE);
    }

    public function scopeAcceptees(Builder $query): Builder
    {
        return $query->where('statut', StatutDemande::ACCEPTEE);
    }

    public function scopeRefusees(Builder $query): Builder
    {
        return $query->where('statut', StatutDemande::REFUSEE);
    }

    /** Filtre par statut ; ignoré si la valeur est vide ou invalide. */
    public function scopeFiltreStatut(Builder $query, ?string $statut): Builder
    {
        $valeur = StatutDemande::tryFrom((string) $statut);

        return $valeur ? $query->where('statut', $valeur) : $query;
    }

    /** Recherche libre sur le nom, le prénom ou le matricule de l'agent. */
    public function scopeRecherche(Builder $query, ?string $terme): Builder
    {
        if (blank($terme)) {
            return $query;
        }

        return $query->whereHas('agent', function (Builder $q) use ($terme) {
            $q->where('nom', 'like', "%{$terme}%")
                ->orWhere('prenom', 'like', "%{$terme}%")
                ->orWhere('matricule', 'like', "%{$terme}%");
        });
    }
}
