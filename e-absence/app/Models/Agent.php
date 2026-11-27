<?php

namespace App\Models;

use App\Enums\RoleAgent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Entité AGENT du MCD.
 *
 * Un agent peut faire plusieurs demandes (1,n).
 * Le rôle (agent / dsi / secretaire) détermine les droits dans l'application.
 */
class Agent extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'agents';

    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'email',
        'password',
        'service',
        'fonction',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'role' => RoleAgent::class,
    ];

    /** Les demandes déposées par cet agent. */
    public function demandes(): HasMany
    {
        return $this->hasMany(Demande::class);
    }

    /** Les demandes que cet agent a traitées (uniquement pour le DSI). */
    public function demandesTraitees(): HasMany
    {
        return $this->hasMany(Demande::class, 'traite_par');
    }

    public function getNomCompletAttribute(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }

    /** Initiales affichées dans l'avatar de la barre supérieure. */
    public function getInitialesAttribute(): string
    {
        return mb_strtoupper(mb_substr($this->prenom, 0, 1).mb_substr($this->nom, 0, 1));
    }

    public function estAgent(): bool
    {
        return $this->role === RoleAgent::AGENT;
    }

    public function estDsi(): bool
    {
        return $this->role === RoleAgent::DSI;
    }

    public function estSecretaire(): bool
    {
        return $this->role === RoleAgent::SECRETAIRE;
    }
}
