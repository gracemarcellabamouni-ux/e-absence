/* ============================================================================
 * e-Absence - JavaScript de l'application
 * Repris du projet de reference, sans Alpine.js ni compilation Vite :
 * les menus deroulants, modales et alertes sont geres par Bootstrap 5.
 * ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    // Infobulles Bootstrap eventuelles
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el);
    });

    // Ouverture / fermeture du menu lateral sur mobile
    var layoutWrapper = document.querySelector('.layout-wrapper');

    document.querySelectorAll('.layout-menu-toggle').forEach(function (bouton) {
        bouton.addEventListener('click', function (e) {
            e.preventDefault();
            if (layoutWrapper) {
                layoutWrapper.classList.toggle('layout-menu-expanded');
            }
        });
    });

    // Fermeture du menu au clic a l'exterieur, sur mobile
    document.addEventListener('click', function (e) {
        if (!layoutWrapper || !layoutWrapper.classList.contains('layout-menu-expanded')) {
            return;
        }
        var menu = document.querySelector('#layout-menu');
        var clicSurBouton = e.target.closest('.layout-menu-toggle');
        if (menu && !menu.contains(e.target) && !clicSurBouton) {
            layoutWrapper.classList.remove('layout-menu-expanded');
        }
    });

    // Garde l'entree active du menu visible
    var lienActif = document.querySelector('.ea-sidebar__nav .is-active');
    if (lienActif) {
        lienActif.scrollIntoView({ block: 'nearest' });
    }

    // Afficher / masquer le mot de passe
    document.querySelectorAll('[data-ea-bascule-mdp]').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            var champ = document.getElementById(bouton.getAttribute('data-ea-bascule-mdp'));
            var icone = bouton.querySelector('i');
            var visible = champ.type === 'text';
            champ.type = visible ? 'password' : 'text';
            icone.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
        });
    });

    // Demande de confirmation avant les actions sensibles
    document.querySelectorAll('form[data-ea-confirmer]').forEach(function (formulaire) {
        formulaire.addEventListener('submit', function (e) {
            if (!window.confirm(formulaire.getAttribute('data-ea-confirmer'))) {
                e.preventDefault();
            }
        });
    });
});
