# Réconciliation UX → spine d'architecture

- **Spine relue** : `ARCHITECTURE-SPINE.md` (AD-1 à AD-20, statut draft, 2026-11-28)
- **Sources UX** : `EXPERIENCE.md`, `DESIGN.md` et `.memlog.md` de `ux-jimi-and-the-wolf-2026-11-27` (maquettes non consultées : aucun point ne l'exigeait)
- **Hors débat** : les choix validés dans le memlog de l'architecture (un modèle par apparition, entité Artist unique, tailles de fenêtre vidéo, EasyAdmin avec layout conservé, Umami, `?via=partage`, etc.). Ils ne sont pas remis en cause ici.

## Verdict

La spine couvre bien le cœur du lecteur (un seul propriétaire, chargement à la demande, états, redimensionnement sans déplacement) et les règles de publication. Il reste toutefois **trois contradictions non déclarées** et une douzaine de trous de mécanisme. Les trois contradictions sont : la modale avec son voile, qui recouvre l'iframe ; la page « apparition retirée » d'une apparition supprimée, qui n'a plus de données ; les écarts de DESIGN.md absents de la section « Écarts ». Les trous sont surtout des incidences de Turbo (squelettes, liens hors zone, retour filtré) et des données sans propriétaire : métadonnées du lecteur, chiffres d'audience, signalements non lus, crédits photos, URL des listes.

## Tableau de couverture

Légende : **C** = couvert · **P** = partiellement couvert · **M** = manquant · **X** = contradiction non déclarée dans « Écarts à reporter en amont »

| # | Point UX (source) | Statut | Où dans la spine / constat |
|---|---|---|---|
| 1 | États du lecteur : chargement, lecture, pause, erreur (EXPERIENCE, Le lecteur) | C | AD-11 : `player:state` (`idle`, `loading`, `playing`, `paused`, `error`) |
| 2 | Lecteur chargé à la première écoute, absent de l'écran avant (EXPERIENCE ; NFR-4) | C | AD-11 : script IFrame chargé à la première commande `player:play`. Il reste à préciser que le conteneur existe dès le layout, masqué tant qu'il n'y a pas de lecture (voir correction 14) |
| 3 | Indicateur de chargement sur lecture/pause | C | AD-11, état `loading` |
| 4 | Indicateur « en cours » sur la ligne et le bouton d'écoute, état relu après navigation | P | AD-11 : « chaque bouton d'écoute lit l'état courant à sa connexion ». Rien sur la **ligne** `tracklist-row` (fond `surface-sunken`, titre en `primary`) ni sur les snapshots du cache Turbo |
| 5 | Affichage du lecteur : titre, interprète, miniature du modèle, liens, progression, « Partager » (EXPERIENCE ; DESIGN `player-bar`) | M | `player:play` ne transporte que l'identifiant, la vidéo et le timecode. **D'où viennent le titre, l'interprète, la miniature et les URL des liens ?** Aucune source n'est désignée, et une requête au serveur passerait par `PublishedCatalog`, ce qui casse la prévisualisation (ligne 15) |
| 6 | Une nouvelle écoute remplace la précédente sans recharger (FR-12) | P | Implicite dans AD-11 et AD-12 (iframe jamais déplacée). Il n'est pas écrit que l'instance `YT.Player` est réutilisée (`loadVideoById`) et jamais recréée |
| 7 | Fermeture : arrêt de la lecture, retrait du lecteur, **espace réservé libéré** (EXPERIENCE ; DESIGN Layout) | P | `player:close` existe. Personne n'est désigné pour l'espace réservé en bas de page, alors que cet élément vit dans la zone remplacée par Turbo et doit survivre aux navigations |
| 8 | Liens du lecteur, de l'en-tête et de la `tab-bar` qui naviguent **sans couper la lecture** | M | « Hors de la zone remplacée » ne suffit pas. Selon le mécanisme retenu au spike (`turbo-frame` + `data-turbo-action="advance"`), un lien situé **hors** du frame déclenche une visite Drive qui remplace le `body` et coupe le lecteur. Aucune règle n'existe pour cibler la zone de contenu |
| 9 | Bouton « Précédent » du navigateur sans coupure (Interaction Primitives) | P | Implicite dans AD-1 et AD-11. Ce cas ne figure ni dans les tests Playwright (Conventions, Tests) ni dans le périmètre du spike (Deferred) |
| 10 | Liens d'évitement « Aller au contenu » et « Aller au lecteur », ce dernier présent seulement quand le lecteur est ouvert (Accessibility Floor) | M | Aucun propriétaire. « Aller au lecteur » dépend de l'état du lecteur et doit vivre hors de la zone remplacée, ou être relu à chaque `turbo:load` |
| 11 | Région ARIA « Lecteur », nom du bouton qui change, progression en valeur et en texte, **titre de l'iframe** mis à jour à chaque écoute, focus du lecteur après le contenu | M | La carte des capacités renvoie à EXPERIENCE (NFR-2) sans rien attribuer. L'iframe est créée par `YT.Player`, qui lui donne son propre titre, et elle n'est jamais recréée : seul le contrôleur `player` peut réécrire `title`. L'ordre du DOM (lecteur après `<main>`) découle du layout et n'est pas fixé |
| 12 | Retour à la liste avec le **filtre conservé** (Navigation, CAT-03/06) | M | Aucun mécanisme. AD-10 interdit un paramètre parasite dans l'URL canonique, donc pas de `?from=` dans les URL de détail : il faut une solution côté client |
| 13 | Squelettes de chargement pendant les transitions entre pages (State Patterns, `skeleton`) | M | Turbo Drive n'affiche pas de squelette. Il montre une barre de progression et un aperçu tiré de son cache. Il faut choisir un mécanisme ou déclarer un écart |
| 14 | En-tête : l'entrée active suit la section ; toucher l'onglet actif ramène en haut de sa liste | M | `layout.html.twig` place « header, zone Turbo, lecteur hors zone » sans dire si l'en-tête et la `tab-bar` sont dans la zone. Hors zone, l'entrée active doit être recalculée à chaque `turbo:load` |
| 15 | Prévisualisation sous `preview-banner`, « avec le bouton d'écoute qui fonctionne » (UJ-3) | P | AD-9 : `PreviewCatalog` et templates publics. Trois points manquent : les métadonnées du lecteur pour un brouillon (ligne 5) ; les liens de la page vers d'autres brouillons, qui donnent 404 en public ; `noindex` et l'exclusion d'Umami sous `/apercu` |
| 16 | Modale « Apporter une précision » : **la lecture continue** | C | AD-1 et AD-17 (Live Component dans la page, lecteur hors zone) |
| 17 | Modale : voile `scrim` sur ordinateur, **feuille qui monte du bas** sur mobile (DESIGN Superpositions) | **X** | AD-12 : l'iframe n'est « jamais recouverte pendant la lecture ». Un voile plein écran, ou une feuille posée sur `player-mobile`, la recouvre pendant que la lecture continue, ce qu'exige justement l'UX |
| 18 | Modale : « Envoi… », échec avec texte conservé, succès qui ferme et affiche un toast, « Trop d'envois » (State Patterns) | P | AD-17 : RateLimiter, champ piège, délai minimal. Les états relèvent naturellement du Live Component, mais le passage de relais au toast global n'est pas défini, pas plus que le rendu du refus du RateLimiter dans la modale |
| 19 | Modale : mention de la durée de conservation (NFR-8) | P | AD-17 : 12 mois [ASSUMPTION]. La mention affichée et la purge doivent lire la même valeur |
| 20 | Toast global : 4 s, un seul à la fois, `aria-live="polite"` (Component Patterns, Accessibility) | M | Aucun propriétaire. Une région `aria-live` insérée au moment du message n'est pas annoncée de façon fiable. Elle doit exister dans le layout, hors de la zone remplacée |
| 21 | « Partager » : feuille native sur mobile, copie et toast « Lien copié » sur ordinateur, marqueur de FR-29 ; depuis la page **et depuis le lecteur** | P | AD-15 : `share-button` ajoute `?via=partage`. Il manque le critère « mobile » (`navigator.share` existe aussi sur certains ordinateurs) et l'URL à partager depuis le lecteur (celle de l'apparition en cours, pas celle de la page) |
| 22 | `admin-alert` : une alerte par vidéo indisponible, qui **disparaît quand la nouvelle vidéo est disponible** ; alerte de nouveaux signalements ; « Remplacer le lien » qui ouvre le champ vidéo | P | AD-13 et AD-14 : `VideoBecameUnavailable`, et des handlers qui « alimentent une alerte ». Si l'alerte est stockée, rien ne la résout, puisqu'aucun événement n'existe au retour à `available`. Le cycle de vie de l'alerte n'est pas défini |
| 23 | Tableau de bord : « signalements non lus » (IA du back-office) | M | `Report` (AD-17) n'a pas d'état lu ou non lu |
| 24 | Tableau de bord : chiffres d'audience clés, partages et visites par lien partagé (FR-29 ; memlog UX) | M | AD-15 décrit la collecte dans Umami, mais pas la **lecture** vers le tableau de bord : aucun port, aucun adaptateur (API Umami ou lecture SQL de la base `umami`), aucun secret |
| 25 | Pied de page commun : à propos, code source, vie privée, crédits photos (EXPERIENCE IA) | M | Aucune route, aucune source de données. La page « crédits photos » doit agréger les images publiables des fiches publiées. Les URL `/a-propos`, `/vie-privee` et `/credits-photos` sont absentes du schéma « figé » d'AD-10 |
| 26 | Crédit et licence affichés sous chaque photo (DESIGN Do's) | P | AD-16 : le composant d'image gère le placeholder et `alt`, mais n'affiche pas le crédit |
| 27 | Cinq listes publiques et accueil (IA : modèles, marques, morceaux, artistes, musiciens) | **X/M** | AD-10 « fige » le schéma, mais il n'y a ni `/`, ni `/marques`, ni `/morceaux`, ni `/artistes`, ni `/musiciens` en liste. La page « Introuvable » renvoie pourtant vers « l'accueil et les cinq listes » |
| 28 | Compteur sous le titre, qui reprend le filtre (« 5 basses ») | M | Il faut un libellé singulier et pluriel par `InstrumentType`, et le compte via `PublishedCatalog`. La forme des valeurs de `?type=` n'est pas fixée non plus |
| 29 | Apparition retirée : message, **plus des liens vers le modèle et le morceau s'ils sont publiés** (FR-11) | **X** | AD-10 : 410 pour une apparition « dépubliée **ou supprimée** ». Une apparition supprimée n'a plus de modèle ni de morceau à afficher, et rien ne prouve qu'elle a existé (sinon c'est un 404). Il manque une trace conservée après la suppression |
| 30 | Pages d'erreur (404, 410, 500 avec « Réessayer ») sans couper le lecteur | C | AD-1 |
| 31 | Police Inter auto-hébergée, avec la pile système en repli [ASSUMPTION] (DESIGN Typography) | M | Absente de la stack et des conventions. Elle a pourtant une incidence sur NFR-4 (poids, `preload`) et sur NFR-8 (pas de Google Fonts, aucun tiers) |
| 32 | Jetons de DESIGN.md partagés avec le back-office | C | Conventions, Styles : `tokens.css` alimente Tailwind et le thème EasyAdmin. Écart de layout accepté (section Écarts) |
| 33 | Ligne « Joue pour », grilles « Instruments joués » et « Instruments entendus », artiste solo à deux pages | C | AD-4, via AD-9 |
| 34 | Aplat des cartes typographiques stable, calculé à partir de l'identifiant | M (mineur) | Aucune fonction unique désignée : un risque de dérive entre templates, comme ce que AD-16 évite pour les images |
| 35 | `prefers-reduced-motion` : indicateur figé, pas de soulèvement des cartes, panneau mobile sans animation | M (mineur) | Absent. Le panneau mobile est animé par le contrôleur `player`, donc le JS doit aussi tenir compte du réglage |
| 36 | Seuils responsives : `player-bar` à partir de 768 px (tablette comprise), `player-mobile` en dessous | P | AD-12 dit « ordinateur » et « mobile » sans seuil. Rien n'oblige le passage d'un seuil à l'autre (rotation d'une tablette) à se faire **en CSS seulement**, sans déplacer l'iframe |
| 37 | Lecteur mobile posé juste au-dessus de la `tab-bar` ; espace réservé « pour que rien ne passe dessous », alors que la vignette « se détache du contenu qui défile dessous » | P | AD-12 donne les tailles, mais pas l'empilement (tab-bar, mini-barre, vignette) ni la hauteur réservée. L'UX est ambiguë sur la vignette. La hauteur de `player-bar` (~232 px d'après le memlog) n'apparaît pas non plus dans la spine |
| 38 | Échec de chargement : `unavailable-visual` **remplace** la vidéo dans le lecteur | P | Compatible avec AD-12, puisqu'il n'y a plus de lecture. Il faut toutefois préciser que l'iframe reste en place sous le visuel et qu'elle est découverte avant la prochaine lecture |
| 39 | Pas de bandeau de cookies (NFR-8) | P | Umami fonctionne sans cookie (AD-15). En revanche, le Live Component de la modale et son « délai minimal » ne doivent pas ouvrir de session, donc pas de cookie, sur les pages publiques. Ce point n'est pas écrit |
| 40 | Écarts amont liés au « un seul modèle » et aux tailles tranchées | **X** (incomplet) | La section Écarts ne cite qu'EXPERIENCE.md. **DESIGN.md** dit encore « la miniature du ou des modèles », « les modèles en liens », « puis les modèles en lignes avec leur photo », et renvoie toujours la taille de la vignette et la hauteur de la barre à l'architecture. EXPERIENCE dit aussi « chaque modèle sont des liens ». Les Open Items 2 (lecteur et rendu serveur) et 4 (« Joue pour ») ne sont pas déclarés fermés |

Remarque hors UX, relevée en passant : AD-17 présente le signalement comme « la seule saisie publique », alors qu'AD-13 ouvre un `POST` anonyme pour le signal d'échec du lecteur. Les deux règles sont à aligner.

## Corrections proposées

Elles sont classées par importance. Les identifiants AD renvoient à la spine.

1. **AD-12, superpositions (contradiction 17).** Ajouter : « Aucune superposition (voile de modale, feuille mobile, toast, menu) ne recouvre la fenêtre vidéo pendant la lecture. Sur ordinateur, le voile `scrim` s'arrête au bord supérieur de `player-bar`. Sur mobile, la feuille de la modale s'ouvre au-dessus de la pile formée par le lecteur et la `tab-bar`, ou le lecteur reste au-dessus du voile (z-index). Le toast se place au-dessus du lecteur, sans le chevaucher. » Ajouter un test Playwright : modale ouverte pendant la lecture, iframe visible et non recouverte.

2. **AD-10, apparition supprimée (contradiction 29).** Ajouter : « La suppression d'une apparition laisse une trace (slug, `ModelId`, `SongId`, date) dans la table d'historique des slugs. Une URL de trace répond 410 avec les liens vers le modèle et le morceau s'ils sont publiés (via `PublishedCatalog`). Sans trace, la réponse est 404. » Sinon, déclarer en écart que seule une apparition dépubliée offre ces liens.

3. **AD-10, schéma d'URL complet (ligne 27, plus 25).** Compléter le schéma figé avec `/`, `/marques`, `/morceaux`, `/artistes`, `/musiciens` (listes), `/a-propos`, `/vie-privee`, `/credits-photos` et `/sitemap.xml`. Fixer la forme de `{type}` : le slug de l'`InstrumentType`, par exemple `guitare-electrique`.

4. **AD-11, source des métadonnées du lecteur (lignes 5, 15 et 21).** Ajouter : « Le bouton d'écoute porte, à côté de lui, un `<template>` rendu par Twig avec le catalogue qui a rendu la page (`PublishedCatalog` ou `PreviewCatalog`). Ce template contient le titre, l'interprète, la miniature et l'URL du modèle, ainsi que l'URL canonique de l'apparition. `player:play` le référence, et le lecteur le clone dans sa vue. Aucun appel au serveur n'a lieu au moment de l'écoute, et la prévisualisation fonctionne sans variante. » Le bouton « Partager » du lecteur partage l'URL canonique de l'apparition en cours.

5. **AD-11, liens hors de la zone remplacée (ligne 8, plus 9 et 14).** Ajouter : « Tout lien rendu hors de la zone remplacée (lecteur, liens d'évitement, et en-tête, `tab-bar` et pied de page s'ils y sont) cible explicitement la zone de contenu (`data-turbo-frame`, selon le mécanisme retenu au spike). Un lien qui provoquerait un remplacement du `body` est un défaut. » Ajouter au spike et à Playwright : clic sur un lien du lecteur, bouton « Précédent » puis « Suivant », restauration depuis le cache Turbo, et lecture ininterrompue dans chaque cas. Fixer dans l'arborescence l'emplacement de l'en-tête, de la `tab-bar` et du pied de page. S'ils sont hors zone, l'entrée active est recalculée à chaque `turbo:load`.

6. **Squelettes (ligne 13).** Choisir et l'écrire dans AD-1. Option A : barre de progression de Turbo, et pas de squelette ; l'écart est alors déclaré dans EXPERIENCE (State Patterns) et DESIGN (`skeleton`). Option B : un contrôleur `page-skeleton` qui, au-delà d'un délai (environ 300 ms après `turbo:visit`), remplace la zone de contenu par un `<template>` de squelette choisi d'après un attribut `data-skeleton="list|detail"` du lien. Il n'intervient pas lors d'une restauration depuis le cache.

7. **Nouvelle règle d'interface, propriétaires dans le layout (lignes 7, 10, 11 et 20).** Ajouter un AD, ou un paragraphe d'AD-11 : « Hors de la zone remplacée vivent le contrôleur `player`, la région `aria-live` du `toast` (contrôleur `toast` : un seul message, 4 s, commande `toast:show`), le lien d'évitement « Aller au lecteur » (affiché ou retiré selon `player:state`) et l'espace réservé en bas de page. Cet espace est piloté par `player` à travers une variable CSS posée sur `<html>`, que Turbo ne remplace pas. Le contrôleur `player` porte la région nommée « Lecteur », le nom du bouton lecture/pause, la progression exposée en valeur et en texte, et **réécrit le `title` de l'iframe à chaque écoute**. Dans le DOM, le lecteur suit `<main>`. »

8. **Retour à la liste filtrée (ligne 12).** Ajouter aux Conventions JavaScript : « Le lien « ← Liste » est rendu par le serveur vers la liste non filtrée. Le contrôleur `back-link` le réécrit avec la dernière URL de liste visitée, gardée en `sessionStorage` par la page de liste. Les URL de détail ne portent jamais de paramètre d'origine (AD-10). »

9. **Tableau de bord du back-office (lignes 22, 23 et 24).**
   - AD-13 et AD-14 : « Les alertes du tableau de bord sont une **requête sur l'état courant** (apparitions dont la vidéo est `unavailable`, signalements non lus, vérification en panne). Elles ne sont jamais stockées, et disparaissent donc d'elles-mêmes quand l'état change. Le mail n'est envoyé qu'à la transition. » « Remplacer le lien » pointe vers l'URL d'édition EasyAdmin, avec une ancre sur le champ vidéo.
   - AD-17 : `Report` porte `readAt` (nul tant que le signalement n'a pas été ouvert). Le use case `MarkReportRead` l'écrit.
   - AD-15 : ajouter le port `AudienceStatistics` (Application) et un adaptateur Infrastructure vers l'API d'Umami (jeton dans les secrets d'AD-19), avec un cache court. L'événement `Partage` et les visites qui arrivent avec la provenance « partage » sont les deux chiffres exposés.

10. **AD-15 et AD-18, prévisualisation et mesure (ligne 15).** « Sous `/apercu` et `/admin`, le module `analytics` n'envoie rien et `PageMeta` pose `noindex`. Dans une prévisualisation, un lien vers une fiche encore en brouillon pointe vers son URL `/apercu/…`. »

11. **Section « Écarts à reporter en amont » (ligne 40).** Ajouter :
    - « **DESIGN.md, `player-bar` et `player-mobile`** : un seul modèle (AD-5). Les tailles sont tranchées (AD-12), notamment la hauteur de la barre, environ 232 px. »
    - « **EXPERIENCE.md, Open Items** : l'item 2 est fermé par AD-1 et AD-11 (sous réserve du spike), l'item 4 par AD-4. »
    - selon le choix fait en 6, l'écart sur `skeleton` ;
    - selon le choix fait en 1, la précision « le voile n'atteint pas le lecteur » pour DESIGN.md (Superpositions).

12. **AD-16, crédits (lignes 25 et 26).** « Le composant d'image affiche le crédit et la licence sous chaque photo publiable. La page `/credits-photos` liste, via `PublishedCatalog`, les images publiables des marques et des modèles publiés. »

13. **AD-12, seuils et empilement mobile (lignes 36 et 37).** « `player-bar` à partir de 768 px, `player-mobile` en dessous. Ces seuils correspondent aux points `md` (768) et `lg` (1024) de Tailwind. Le passage d'un seuil à l'autre se fait en CSS seulement, avec le même DOM et la même iframe. Sur mobile, l'ordre de bas en haut est : `tab-bar`, mini-barre, puis vignette flottante. L'espace réservé couvre la `tab-bar` et la mini-barre (la vignette flotte au-dessus du contenu). » Ce dernier point est à faire confirmer à Jef, car l'UX est ambiguë.

14. **AD-12, fermeture et erreur (lignes 2, 7 et 38).** « Avant la première écoute et après une fermeture, le lecteur est arrêté et son conteneur peut être masqué. Il est rendu visible **avant** toute lecture. En état `error`, `unavailable-visual` couvre l'iframe arrêtée, puis se retire à la commande `player:play` suivante. »

15. **Stack et Conventions, police (ligne 31).** « Inter [ASSUMPTION], fichiers woff2 auto-hébergés, servis par AssetMapper avec `font-display: swap` et `preload` de la graisse principale. Aucune police tierce (NFR-8). » Elle est utilisée aussi par le thème EasyAdmin.

16. **Conventions, mineurs (lignes 4, 19, 28, 34, 35 et 39).**
    - L'état « en cours » s'applique à la **ligne** `tracklist-row` comme au bouton : c'est le contrôleur `play-button` qui pose la classe sur sa ligne.
    - La durée de conservation des signalements est un paramètre unique, lu à la fois par la mention de la modale et par la purge.
    - `InstrumentType` porte un libellé singulier et un libellé pluriel pour le compteur.
    - L'aplat d'une carte typographique est calculé par une seule fonction Twig à partir de l'UUID.
    - Les animations ne sont déclarées que sous `prefers-reduced-motion: no-preference`, et le contrôleur `player` consulte `matchMedia` pour animer le panneau.
    - Le Live Component de la modale n'ouvre pas de session sur les pages publiques : le délai minimal repose sur un horodatage signé.
    - Alignement d'AD-17 avec le `POST` de signal d'AD-13.
