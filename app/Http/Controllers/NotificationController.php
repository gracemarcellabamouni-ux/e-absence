<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Notifications reçues par l'agent lorsque ses demandes sont traitées.
 */
class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        return view('notifications.index', [
            'notifications' => $request->user()->notifications()->paginate(15),
        ]);
    }

    /** Marque une notification comme lue puis ouvre la demande concernée. */
    public function lire(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $demandeId = $notification->data['demande_id'] ?? null;

        return $demandeId
            ? redirect()->route('agent.demandes.show', $demandeId)
            : redirect()->route('notifications.index');
    }

    public function toutLire(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('succes', 'Toutes vos notifications ont été marquées comme lues.');
    }
}
