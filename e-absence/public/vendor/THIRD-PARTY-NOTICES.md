# Mentions tierces — public/vendor

Les fichiers de ce dossier proviennent de projets libres et restent soumis à leur licence
d'origine. Ils sont servis tels quels, sans recompilation.

- `css/core.css` — **Materio Bootstrap HTML Admin Template Free v3.0.0**
  (© ThemeSelection, licence MIT — https://github.com/themeselection/materio-bootstrap-html-admin-template-free).
  Socle Bootstrap 5 compilé et styles structurels du gabarit d'administration (barre latérale,
  barre supérieure, grille de mise en page). Autonome : aucune dépendance externe.
- `bootstrap/bootstrap.bundle.min.js` — Bootstrap 5.3.8 (MIT)
- `bootstrap-icons/` — Bootstrap Icons 1.13.1 (MIT)
- `apexcharts/apexcharts.min.js` — ApexCharts 4.7.0 (MIT)
- `fonts/` — Source Sans 3 et Source Serif 4, via Fontsource (SIL Open Font License 1.1)

Ces fichiers sont volontairement gérés hors npm / Vite : ce sont des bundles pré-compilés,
chargés directement par les vues Blade via `asset('vendor/...')`. L'application n'a donc besoin
ni de Node.js ni d'une étape de compilation des assets.

Le reste de l'interface — composants Blade, palette institutionnelle, feuille `public/css/app.css`
et JavaScript applicatif — appartient à la plateforme e-Absence.
