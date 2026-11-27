<?php

namespace App\Notifications;

use App\Enums\StatutDemande;
use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Notifie l'agent que sa demande vient d'être acceptée ou refusée
 * (cf. cahier des charges, § 3 : « L'agent reçoit une notification »).
 *
 * Canal « database » : la notification s'affiche dans la cloche de l'application,
 * sans configuration SMTP.
 */
class DemandeTraiteeNotification extends Notification
{
    use Queueable;

    public function __construct(public Demande $demande)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $acceptee = $this->demande->statut === StatutDemande::ACCEPTEE;

        return [
            'demande_id' => $this->demande->id,
            'statut' => $this->demande->statut->value,
            'titre' => $acceptee ? 'Demande acceptée' : 'Demande refusée',
            'message' => $acceptee
                ? 'Votre demande d\'absence du '.$this->demande->date_debut->format('d/m/Y')
                    .' au '.$this->demande->date_fin->format('d/m/Y').' a été acceptée par le DSI.'
                : 'Votre demande d\'absence du '.$this->demande->date_debut->format('d/m/Y')
                    .' au '.$this->demande->date_fin->format('d/m/Y').' a été refusée par le DSI.',
            'motif_refus' => $this->demande->motif_refus,
        ];
    }
}
