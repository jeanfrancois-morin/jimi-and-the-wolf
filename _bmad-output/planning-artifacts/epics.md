---
status: final
stepsCompleted: [1, 2, 3, 4]
inputDocuments:
  - prds/prd-jimi-and-the-wolf-2026-11-27/prd.md
  - architecture/architecture-jimi-and-the-wolf-2026-11-28/ARCHITECTURE-SPINE.md
  - architecture/architecture-jimi-and-the-wolf-2026-11-28/upstream-deltas.md
  - ux-designs/ux-jimi-and-the-wolf-2026-11-27/DESIGN.md
  - ux-designs/ux-jimi-and-the-wolf-2026-11-27/EXPERIENCE.md
precedence: "Quand l'architecture contredit le PRD ou l'UX (voir upstream-deltas.md), les stories suivent l'architecture."
---

# Jimi and the Wolf - Epic Breakdown

## Overview

Ce document découpe en epics et en stories implémentables les exigences du PRD, de la spécification UX (DESIGN.md et EXPERIENCE.md) et de la spine d'architecture. Les écarts que l'architecture introduit par rapport au PRD et à l'UX ([upstream-deltas.md](architecture/architecture-jimi-and-the-wolf-2026-11-28/upstream-deltas.md)) sont appliqués ici : ils sont signalés par « *(AD-n)* » dans les exigences concernées.

## Requirements Inventory

### Functional Requirements

**Pages du catalogue**

- FR-1 : Le visiteur consulte la page d'un modèle (`/instruments/{slug}`) : article, marque, type d'instrument, période de production, image, et liste de ses apparitions visibles (musicien, morceau, interprète, version), chacune renvoyant vers le morceau, le musicien et l'interprète.
- FR-2 : Le visiteur consulte la page d'une marque (`/marques/{slug}`) : présentation et liste de ses modèles visibles.
- FR-3 : Le visiteur consulte la page d'un morceau (`/morceaux/{slug}`) : d'abord les anecdotes et les modèles associés, puis l'interprète, l'année et l'album. Le genre n'est pas affiché.
- FR-4 : Le visiteur consulte la page d'un interprète (`/artistes/{slug}`) : ses morceaux, ses musiciens, et les modèles déduits des apparitions de ses morceaux. *(AD-4 : rôle `performer` d'un Artist.)*
- FR-5 : Le visiteur consulte la page d'un musicien (`/musiciens/{slug}`) : ses apparitions visibles tous interprètes confondus, la ligne « Joue pour » et les modèles qu'il joue. *(AD-4 : rôle `musician` d'un Artist.)*
- FR-6 : Le visiteur parcourt les listes des modèles, marques, morceaux, interprètes et musiciens. La liste des modèles se filtre par type d'instrument (`/instruments?type=basse`), le filtre figure dans l'URL et se réinitialise en une action. Pas de filtre par genre.
- FR-7 : La page d'accueil présente le projet, de 5 à 10 modèles en vedette, une sélection de morceaux en vedette et la liste des marques.
- FR-8 : Seuls les contenus visibles sont montrés aux visiteurs. Modèle et marque ont leur propre statut ; publiés, ils ont leur page même sans apparition (« Aucune apparition pour l'instant »). Morceau et artiste n'existent publiquement qu'à partir d'une apparition visible. *(AD-9 : visibilité en cascade marque → modèle → apparition.)*

**Apparitions et sources**

- FR-9 : Une apparition affiche l'anecdote, le modèle (un seul, AD-5), la version, l'enregistrement s'il est renseigné, le musicien, le morceau, l'interprète et ses sources.
- FR-10 : Une apparition sans source affiche clairement qu'il s'agit d'une attribution de l'auteur, non sourcée.
- FR-11 : Chaque apparition a une page propre (`/apparitions/{slug}`) qui l'identifie sans ambiguïté. Si elle n'est plus visible, son lien affiche « Cette apparition n'est plus disponible », avec des liens vers le modèle et le morceau s'ils restent visibles. *(AD-10 : réponse 410.)*

**Écoute**

- FR-12 : Le visiteur lance l'écoute d'une apparition depuis toute page qui l'affiche et depuis sa page propre ; la lecture démarre au timecode ; une nouvelle écoute remplace celle en cours.
- FR-13 : Aucune lecture ne démarre sans action du visiteur, y compris à l'ouverture d'un lien partagé.
- FR-14 : Le lecteur reste visible et continue pendant la navigation. Il montre la vidéo dans une fenêtre visible (règles YouTube), affiche le morceau, l'interprète et le modèle de l'apparition en cours avec un lien vers chacun, permet pause et reprise avec un bouton qui reflète l'état et une progression en temps réel. Fermer arrête et masque le lecteur. Un échec de chargement affiche le message de FR-19 et déclenche la détection. *(AD-5 : un seul modèle.)*

**Partage**

- FR-15 : Le visiteur copie le lien d'une apparition ou utilise le partage natif de son appareil.
- FR-16 : Le lien d'une apparition produit un aperçu riche (modèle, titre du morceau, interprète, image) ; les autres pages publiques produisent aussi un aperçu. *(AD-18 : en v1, l'image d'aperçu est le visuel par défaut.)*

**Vidéo indisponible**

- FR-17 : Le système détecte une vidéo indisponible par une vérification au moins quotidienne et quand le lecteur échoue à la charger.
- FR-18 : L'auteur est prévenu de chaque vidéo devenue indisponible, dans le back-office et par mail.
- FR-19 : Une apparition sans vidéo ou à vidéo indisponible reste publiée et lisible ; le bouton d'écoute laisse place à un visuel de remplacement et au message « Contenu non disponible, une mise à jour est en cours » (indisponible) ou « Écoute bientôt disponible » (pas encore de vidéo).

**Back-office**

- FR-20 : Seul l'auteur, authentifié, accède au back-office.
- FR-21 : L'auteur crée, modifie et supprime modèles, marques, morceaux, artistes et apparitions ; depuis une apparition, il crée à la volée le morceau ou l'artiste qui manque. *(AD-4 : une liste « Artistes » avec filtre par rôle remplace « Interprètes » et « Musiciens ».)*
- FR-22 : L'auteur colle un lien de partage YouTube ; le back-office en déduit la vidéo et le timecode, corrigeables. La vidéo est facultative.
- FR-23 : L'auteur ajoute, modifie ou retire les sources d'une apparition (zéro, une ou plusieurs).
- FR-24 : Apparitions, modèles et marques sont créés en brouillon ; l'auteur les prévisualise tels que les visiteurs les verront, puis les publie ou les dépublie.
- FR-25 : L'auteur remplace la vidéo d'une apparition sans la recréer ; l'écoute redevient possible.
- FR-26 : L'auteur met un modèle ou un morceau en vedette, ou l'en retire.
- FR-27 : L'auteur associe aux modèles et aux marques des images avec crédit, licence et texte alternatif facultatif. Une image sans crédit ou sans licence n'est jamais publiée (visuel neutre à la place). Morceaux et artistes n'ont pas d'image.

**Retours des visiteurs et mesure**

- FR-28 : Depuis une apparition, le visiteur ouvre un formulaire prérempli pour signaler une correction ou une précision, avec une adresse mail facultative. L'auteur consulte les signalements dans le back-office et en est prévenu par mail. Protection anti-spam sans CAPTCHA visuel.
- FR-29 : Le système mesure, sans cookie ni donnée personnelle, la fréquentation des pages, l'usage du bouton de partage et les visites arrivées par un lien partagé (marqueur non personnel sur le lien copié). L'auteur consulte ces mesures.

### NonFunctional Requirements

- NFR-1 : Référencement — chaque page publique est indexable sans JavaScript, avec titre et description propres, et un plan du site.
- NFR-2 : Accessibilité — conformité visée RGAA 4.1 (WCAG 2.1 AA), aucune lecture automatique, image décorative (`alt=""`) par défaut et informative si un texte alternatif est renseigné (A11Y-01).
- NFR-3 : Mobile — toutes les pages publiques, y compris le lecteur, sont utilisables sur téléphone.
- NFR-4 : Performance — Lighthouse > 90 sur mobile dans les quatre catégories ; le lecteur YouTube n'est chargé qu'à la première action d'écoute.
- NFR-5 : URL — URL stables, lisibles et harmonisées ; un renommage redirige l'ancienne URL en 301.
- NFR-6 : Open source — licence MIT, README, guide de contribution.
- NFR-7 : Sécurité — aucun secret versionné ; la seule saisie publique de texte libre (le signalement) est validée, nettoyée, limitée en fréquence, protégée du spam et toujours affichée échappée. *(AD-17 : trois saisies publiques, dont deux sans texte.)*
- NFR-8 : Vie privée — aucun cookie non essentiel, donc pas de bandeau ; données de signalement minimales et conformes au RGPD (finalité, durée, suppression).
- NFR-9 : Erreurs — page « introuvable » avec liens vers l'accueil et les listes ; une indisponibilité temporaire affiche un message explicite, jamais une page blanche.
- NFR-10 : Langue — français uniquement en v1.
- NFR-11 : Ouverture à plusieurs auteurs — ni le modèle de données ni l'authentification n'empêchent d'accueillir plus tard plusieurs auteurs et une modération.

### Additional Requirements

Issues de la spine d'architecture (AD-1 à AD-22, conventions, stack).

**Socle et starter (Epic 1, story 1)**

- **Starter : `symfony-docker` (FrankenPHP)**, service `php` renommé `app`, sur PHP 8.5, Symfony 8.2, PostgreSQL 18 (volume monté sur `/var/lib/postgresql`). Le bloc de l'entrypoint qui lance les migrations au démarrage est retiré (AD-19).
- Monolithe Symfony rendu côté serveur : Twig, Turbo, Stimulus, AssetMapper sans build, Tailwind 4 via `symfonycasts/tailwind-bundle` configuré en CSS (`@theme`), sans Node hors CI (AD-1).
- Hexagonal léger : modules `Catalog`, `Media`, `Feedback`, `Identity` et `src/Shared/`, chacun en `Domain/Application/Infrastructure/UI`. Règles de dépendance encodées dans **deptrac**, bloquant en CI (AD-2).
- Domaine pur : pas de Symfony ni Doctrine dans `Domain/`, mapping Doctrine XML, pas de setter public, une interface de repository par agrégat avec implémentations Doctrine et en mémoire (AD-2).
- Identifiants UUID v7 typés par agrégat ; dates en UTC, horloge injectée (`ClockInterface`) ; textes d'interface dans `translations/messages.fr.yaml` uniquement ; exceptions du domaine typées (Conventions).
- Qualité bloquante en CI : PHPUnit, PHPStan niveau max, PHP-CS-Fixer, deptrac, `tsc --noEmit --checkJs` (JS en `// @ts-check` + JSDoc), `composer audit`, Playwright + axe-core, Lighthouse CI mobile (seuil 90) sur accueil, page modèle et page apparition (Conventions, Tests).
- Foundry pour les données de test (`tests/Factory/`) et un jeu de démonstration local (Conventions).
- Dépôt open source : `LICENSE` (MIT), `README.md` (démarche BMAD, lien vers `_bmad-output/`), `CONTRIBUTING.md`, README d'exploitation ; dépendances compatibles MIT (NFR-6).

**Front et lecteur**

- Montage : un unique `<turbo-frame id="content" data-turbo-action="advance">` dans `<main>` ; en-tête, `tab-bar`, pied de page, lecteur et toast hors du frame ; le contrôleur `layout` émet `app:page-change` après mise à jour du titre et des `PageMeta` ; personne d'autre n'écoute `turbo:load` (AD-1).
- **Spike du lecteur : première story du front.** Il valide le montage d'AD-1, Précédent/Suivant, la restauration depuis le cache, le redimensionnement sans rechargement, les réponses d'erreur et la cohabitation avec le hot reload. S'il retient un autre montage, il réécrit AD-1 et AD-11 avant toute autre story du front (Deferred).
- Contrôleur Stimulus `player` unique, seul à référencer `YT`, API IFrame chargée à la première commande `player:play`. Contrat d'événements typé dans `assets/controllers/player-contract.js` : commandes `player:play` (`appearanceId`, `youtubeId`, `start`, `template`), `player:pause`, `player:close`, `toast:show` ; état `player:state` (`idle`, `loading`, `playing`, `paused`, `error`) reflété sur `<html>` (AD-11).
- `player:play` émis uniquement depuis un geste du visiteur ; les boutons retirent leur état « en cours » avant `turbo:before-cache` ; tout lien hors du frame porte `data-turbo-frame="content"` (AD-11).
- Fenêtre vidéo : 356 × 200 px (≥ 768 px), vignette 200 × 200 px (< 768 px), panneau déplié 16:9 pleine largeur ; jamais sous 200 × 200, jamais masquée ni recouverte pendant la lecture ; changement d'état par redimensionnement CSS, jamais par déplacement dans le DOM ; iframe `youtube-nocookie.com` créée par `player` avec `enablejsapi=1&origin=…` (AD-12).
- Modales sans `showModal()` : rendues dans le frame, voile borné par `--player-reserved-height`, contrôleur `modal` unique (focus, Échap, `inert` sur le frame seulement) (AD-12).
- Live Components autorisés uniquement dans le back-office et la modale de signalement (AD-1).
- Liens des templates générés par la seule fonction Twig `catalog_url(view)` ; lien « ← Liste » réécrit par `back-link` depuis `sessionStorage` (AD-10, Conventions).
- Animations uniquement sous `prefers-reduced-motion: no-preference` (Conventions).

**Domaine et données**

- Racines du module `Catalog` : Brand, Model, Artist, Song, Appearance ; InstrumentType en liste de référence versionnée par migration ; Appearance possède ses Sources et sa Video (objet-valeur) ; `Media` possède Image, `Feedback` Report, `Identity` User ; références entre agrégats par identifiant seulement (AD-3).
- Une seule entité Artist, rôles `performer` et `musician` déduits ; pages `/artistes/{slug}` et `/musiciens/{slug}` avec le même slug, 404 sans rôle effectif ; « Joue pour » exclut l'artiste lui-même (AD-4).
- Une apparition, un modèle (AD-5).
- Toute mutation passe par un use case (commande + handler) sur `command.bus` ; EasyAdmin est un adaptateur dont les formulaires sont liés aux commandes ; suppressions refusées si elles cassent le maillage ; création à la volée par `CreateArtist` / `CreateSong` (AD-6).
- `featuredRank` facultatif sur Model et Song ; l'accueil montre au plus 10 fiches visibles triées par rang (AD-6).
- Statut `draft`/`published` par le composant Workflow sur Brand, Model, Appearance, avec `firstPublishedAt` (AD-8).
- Lecture publique par le seul port `PublishedCatalog` (aperçu : `PreviewCatalog`), qui renvoie des read models immuables portant les valeurs dérivées ; `resolve{Type}(slug)` → `Visible`/`Gone`/`NotFound` ; Twig ne reçoit jamais d'entité ; pages HTML en `Cache-Control: private, no-cache` (AD-9).
- Schéma d'URL figé, service de slug unique (collision : suffixe interprète pour un morceau, numérique sinon), `Rename{Fiche}` seul à régénérer le slug, table d'historique commune en 301 sans chaîne, 410 pour une apparition ayant été visible, 404 sinon (AD-10).
- Parseur `Video::fromShareUrl()` dans le domaine : `youtube.com/watch`, `m.youtube.com`, `youtu.be`, `/shorts/`, `/live/`, `t=`, `start=`, `#t=` en secondes ou `[Nh][Nm][Ns]`, `si=` ignoré ; timecode entier en secondes, affiché « à partir de m:ss » (Conventions).
- Tri alphabétique avec collation française insensible aux accents (Conventions).

**Vidéo, événements, intégrations**

- Disponibilité `unchecked`/`available`/`unavailable` écrite uniquement par `RecordVideoAvailability`, qui ignore un résultat portant sur un ancien `youtubeId` ; verrou optimiste sur Appearance ; changer le `youtubeId` remet à `unchecked`, considéré jouable (AD-13).
- `CheckVideoAvailability` quotidien via Symfony Scheduler `stateful`, YouTube Data API v3 (`videos.list`, lots de 50) derrière le port `VideoChecker` ; règles d'indisponibilité ; `regionRestriction` ignoré ; échec technique journalisé sans écriture ; événements `VideoBecameUnavailable`, `AvailabilityCheckBroke`, `AvailabilityCheckRecovered` (AD-13).
- Signal d'échec du lecteur `POST /_signal/lecture` (UUID seul, 204), limité par IP et dédoublonné par `youtubeId` (10 min) (AD-13, AD-17).
- Valeur dérivée `listening` (`playable`, `no_video`, `unavailable`), seule consultée par la page, la tracklist et le lecteur (AD-13).
- Tableau de bord : alertes calculées sur l'état courant (vidéos indisponibles visibles, signalements non lus, vérification en panne depuis plus de 48 h, moins de 5 modèles en vedette) (AD-13).
- Bus Messenger : `command.bus` synchrone transactionnel ; événements du domaine collectés par un middleware et envoyés sur `event.bus` → transport Doctrine `async` (3 tentatives puis `failed`) ; handlers idempotents ; seuls des handlers d'Infrastructure envoient des mails (AD-14).
- Mesure : Umami auto-hébergé ≥ 3.5, sans page vue automatique ; module JS `analytics` seul à l'appeler (`pageview` sur `app:page-change`, `track('Partage')`) ; rien sous `/apercu`, `/admin` ni quand `umami.disabled` est posé ; marqueur `?via=partage` ajouté uniquement par `share-button` et retiré par `analytics` via `history.replaceState` ; port `AudienceStatistics` pour le tableau de bord (AD-15).
- Images : `Image::isPublishable()` seule source de vérité ; image principale = première publiable de la liste ordonnée ; composant Twig d'image unique (placeholder, crédit et licence, `alt=""`, WebP via LiipImagine) ; VichUploader + Flysystem local ; `/credits-photos` (AD-16).
- Signalement en Live Component sans session, horodatage signé, RateLimiter par IP, champ piège, texte toujours échappé ; conservation 12 mois (hypothèse à confirmer) lue par la modale, `/vie-privee` et la purge planifiée ; `DeleteReport` (AD-17).
- Métadonnées par un service `PageMeta` unique, rendu par un seul bloc du layout et repris dans la réponse du frame ; `/sitemap.xml` depuis `PublishedCatalog` ; `noindex` sous `/apercu`, `/admin` et en 410 ; image Open Graph par défaut en v1 (AD-18).
- Authentification : un pare-feu, `form_login` avec le template d'EasyAdmin habillé, `ROLE_AUTHOR` sur `^/admin` et `^/apercu`, `login_throttling` 5 essais / 15 min, décisions par voters (AD-7).
- En-têtes de sécurité posés par un seul écouteur et testés : CSP `script-src 'self'` + nonce, `frame-src https://www.youtube-nocookie.com`, `object-src 'none'`, `frame-ancestors 'none'`, `Referrer-Policy: strict-origin-when-cross-origin` ; aucun script inline (AD-22).
- Pages d'erreur 404, 410, 500 contenant le frame `content` ; template 500 sans base ; `layout` intercepte `turbo:frame-missing` et `turbo:fetch-request-error` (AD-1).

**Exploitation**

- Image de production unique (FrankenPHP worker mode) construite par GitHub Actions au merge et chaque semaine, publiée sur GHCR par SHA ; services avec état en `ResetInterface` (AD-19).
- Compose de production : `proxy` (Caddy, TLS, HSTS, sous-domaine Umami, `maintenance.html` en 502-504), `app`, `worker` (`messenger:consume async scheduler_default`), `database` (bases `app` et `umami`), `umami`, `backup` ; `trusted_proxies` ; aucun service propre à l'hébergeur (AD-19).
- Déploiement par SSH : pull, arrêt du worker, `pg_dump`, migration sur la nouvelle image, `up -d` ; migrations expand/contract ; retour arrière par SHA précédent (AD-19).
- Secrets par variables d'environnement depuis un fichier non versionné sur le VPS (AD-19, NFR-7).
- Sauvegardes nocturnes restic chiffrées vers un stockage objet hors hébergeur (B2 ou R2), rétention 7/4/6, `restic check` hebdomadaire, restauration testée avant lancement depuis une autre machine (AD-20).
- Supervision : `GET /healthz` sans base, sonde externe sur `/` et `/healthz`, heartbeats après `backup` et `CheckVideoAvailability` ; journaux JSON sur stdout, rotation, 14 jours ; Renovate, `unattended-upgrades` ; SSH par clé, pare-feu 22/80/443, provisionnement versionné ; SPF, DKIM, DMARC (AD-21).
- À trancher avant le premier déploiement : hébergeur (benchmark Hetzner, OVH, Scaleway), nom de domaine, fournisseur de mail, stockage de sauvegarde (Deferred).

### UX Design Requirements

**Jetons et fondations**

- UX-DR1 : Déclarer une seule fois en variables CSS (`assets/styles/tokens.css`) tous les jetons de DESIGN.md (couleurs, typographie, arrondis, espacements) et les brancher sur Tailwind 4 (`@theme`) et sur le thème EasyAdmin, sans couleur codée en dur ailleurs.
- UX-DR2 : Auto-héberger la police Inter en woff2 (`font-display: swap`, `preload` de la graisse principale), avec la pile système en repli.
- UX-DR3 : Thème clair uniquement : aucun mode sombre, ni au choix ni selon le système.
- UX-DR4 : Seuils responsives `md` = 768 px et `lg` = 1024 px ; grilles de cartes 5-6 colonnes (ordinateur), 3 (tablette), 2 (listes mobile), rangées horizontales à 2,5 cartes sur l'accueil mobile ; contenu centré dans 1200 px, colonne de lecture 680 px.
- UX-DR5 : Rouge brique `primary` réservé aux actions, à l'onglet actif, à la progression et à la ligne en cours ; jamais décoratif ni pour du texte courant.

**Navigation et mise en page**

- UX-DR6 : `header` fixe en haut (ordinateur et tablette) avec logo et cinq entrées « Instruments », « Marques », « Morceaux », « Artistes », « Musiciens », l'entrée active reflétant la section de la page (une page modèle active « Instruments »).
- UX-DR7 : `tab-bar` fixe en bas sur mobile (< 768 px), cinq onglets icône + libellé, cible ≥ 44 px, actif en `primary` ; toucher l'onglet actif ramène en haut de sa liste ; en-tête mobile réduit au logo.
- UX-DR8 : `footer` avec quatre liens : à propos, code source, vie privée, crédits photos.
- UX-DR9 : Lien « ← {Liste} » au-dessus du titre de chaque page de détail (l'apparition renvoie à la liste des modèles), qui rouvre la liste avec son dernier filtre.
- UX-DR10 : Liens d'évitement « Aller au contenu » (premier focalisable) et « Aller au lecteur » (quand le lecteur est ouvert), visibles au focus seulement.

**Composants**

- UX-DR11 : `button-primary`, `button-secondary` et `focus-ring` (2 px, décalage 2 px, sur tout élément interactif).
- UX-DR12 : `button-listen` : rond `primary` de 44 px avec triangle, remplacé pendant la lecture par trois barres « en cours » (figées sous `prefers-reduced-motion`) ; devient pause/reprise sur l'apparition en cours ; nom accessible complet (« Écouter *{morceau}* sur {modèle}, à partir de m:ss »).
- UX-DR13 : `card-model` : photo 3:4, nom en `headline-sm`, marque et type en `caption` ; toute la carte est un lien ; ombre et translation de 2 px au survol sur ordinateur seulement (hors reduced-motion).
- UX-DR14 : `card-typographic` : carré, aplat aubergine/sable/taupe calculé de façon stable à partir de l'UUID par une seule fonction Twig, titre en `card-title` jusqu'à trois lignes, surtitre « Morceau », « Artiste » ou « Musicien » ; texte réel, jamais une image ; aussi utilisée pour les marques sans visuel.
- UX-DR15 : `photo-placeholder` : aplat `outline-variant` au format de la photo remplacée, mention « Visuel neutre ».
- UX-DR16 : Carrousel des modèles en vedette : 5 à 10 modèles, `carousel-arrow` et `carousel-dots`, défilement manuel seulement (flèches, balayage, clavier), présentation du projet à côté (au-dessus sur mobile), bouton principal qui ouvre le modèle affiché.
- UX-DR17 : `chip-filter` : choix unique « Tous », « Guitare électrique », « Guitare acoustique », « Basse », « Batterie », « Clavier », « Autre » ; filtre dans l'URL ; compteur sous le titre (« 5 basses ») ; sur mobile, rangée défilante avec « Tous » en premier et la puce active juste après.
- UX-DR18 : `tracklist-row` : bouton d'écoute, trois colonnes selon la page hôte (modèle : morceau+interprète+année / musicien / version ; morceau : modèle / musicien / version ; interprète : morceau+album+année / musicien / modèle ; musicien : morceau+interprète+année / modèle / version), miniature devant un modèle, chevron vers la page apparition ; chaque nom est un lien distinct ; ligne en cours en `surface-sunken` avec titre `primary` ; pas de colonne Sources ; libellés courts « Écoute bientôt disponible » / « Contenu non disponible » à la place du bouton.
- UX-DR19 : `footnote-ref` : appel « [n] » en exposant `primary`, nommé « Source n », qui fait défiler jusqu'à la source et lui donne le focus ; chaque source porte un lien « ↑ » de retour.
- UX-DR20 : `unsourced-note` : « Attribution de l'auteur, d'après son expérience de musicien. Vous avez une source ? Apportez-la. », sans badge ni couleur, suivie de `link-report`.
- UX-DR21 : `link-report` : lien texte souligné « Apporter une précision », sous les sources, jamais un bouton.
- UX-DR22 : `see-also` : encart à droite du texte de la page apparition, une ligne par entité liée (modèle, morceau, interprète, musicien) avec miniature 44 px, titre et métadonnées ; chaque ligne est un lien unique.
- UX-DR23 : `player-bar` (≥ 768 px) : barre pleine largeur en bas, environ 232 px de haut, de gauche à droite : fenêtre vidéo 356 × 200 sur fond noir, miniature et nom du modèle, titre du morceau et interprète en liens, progression avec temps écoulé et total, « Partager », lecture/pause rond `on-surface`, fermeture ; ni réductible ni masquable. *(AD-5, AD-12.)*
- UX-DR24 : `player-mobile` (< 768 px) : état réduit = vignette 200 × 200 flottante au-dessus d'une mini-barre (titre, miniature du modèle, lecture/pause, fermeture) avec fine progression, posée au-dessus de `tab-bar` ; un toucher sur la mini-barre déplie un panneau plein écran (vidéo agrandie, titre, interprète, progression, contrôles, modèle avec photo) ; balayage vers le bas, bouton « Réduire » ou Échap le réduisent ; ouverture sans animation sous reduced-motion. *(AD-12.)*
- UX-DR25 : Lecteur accessible : `region` nommée « Lecteur », bouton « Lire » / « Mettre en pause », progression exposée en valeur et en texte (« 1:04 sur 4:20 »), `title` de l'iframe réécrit (« Vidéo : *{morceau}*, {interprète} »), Espace = lecture/pause quand le focus est dans le lecteur, indicateur de chargement sur le bouton pendant le chargement, ordre de focus après le contenu principal.
- UX-DR26 : `unavailable-visual` : aplat `surface-sunken` au format de la fenêtre vidéo, icône de note barrée et message de FR-19.
- UX-DR27 : `modal` : centrée sur ordinateur, feuille montant du bas sur mobile, voile `scrim` qui n'atteint pas le lecteur ; capture du focus sur le premier champ, Échap ferme, focus rendu au déclencheur ; jamais deux modales empilées. *(AD-12.)*
- UX-DR28 : `toast` : bandeau sombre en bas, au-dessus du lecteur sans le chevaucher, 4 s, un seul à la fois, annoncé par une région `aria-live="polite"`.
- UX-DR29 : Bouton « Partager » (page apparition et lecteur) : feuille de partage native sur mobile, sinon copie et toast « Lien copié » ; le lien porte `?via=partage`.
- UX-DR30 : Chargement entre pages par la barre de progression de Turbo ; `skeleton` n'est pas utilisé pour les transitions. *(AD-1.)*
- UX-DR31 : Formulaires (`input`) : cadre `outline`, `on-surface` au focus, `error` en erreur avec message sous le champ.

**Back-office**

- UX-DR32 : Back-office EasyAdmin habillé des jetons de DESIGN.md, avec sa propre mise en page (écart accepté) ; conçu pour l'ordinateur, consultable sur téléphone.
- UX-DR33 : `badge-status` « Brouillon » / « Publié » et `preview-banner` fixé en haut en prévisualisation : « Prévisualisation — brouillon, invisible pour les visiteurs ».
- UX-DR34 : `admin-alert` : une alerte par vidéo indisponible (« Vidéo indisponible depuis le {date} : *{morceau}* — {modèle}. Remplacer le lien. ») sur le tableau de bord et dans le formulaire d'apparition, dont l'action ouvre le formulaire sur le champ vidéo ; disparaît quand la nouvelle vidéo n'est plus indisponible.
- UX-DR35 : Formulaire d'apparition : collage du lien YouTube qui remplit vidéo et timecode modifiables, aperçu calé sur le timecode, message « Ce lien n'est pas un lien YouTube reconnu. Collez le lien de partage de la vidéo. » sans perte de saisie ; morceau et artistes en saisie prédictive avec « Créer “…” » ; sources ligne par ligne ; boutons « Enregistrer le brouillon », « Prévisualiser », « Publier » / « Dépublier » toujours visibles.
- UX-DR36 : Fiche modèle du back-office : article, images avec crédit et licence, vedette, liste de ses apparitions et bouton « Ajouter une apparition ».
- UX-DR37 : Tableau de bord : alertes vidéo, signalements non lus, chiffres d'audience clés, raccourcis de création ; liste des signalements avec lien vers l'apparition concernée.

**États et voix**

- UX-DR38 : États de page : « Aucune apparition pour l'instant » (modèle sans apparition) ; « Aucun instrument de ce type pour l'instant » + « Voir tous les instruments » (filtre vide) ; « Cette apparition n'est plus disponible » + liens (apparition retirée) ; « Cette page n'existe pas » + accueil et cinq listes (404, le lecteur continue) ; « Le site rencontre un problème. Réessayez dans un instant. » + « Réessayer » (erreur temporaire).
- UX-DR39 : États de la modale de précision : apparition affichée en tête et non modifiable, message obligatoire, mail facultatif, mention de la finalité et de la durée de conservation ; bouton « Envoi… » désactivé pendant l'envoi ; succès = fermeture + toast « Merci. Votre précision a bien été envoyée. » ; échec = message dans la modale, texte conservé ; « Vous avez envoyé plusieurs précisions à la suite. Réessayez dans quelques minutes. » ; la lecture continue.
- UX-DR40 : Page apparition dans l'ordre fixé par EXPERIENCE.md (surtitre, photo, titre, interprète, musicien et modèle en liens ; écoute et « à partir de m:ss » + « Partager » ; version et enregistrement ; anecdote ; sources ou `unsourced-note` ; `link-report` ; `see-also`), le bouton d'écoute visible sans défilement sur mobile comme sur ordinateur.
- UX-DR41 : Voix de l'interface : vouvoiement ou formes impersonnelles, phrases courtes, ni point d'exclamation ni emoji ; titres d'œuvres en italique dans le texte courant, en romain dans les titres et cartes ; tous les textes dans `messages.fr.yaml`.
- UX-DR42 : Interdits d'interaction : lecture automatique, défilement automatique, défilement infini, fenêtres surgissantes non sollicitées, bandeau de cookies, CAPTCHA visuel, modales empilées, double-clic et appui long.

### FR Coverage Map

| FR | Epic | Résumé |
| --- | --- | --- |
| FR-1 | Epic 2 | Page modèle |
| FR-2 | Epic 2 | Page marque |
| FR-3 | Epic 2 | Page morceau |
| FR-4 | Epic 2 | Page interprète (rôle d'un Artist) |
| FR-5 | Epic 2 | Page musicien (rôle d'un Artist) |
| FR-6 | Epic 2 | Listes et filtre par type |
| FR-7 | Epic 2 | Page d'accueil |
| FR-8 | Epic 2 | Visibilité en cascade |
| FR-9 | Epic 2 | Contenu d'une apparition |
| FR-10 | Epic 2 | Apparition non sourcée |
| FR-11 | Epic 2 | Page apparition, 410 |
| FR-12 | Epic 3 | Lancer l'écoute au timecode |
| FR-13 | Epic 3 | Jamais de lecture automatique |
| FR-14 | Epic 3 | Lecteur persistant |
| FR-15 | Epic 3 | Partager une apparition |
| FR-16 | Epic 2 | Aperçu de lien (`PageMeta`) |
| FR-17 | Epic 4 | Détection des vidéos indisponibles |
| FR-18 | Epic 4 | Alerte à l'auteur |
| FR-19 | Epic 2, 3, 4 | « Écoute bientôt disponible » (2), échec dans le lecteur (3), vidéo indisponible (4) |
| FR-20 | Epic 1 | Accès réservé au back-office |
| FR-21 | Epic 1 | Gestion du catalogue, création à la volée |
| FR-22 | Epic 1 | Lien YouTube et timecode |
| FR-23 | Epic 1 | Sources |
| FR-24 | Epic 1, 2 | Brouillon et publication (1), prévisualisation (2) |
| FR-25 | Epic 4 | Remplacement de vidéo |
| FR-26 | Epic 1 | Mise en vedette |
| FR-27 | Epic 1, 2 | Saisie des images (1), affichage et `/credits-photos` (2) |
| FR-28 | Epic 5 | Signaler une précision |
| FR-29 | Epic 5 | Mesure d'audience sans cookie |

Les NFR n'ont pas d'epic propre : elles entrent dans les critères d'acceptation des stories concernées (NFR-6 au socle de l'Epic 1 ; NFR-1, NFR-2, NFR-3, NFR-4, NFR-5, NFR-9, NFR-10 dans les Epics 2 et 3 ; NFR-7, NFR-8 dans les Epics 2, 5 et 6 ; NFR-11 dans l'Epic 1).

## Epic List

### Epic 1 : Jef saisit son catalogue
Jef se connecte au back-office local et y crée marques, modèles, artistes, morceaux et apparitions, avec sources, images (crédit, licence), lien YouTube « à partir de t », création à la volée, brouillon et publication, mise en vedette et renommage avec historique des slugs. L'epic pose le socle (starter symfony-docker, couches et deptrac, CI de qualité, `LICENSE`, `README.md`, `CONTRIBUTING.md`), protège le contenu éditorial local (instance de contenu dans son propre dossier et son propre projet Compose, base `app_contenu` séparée de `app_dev` et `app_test`, garde-fou sur les fixtures, images rangées par base, volumes `external`, mise à jour qui sauvegarde avant de migrer, règle dans `AGENTS.md`) pour que Jef saisisse son contenu pendant que les agents développent la suite, et fournit une commande de sauvegarde locale réutilisée au transfert en production.
**FRs covered:** FR-20, FR-21, FR-22, FR-23, FR-24 (statuts), FR-26, FR-27 (saisie)

### Epic 2 : Le visiteur parcourt le catalogue
Le visiteur arrive par un moteur de recherche ou par l'accueil, navigue de modèle en musicien et lit anecdotes et sources ; Jef prévisualise ses brouillons. La story 1 est le spike du layout et du lecteur (AD-1, Deferred). Suivent les jetons et la mise en page, la navigation, `PublishedCatalog`, toutes les pages et listes, le filtre, l'accueil, la page apparition, les codes 410 et 404, `PageMeta`, le plan du site, les en-têtes de sécurité (AD-22), `/credits-photos` et l'état « Écoute bientôt disponible ».
**FRs covered:** FR-1, FR-2, FR-3, FR-4, FR-5, FR-6, FR-7, FR-8, FR-9, FR-10, FR-11, FR-16, FR-19 (pas de vidéo), FR-24 (prévisualisation), FR-27 (affichage)

### Epic 3 : Le visiteur écoute le passage et le partage
Le visiteur lance l'écoute au timecode depuis une tracklist ou la page apparition ; le lecteur persiste pendant la navigation, sur ordinateur (`player-bar`) comme sur mobile (vignette et panneau) ; il partage le lien marqué, avec le toast de confirmation.
**FRs covered:** FR-12, FR-13, FR-14, FR-15, FR-19 (échec dans le lecteur)

### Epic 4 : Une vidéo disparue ne casse rien
Vérification quotidienne et signal d'échec du lecteur ; Jef est prévenu par mail et sur le tableau de bord ; la page reste lisible avec `unavailable-visual` ; « Remplacer le lien » rétablit l'écoute.
**FRs covered:** FR-17, FR-18, FR-19 (vidéo indisponible), FR-25

### Epic 5 : Les visiteurs apportent des précisions, et Jef mesure les partages
Modale de signalement protégée sans CAPTCHA, signalements reçus, lus et supprimés, purge après la durée de conservation, page `/vie-privee` ; Umami auto-hébergé, comptage de `?via=partage`, chiffres sur le tableau de bord.
**FRs covered:** FR-28, FR-29

### Epic 6 : Le site est en ligne et le contenu est à l'abri
Choix de l'hébergeur, image GHCR, Compose de production, proxy et `maintenance.html`, déploiement SSH, sauvegardes restic hors du VPS et restauration testée, supervision (AD-21, avec Ember comme outil de diagnostic par SSH), et transfert vérifié du contenu local (`app_contenu` et ses images) vers la production.
**FRs covered:** aucune FR en propre (NFR-6, NFR-7, NFR-8, NFR-9, AD-19 à AD-21)

**Dépendances :** 1 → 2 → 3 → 4 → 5 → 6. Seul le signal d'échec du lecteur (Epic 4) exige l'Epic 3. L'Epic 5 ne dépend pas de l'Epic 4.

**Écarts à reporter dans la spine** (à ajouter à `upstream-deltas.md`, branche `docs/…`) : Ember comme outil de diagnostic dans AD-21 ; l'instance de contenu locale séparée (dossier, projet Compose, base `app_contenu` distincte de `app_dev` et `app_test`, mise à jour qui sauvegarde avant de migrer) dans AD-19 ; et, dans la même branche, une mention de cette configuration dans `vitrine.html` (l'auteur saisit son contenu pendant que le projet évolue, sans interférence).

## Epic 1 : Jef saisit son catalogue

Jef se connecte au back-office local et y saisit tout le catalogue (marques, modèles, artistes, morceaux, apparitions, sources, images), en brouillon ou publié, sans risque pour son contenu. Le socle technique et open source est posé dès la première story.

### Story 1.1 : Initialiser le dépôt applicatif et sa CI

En tant que Jef, mainteneur du projet,
je veux un dépôt Symfony qui démarre en une commande et dont la CI bloque toute dérive d'architecture,
afin que chaque story suivante parte d'un socle propre, lisible et open source.

**Acceptance Criteria:**

**Given** un poste avec Docker
**When** Jef lance `docker compose up` à partir du starter symfony-docker
**Then** l'application Symfony 8.2 sur PHP 8.5 (FrankenPHP) répond en local, avec PostgreSQL 18 dont le volume est monté sur `/var/lib/postgresql`
**And** le service `php` du starter est renommé `app`, et le bloc de l'entrypoint qui lance les migrations au démarrage est retiré (AD-19)

**Given** le dépôt initialisé
**When** on inspecte `src/`
**Then** il contient les modules `Catalog`, `Media`, `Feedback`, `Identity`, chacun en `Domain/Application/Infrastructure/UI`, et `src/Shared/` (identifiants UUID v7 typés, horloge `ClockInterface`, bus)
**And** deptrac encode la table des couches d'AD-2 et échoue si `Domain/` importe Symfony ou Doctrine

**Given** une PR ouverte
**When** la CI GitHub Actions s'exécute
**Then** PHPUnit, PHPStan au niveau max, PHP-CS-Fixer (règles Symfony), deptrac, `tsc --noEmit --checkJs` et `composer audit` passent, et chacun bloque le merge en cas d'échec

**Given** le bus de commandes
**When** une commande est envoyée sur `command.bus`
**Then** elle s'exécute de façon synchrone dans une transaction Doctrine, et les événements enregistrés par les agrégats sont collectés après la transaction et routés vers le transport Doctrine `async` (3 tentatives puis `failed`) (AD-14)

**Given** le dépôt public
**When** un visiteur ouvre sa racine
**Then** il trouve `LICENSE` (MIT), `README.md` (présentation, démarche BMAD, lien vers `_bmad-output/`) et `CONTRIBUTING.md` (installation locale, règles de commit et de branche, tests et lint exigés) (NFR-6, SM-4)
**And** `translations/messages.fr.yaml` existe, seul catalogue de textes en v1, en français uniquement (NFR-10), et `.env` est versionné sans aucun secret (NFR-7)

### Story 1.2 : Protéger le contenu éditorial local

En tant que Jef,
je veux saisir mon contenu réel dans une instance locale séparée, qu'aucun agent ni aucune fixture ne peut toucher,
afin de rédiger mes apparitions pendant que les agents développent les stories suivantes, sans risque de perdre mon travail.

**Acceptance Criteria:**

**Given** la configuration par défaut du dépôt
**When** un agent ou un développeur lance l'application
**Then** elle utilise la base `app_dev`, les tests utilisent `app_test`, et aucun fichier versionné ne mentionne `app_contenu` comme base active

**Given** l'instance de contenu décrite dans le README
**When** Jef la crée
**Then** elle vit dans un dossier distinct de ceux des agents (clone ou worktree qui suit `main`), seul à porter un `.env.local` non versionné qui sélectionne `app_contenu`
**And** elle a son propre `COMPOSE_PROJECT_NAME` et ses propres ports (HTTP, HTTPS, PostgreSQL), si bien qu'elle tourne en même temps que l'instance de dev des agents, avec ses propres conteneurs, sa propre base et ses propres volumes

**Given** la commande `doctrine:fixtures:load` (DoctrineFixturesBundle)
**When** elle est lancée sur une base dont le nom ne finit ni par `_dev` ni par `_test`
**Then** elle refuse de s'exécuter avec un message explicite, et la base n'est pas modifiée
**And** un test automatisé vérifie ce refus

**Given** les fichiers envoyés par le back-office
**When** une image est enregistrée
**Then** elle est rangée dans un dossier d'envoi propre à la base courante, si bien que la démonstration et le contenu réel ne partagent aucun fichier

**Given** le volume PostgreSQL et le volume des images de l'instance de contenu
**When** quelqu'un lance `docker compose down -v` dans l'un ou l'autre dossier
**Then** ces volumes, déclarés `external`, ne sont pas supprimés

**Given** une base de contenu
**When** Jef lance la commande de sauvegarde locale documentée
**Then** elle produit un `pg_dump` de `app_contenu` et une archive de ses images, horodatés, restaurables par une commande inverse documentée dans le README

**Given** de nouvelles stories mergées sur `main`
**When** Jef met à jour son instance (`git pull` sur `main`, puis la commande de mise à jour documentée)
**Then** la commande lance d'abord la sauvegarde locale, puis les migrations, et s'arrête sans migrer si la sauvegarde échoue
**And** l'instance de contenu ne reçoit jamais une branche `story/…` non mergée

**Given** `AGENTS.md`
**When** un agent le lit
**Then** il y trouve l'interdiction d'utiliser `app_contenu`, de créer dans son dossier de travail un `.env.local` qui la sélectionne, et d'agir sur le dossier ou les conteneurs de l'instance de contenu

### Story 1.3 : Se connecter au back-office

En tant que Jef,
je veux me connecter à un back-office qui m'est réservé,
afin d'être le seul à pouvoir modifier le catalogue.

**Acceptance Criteria:**

**Given** aucun compte
**When** Jef lance la commande console de création d'un auteur avec son identifiant
**Then** un `User` (module Identity) est créé avec le rôle `ROLE_AUTHOR` et un mot de passe haché saisi de façon interactive

**Given** un visiteur non authentifié
**When** il demande une URL sous `/admin` ou `/apercu`
**Then** il est redirigé vers la page de connexion (template d'EasyAdmin habillé du thème) (FR-20, AD-7)

**Given** la page de connexion
**When** 5 tentatives échouent en 15 minutes pour une même IP ou un même identifiant
**Then** les tentatives suivantes sont refusées jusqu'à la fin de la fenêtre

**Given** Jef authentifié
**When** il ouvre `/admin`
**Then** il voit le tableau de bord EasyAdmin avec les raccourcis de création et un menu latéral, aux couleurs et à la typographie des jetons de DESIGN.md déclarés une seule fois dans `assets/styles/tokens.css` (UX-DR1, UX-DR32)
**And** toute décision d'accès dans le code passe par `isGranted()` et un voter, jamais par un test sur l'utilisateur (NFR-11)

### Story 1.4 : Gérer les marques et leur statut

En tant que Jef,
je veux créer, modifier, publier, dépublier et supprimer des marques,
afin de préparer les fabricants de mes modèles.

**Acceptance Criteria:**

**Given** le formulaire de création d'une marque
**When** Jef saisit un nom et une présentation et enregistre
**Then** le use case `CreateBrand` crée la marque en `draft`, avec un slug unique produit par le service de slug du domaine (suffixe numérique en cas de collision) (AD-6, AD-10)
**And** les formulaires EasyAdmin sont liés à la commande, et `persistEntity()`/`updateEntity()` n'appellent jamais `persist()` ni `flush()` eux-mêmes

**Given** une marque en brouillon
**When** Jef clique sur « Publier »
**Then** la transition `publish` du composant Workflow la passe en `published` et pose `firstPublishedAt`, qui n'est jamais effacé par un `unpublish` ultérieur (AD-8)
**And** la liste des marques affiche `badge-status` « Brouillon » ou « Publié » (UX-DR33)

**Given** une marque
**When** Jef la supprime
**Then** la suppression passe par `DeleteBrand`
**And** le domaine expose la règle qui refusera la suppression d'une marque qui a des modèles, testée unitairement sur un repository en mémoire

### Story 1.5 : Gérer les modèles

En tant que Jef,
je veux créer et maintenir la fiche d'un modèle avec son article,
afin de poser les personnages du site avant d'y rattacher des apparitions.

**Acceptance Criteria:**

**Given** la liste de référence des types d'instrument
**When** la migration est jouée
**Then** les types « Guitare électrique », « Guitare acoustique », « Basse », « Batterie », « Clavier », « Autre » existent avec des slugs constants (`guitare-electrique`, `basse`…) versionnés par migration (AD-10)

**Given** le formulaire d'un modèle
**When** Jef saisit le nom, la marque, le type, la période de production et l'article, puis enregistre
**Then** `CreateModel` crée le modèle en `draft` avec un slug unique, rattaché à sa marque par identifiant (AD-3)
**And** les transitions `publish`/`unpublish` et `firstPublishedAt` fonctionnent comme pour la marque

**Given** une marque qui a au moins un modèle
**When** Jef tente de la supprimer
**Then** la suppression est refusée avec un message qui indique la raison

**Given** la fiche modèle du back-office
**When** Jef l'ouvre
**Then** elle montre l'article, le statut et un emplacement « Apparitions » (vide tant qu'aucune n'existe) (UX-DR36)

### Story 1.6 : Gérer les artistes et les morceaux

En tant que Jef,
je veux créer les artistes et les morceaux qu'ils signent,
afin de pouvoir y rattacher des apparitions.

**Acceptance Criteria:**

**Given** le formulaire d'un artiste
**When** Jef saisit un nom (personne ou groupe)
**Then** `CreateArtist` crée un `Artist` avec un slug unique, sans aucun rôle stocké (AD-4)

**Given** le formulaire d'un morceau
**When** Jef saisit un titre, un interprète existant, une année et un album
**Then** `CreateSong` crée le morceau, et refuse un morceau sans interprète existant
**And** en cas de collision de slug, le morceau prend le slug de son interprète en suffixe (`crossroads-cream`)

**Given** les listes du back-office
**When** Jef ouvre le menu
**Then** il trouve une liste unique « Artistes » (et non « Interprètes » et « Musiciens ») et une liste « Morceaux » (AD-4)
**And** Song et Artist n'ont ni statut ni image (AD-8, AD-16)

### Story 1.7 : Saisir une apparition et sa vidéo

En tant que Jef,
je veux ajouter à un modèle une apparition avec son anecdote et son lien YouTube « à partir de t »,
afin de relier le modèle au passage où on l'entend.

**Acceptance Criteria:**

**Given** la fiche d'un modèle
**When** Jef clique sur « Ajouter une apparition »
**Then** le formulaire s'ouvre avec ce modèle présélectionné, et propose le morceau, le musicien (un Artist), la version, l'enregistrement (facultatif) et l'anecdote
**And** l'apparition référence exactement un modèle (AD-5) et démarre en `draft`

**Given** le champ vidéo
**When** Jef colle un lien de partage `youtube.com/watch`, `m.youtube.com`, `youtu.be`, `/shorts/` ou `/live/` portant `t=`, `start=` ou `#t=` en secondes ou au format `[Nh][Nm][Ns]`
**Then** `Video::fromShareUrl()` en déduit l'identifiant de la vidéo et le timecode entier en secondes, tous deux modifiables, en ignorant `si=` (FR-22)
**And** un aperçu de la vidéo se cale sur le timecode (UX-DR35)

**Given** un lien qui n'est pas un lien YouTube reconnu
**When** Jef le colle
**Then** le champ affiche « Ce lien n'est pas un lien YouTube reconnu. Collez le lien de partage de la vidéo. » et le reste de la saisie est conservé

**Given** une apparition sans vidéo
**When** Jef l'enregistre ou la publie
**Then** elle est acceptée : la vidéo est facultative (FR-22)

**Given** une apparition enregistrée
**When** Jef ouvre la fiche de son modèle
**Then** elle y figure dans la liste des apparitions ; la liste « Artistes » peut être filtrée par rôle (interprète, musicien), rôles déduits des morceaux et des apparitions
**And** le formulaire garde « Enregistrer le brouillon » et « Publier » / « Dépublier » toujours visibles, et n'envoie jamais la disponibilité de la vidéo (AD-6)

**Given** une apparition, un modèle, un morceau ou un artiste
**When** Jef supprime une apparition, ou tente de supprimer un modèle, un morceau ou un artiste qui a des apparitions
**Then** la suppression de l'apparition laisse une trace (slug, `ModelId`, `SongId`, date) dans la table d'historique commune, et les autres suppressions sont refusées (AD-6, AD-10)

### Story 1.8 : Sourcer une apparition

En tant que Jef,
je veux ajouter, modifier et retirer les sources d'une apparition ligne par ligne,
afin d'étayer chaque attribution.

**Acceptance Criteria:**

**Given** le formulaire d'une apparition
**When** Jef ajoute une ligne de source (libellé, lien facultatif ou référence : interview, documentaire, biographie)
**Then** la source est enregistrée par l'agrégat Appearance, seul propriétaire de ses sources (AD-3), dans l'ordre saisi

**Given** une apparition qui a des sources
**When** Jef retire ou modifie une ligne
**Then** la modification passe par le use case de l'apparition, et l'apparition peut finir avec zéro, une ou plusieurs sources (FR-23)
**And** un lien de source mal formé est refusé avec un message sous le champ (UX-DR31)

### Story 1.9 : Créer à la volée un morceau ou un artiste

En tant que Jef,
je veux créer le morceau, l'interprète ou le musicien qui manque sans quitter le formulaire d'apparition,
afin de saisir une apparition d'un seul tenant.

**Acceptance Criteria:**

**Given** le champ « Morceau » du formulaire d'apparition
**When** Jef tape « Another Brick » et qu'aucun morceau ne correspond
**Then** la saisie prédictive propose « Créer “Another Brick…” », qui demande l'interprète (existant ou à créer à la volée)

**Given** l'option « Créer “…” » validée
**When** Jef confirme dans le champ
**Then** `CreateArtist` puis `CreateSong` sont appelés immédiatement, avant l'enregistrement de l'apparition, et le champ est rempli avec la fiche créée (AD-6)
**And** le même mécanisme vaut pour le champ « Musicien »

**Given** une fiche créée à la volée puis une apparition abandonnée
**When** Jef quitte le formulaire sans enregistrer
**Then** la fiche créée reste en base, sans aucun nettoyage automatique (elle restera invisible du public)

### Story 1.10 : Associer des images aux marques et aux modèles

En tant que Jef,
je veux associer des photos à un modèle ou à une marque, avec leur crédit, leur licence et un texte alternatif facultatif,
afin d'illustrer le catalogue sans enfreindre les droits des photographes.

**Acceptance Criteria:**

**Given** la fiche d'un modèle ou d'une marque
**When** Jef envoie une image avec un crédit, une licence et éventuellement un texte alternatif
**Then** une `Image` (module Media) est créée via VichUploader sur Flysystem (volume local), et son `ImageId` est ajouté à la liste ordonnée de la fiche par le use case de la fiche (AD-3, AD-16)

**Given** une image sans crédit ou sans licence
**When** on interroge `Image::isPublishable()`
**Then** elle renvoie faux, et le back-office le signale à côté de l'image (FR-27)

**Given** une image référencée par une fiche
**When** Jef tente de la supprimer
**Then** la suppression est refusée (AD-6)
**And** Jef peut réordonner les images d'une fiche ; l'image principale est la première image publiable de la liste

### Story 1.11 : Mettre en vedette modèles et morceaux

En tant que Jef,
je veux mettre un modèle ou un morceau en vedette avec un rang, ou l'en retirer,
afin de choisir ce que l'accueil met en avant.

**Acceptance Criteria:**

**Given** la liste des modèles ou des morceaux
**When** Jef utilise l'action « Mettre en vedette » et saisit un rang entier
**Then** `FeatureModel` ou `FeatureSong` pose `featuredRank`, sans borne imposée à l'écriture (AD-6)

**Given** une fiche en vedette
**When** Jef utilise « Retirer de la vedette »
**Then** `UnfeatureModel` ou `UnfeatureSong` efface le rang (FR-26)
**And** les listes du back-office affichent et permettent de trier par rang de vedette

### Story 1.12 : Renommer une fiche sans casser ses liens

En tant que Jef,
je veux renommer une fiche en conservant la trace de son ancien slug,
afin que les liens déjà partagés restent valides.

**Acceptance Criteria:**

**Given** une fiche (marque, modèle, artiste, morceau, apparition)
**When** Jef utilise l'action « Renommer »
**Then** le use case `Rename{Fiche}` change le nom et régénère le slug ; c'est le seul chemin qui modifie un slug (AD-10)

**Given** une fiche qui a un `firstPublishedAt` (ou un artiste ou morceau visible)
**When** elle est renommée
**Then** l'ancien slug est inscrit dans la table d'historique commune vers le nouveau, et les entrées qui pointaient sur l'ancien slug sont réécrites vers le nouveau (jamais de chaîne)
**And** un slug présent dans l'historique compte comme une collision pour toute nouvelle fiche du même type

**Given** une apparition
**When** son modèle ou son morceau est renommé, ou qu'on change son modèle ou son morceau
**Then** son slug ne change pas ; seul `RenameAppearance` le régénère

### Story 1.13 : Disposer d'un jeu de démonstration

En tant que développeur ou agent du front,
je veux charger en une commande un catalogue de démonstration réaliste dans `app_dev`,
afin de construire et tester les pages publiques sans toucher au contenu de Jef.

**Acceptance Criteria:**

**Given** les factories Foundry de `tests/Factory/` pour chaque agrégat, et une story Foundry `DemoStory` qui les assemble
**When** on lance `doctrine:fixtures:load` sur `app_dev`, dont l'unique classe de fixtures (DoctrineFixturesBundle) appelle `DemoStory::load()`
**Then** la base contient des marques, des modèles de plusieurs types, des artistes solo et des groupes, des morceaux et des apparitions couvrant les cas : publiée ou brouillon, avec ou sans vidéo, sourcée ou non, modèle en brouillon sous une marque publiée, image sans crédit, fiche en vedette, slug renommé

**Given** le garde-fou de la story 1.2
**When** on tente de charger ces fixtures sur `app_contenu`
**Then** le chargement est refusé
**And** les tests fonctionnels réutilisent les mêmes factories, chaque test repartant d'une base vide (`ResetDatabase`) sans recharger la démonstration
**And** le README indique la commande de chargement de la démonstration

## Epic 2 : Le visiteur parcourt le catalogue

Le visiteur arrive par un moteur de recherche ou par l'accueil, navigue de modèle en musicien, lit anecdotes et sources ; Jef prévisualise ses brouillons tels que le public les verra. L'écoute elle-même arrive avec l'epic 3 : ici, une apparition jouable affiche son timecode « à partir de m:ss », et une apparition sans vidéo affiche « Écoute bientôt disponible ». Les pages se construisent sur le jeu de démonstration (`app_dev`, story 1.13).

### Story 2.1 : Valider par un spike le montage du layout et du lecteur

En tant que développeur du front,
je veux éprouver le montage d'AD-1 et un lecteur YouTube minimal qui survit à la navigation,
afin de confirmer, ou de corriger, AD-1 et AD-11 avant de construire les pages.

**Acceptance Criteria:**

**Given** un layout avec un unique `<turbo-frame id="content" data-turbo-action="advance">` dans `<main>`, l'en-tête, le pied de page, une zone de lecteur et une zone de toast hors du frame
**When** le visiteur suit des liens entre trois pages de prototype
**Then** seul le frame est remplacé, l'URL avance, et le contrôleur `layout` met à jour `document.title` et les balises de métadonnées depuis la réponse, puis émet `app:page-change` (URL, titre)
**And** aucun autre code n'écoute `turbo:load` ni `turbo:frame-load`

**Given** un lecteur minimal qui crée l'iframe `https://www.youtube-nocookie.com/embed/{id}?enablejsapi=1&origin=…` et la passe à `new YT.Player(iframe)`, chargé au premier clic seulement
**When** la vidéo joue et que le visiteur navigue, utilise Précédent et Suivant, revient sur une page restaurée depuis le cache de Turbo, ou redimensionne la fenêtre autour de 768 px
**Then** la lecture ne s'interrompt jamais et l'iframe n'est jamais déplacée dans le DOM
**And** un test Playwright vérifie chacun de ces cas

**Given** une réponse 404, 410 ou 500 contenant le frame `content`, puis une réponse sans frame et une panne réseau
**When** le visiteur suit un lien vers chacune
**Then** les trois premières s'affichent dans le frame sans couper la lecture, et `layout` intercepte `turbo:frame-missing` et `turbo:fetch-request-error` pour afficher un message explicite, jamais une page blanche

**Given** le hot reload de FrankenPHP actif en local
**When** un template est modifié pendant une lecture
**Then** le comportement observé (lecture conservée ou rechargement complet) est consigné

**Given** la fin du spike
**When** ses conclusions sont rédigées
**Then** elles sont consignées dans le dossier d'architecture ; si un autre montage est retenu, AD-1 et AD-11 sont réécrits par une branche `docs/architecture-…` avant toute autre story du front
**And** le code de prototype est soit promu en layout de base, soit supprimé, sans page de prototype accessible en production

### Story 2.2 : Poser les fondations visuelles et la navigation

En tant que visiteur,
je veux un site lisible et cohérent, avec une navigation identique sur ordinateur et sur mobile,
afin de me repérer dès la première page.

**Acceptance Criteria:**

**Given** `assets/styles/tokens.css` créé en story 1.3
**When** on inspecte les styles publics
**Then** Tailwind 4 (via `symfonycasts/tailwind-bundle`, configuré en CSS par `@theme`) lit ces jetons, aucune couleur n'est codée en dur ailleurs, et aucun mode sombre n'existe (UX-DR1, UX-DR3)
**And** Inter est auto-hébergée en woff2 avec `font-display: swap` et le `preload` de la graisse principale, la pile système en repli (UX-DR2)

**Given** un écran d'au moins 768 px
**When** le visiteur ouvre une page publique
**Then** il voit l'en-tête fixe avec le logo et les entrées « Instruments », « Marques », « Morceaux », « Artistes », « Musiciens », l'entrée active reflétant la section de la page (UX-DR6)

**Given** un écran de moins de 768 px
**When** le visiteur ouvre une page publique
**Then** l'en-tête se réduit au logo et la `tab-bar` fixe en bas offre les cinq onglets icône et libellé, cibles d'au moins 44 px, l'actif en `primary` ; toucher l'onglet actif ramène en haut de sa liste (UX-DR7)

**Given** toute page publique
**When** le visiteur la parcourt au clavier
**Then** le lien d'évitement « Aller au contenu » est le premier élément focalisable, visible au focus seulement, et tout élément interactif porte le `focus-ring` (2 px, décalage 2 px) (UX-DR10, UX-DR11)
**And** le pied de page porte les liens vers les pages de pied qui existent (UX-DR8), et la barre de progression de Turbo signale le chargement entre pages (UX-DR30)

**Given** les composants `button-primary`, `button-secondary` et `input`
**When** ils sont rendus
**Then** ils suivent DESIGN.md (UX-DR11, UX-DR31), le `primary` n'est employé que pour les actions, l'onglet actif, la progression et la ligne en cours (UX-DR5), les seuils `md` = 768 px et `lg` = 1024 px et les largeurs de 1200 px et 680 px sont des jetons (UX-DR4)
**And** les animations n'existent que sous `prefers-reduced-motion: no-preference`, et Playwright avec axe-core vérifie la page de base en CI (NFR-2)

### Story 2.3 : Protéger les pages et gérer les erreurs

En tant que visiteur,
je veux que le site reste sûr et ne me laisse jamais devant une page blanche,
afin de lui faire confiance même quand quelque chose ne va pas.

**Acceptance Criteria:**

**Given** toute réponse HTML publique
**When** on inspecte ses en-têtes
**Then** un seul écouteur pose une CSP avec `script-src 'self'` et nonce, `frame-src https://www.youtube-nocookie.com`, `object-src 'none'`, `frame-ancestors 'none'`, et `Referrer-Policy: strict-origin-when-cross-origin` ; aucun script inline n'existe (AD-22)
**And** un test fonctionnel vérifie chacun de ces en-têtes

**Given** une URL qui ne correspond à rien
**When** le visiteur l'ouvre
**Then** il reçoit une 404 « Cette page n'existe pas », avec des liens vers l'accueil et les cinq listes, rendue dans le frame `content` (NFR-9, UX-DR38)

**Given** une erreur serveur
**When** le visiteur ouvre une page
**Then** il reçoit une 500 « Le site rencontre un problème. Réessayez dans un instant. » avec « Réessayer », dont le template n'interroge pas la base (AD-1)

**Given** une panne réseau pendant une navigation
**When** `layout` reçoit `turbo:fetch-request-error`
**Then** il affiche le message d'erreur temporaire dans le frame, sans couper ce qui est hors du frame
**And** `GET /healthz` répond 200 sans toucher la base (AD-21)

### Story 2.4 : Consulter les pages marque et modèle

En tant que visiteur,
je veux lire la page d'un modèle et celle de sa marque,
afin de découvrir l'instrument et les passages où on l'entend.

**Acceptance Criteria:**

**Given** le port `PublishedCatalog` et ses read models immuables
**When** un contrôleur public lit le catalogue
**Then** il ne reçoit que des read models portant les valeurs dérivées, jamais une entité ; `resolveModel(slug)` et `resolveBrand(slug)` renvoient `Visible`, `Gone` ou `NotFound` ; la page répond en `Cache-Control: private, no-cache` (AD-9)
**And** tous les liens des templates sont produits par `catalog_url(view)` (AD-10)

**Given** un modèle publié sous une marque publiée
**When** le visiteur ouvre `/instruments/{slug}`
**Then** il voit le lien « ← Instruments », l'article, la marque, le type, la période de production, l'image principale, et la liste de ses apparitions visibles (FR-1)
**And** chaque `tracklist-row` montre morceau et interprète, année, musicien et version, chaque nom étant un lien distinct, avec un chevron vers la page apparition et sans colonne Sources (UX-DR18)

**Given** un modèle publié sans apparition visible
**When** le visiteur l'ouvre
**Then** il lit « Aucune apparition pour l'instant » (FR-8, UX-DR38)

**Given** un modèle publié sous une marque en brouillon, ou une apparition publiée sous un modèle en brouillon
**When** le visiteur cherche à les voir
**Then** ils sont invisibles : 404 pour le modèle, absence de la liste pour l'apparition (AD-9)

**Given** une marque publiée
**When** le visiteur ouvre `/marques/{slug}`
**Then** il voit sa présentation et la grille de ses modèles visibles (FR-2)

**Given** le composant Twig d'image unique
**When** il rend une image publiable
**Then** il sert un WebP (LiipImagine), affiche crédit et licence, `alt=""` par défaut ou le texte alternatif renseigné (NFR-2) ; une image non publiable ou absente est remplacée par `photo-placeholder` « Visuel neutre » au même format (FR-27, UX-DR15, AD-16)

**Given** une apparition jouable
**When** elle figure dans une tracklist
**Then** sa ligne affiche son timecode « à partir de m:ss » à l'emplacement du futur bouton d'écoute ; une apparition sans vidéo affiche « Écoute bientôt disponible » (FR-19, AD-13)

### Story 2.5 : Lire la page d'une apparition

En tant que visiteur,
je veux une page propre à chaque apparition, avec son anecdote et ses sources,
afin de comprendre en quoi ce passage fait entendre ce modèle et de vérifier l'attribution.

**Acceptance Criteria:**

**Given** une apparition visible
**When** le visiteur ouvre `/apparitions/{slug}`
**Then** il voit, dans l'ordre d'EXPERIENCE.md : « ← Instruments », le surtitre, la photo du modèle, le titre, l'interprète, le musicien et le modèle en liens, la zone d'écoute, la version et l'enregistrement s'il est renseigné, l'anecdote, les sources ou la mention non sourcée, et l'encart `see-also` (FR-9, UX-DR40)
**And** la zone d'écoute est visible sans défilement sur mobile comme sur ordinateur

**Given** une apparition qui a des sources
**When** le visiteur active l'appel « [n] », nommé « Source n »
**Then** la page défile jusqu'à la source, qui reçoit le focus, et le lien « ↑ » de la source le ramène à l'appel (UX-DR19)

**Given** une apparition sans source
**When** le visiteur la lit
**Then** il voit `unsourced-note` « Attribution de l'auteur, d'après son expérience de musicien. Vous avez une source ? Apportez-la. », sans badge ni couleur (FR-10, UX-DR20)

**Given** l'encart `see-also`
**When** il est rendu
**Then** il montre une ligne par entité liée (modèle, morceau, interprète, musicien) avec miniature de 44 px, titre et métadonnées, chaque ligne étant un lien unique (UX-DR22)

**Given** une apparition qui a été visible (elle a un `firstPublishedAt`) et ne l'est plus
**When** le visiteur ouvre son lien
**Then** il reçoit une 410 `noindex` « Cette apparition n'est plus disponible », avec des liens vers le modèle et le morceau s'ils restent visibles (FR-11, AD-10)
**And** une apparition qui n'a jamais été visible répond en 404

### Story 2.6 : Consulter les pages morceau, interprète et musicien

En tant que visiteur,
je veux passer d'un morceau à son interprète et d'un musicien aux modèles qu'il joue,
afin de suivre le maillage du catalogue dans tous les sens.

**Acceptance Criteria:**

**Given** un morceau qui a au moins une apparition visible
**When** le visiteur ouvre `/morceaux/{slug}`
**Then** il voit d'abord les anecdotes et les modèles associés, puis l'interprète, l'année et l'album, sans genre ; la tracklist montre modèle, musicien et version (FR-3, UX-DR18)

**Given** un artiste qui a le rôle `performer`
**When** le visiteur ouvre `/artistes/{slug}`
**Then** il voit ses morceaux, ses musiciens et les modèles déduits des apparitions de ses morceaux ; la tracklist montre morceau, album et année, musicien et modèle (FR-4, AD-4)

**Given** un artiste qui a le rôle `musician`
**When** le visiteur ouvre `/musiciens/{slug}`
**Then** il voit ses apparitions visibles tous interprètes confondus, la ligne « Joue pour » qui ne le cite jamais lui-même, et les modèles qu'il joue ; la tracklist montre morceau, interprète et année, modèle et version (FR-5, AD-4)

**Given** un morceau ou un artiste sans apparition visible, ou un artiste sans le rôle demandé par l'URL
**When** le visiteur l'ouvre
**Then** il reçoit une 404 (FR-8, AD-4)
**And** un même artiste qui a les deux rôles a deux pages au même slug, `/artistes/{slug}` et `/musiciens/{slug}`

### Story 2.7 : Parcourir les listes et filtrer les instruments

En tant que visiteur,
je veux parcourir les listes du catalogue et filtrer les instruments par type,
afin de trouver un modèle ou un artiste sans connaître son nom.

**Acceptance Criteria:**

**Given** les listes `/instruments`, `/marques`, `/morceaux`, `/artistes` et `/musiciens`
**When** le visiteur les ouvre
**Then** elles ne montrent que les fiches visibles, triées par ordre alphabétique avec la collation française insensible aux accents (FR-6)
**And** la grille compte 5 ou 6 colonnes sur ordinateur, 3 sur tablette et 2 sur mobile (UX-DR4)

**Given** les cartes
**When** elles sont rendues
**Then** un modèle s'affiche en `card-model` (photo 3:4, nom, marque et type ; toute la carte est un lien ; ombre et translation au survol sur ordinateur seulement) ; un morceau, un artiste, un musicien et une marque sans visuel s'affichent en `card-typographic`, dont l'aplat est calculé de façon stable à partir de l'UUID par une seule fonction Twig (UX-DR13, UX-DR14)

**Given** la liste des instruments
**When** le visiteur choisit une puce `chip-filter`
**Then** l'URL devient `/instruments?type=basse`, le compteur sous le titre indique « 5 basses », et « Tous » réinitialise le filtre en une action ; sur mobile, la rangée défile avec « Tous » en premier et la puce active juste après (FR-6, UX-DR17)
**And** un type sans modèle affiche « Aucun instrument de ce type pour l'instant » et « Voir tous les instruments » (UX-DR38)

**Given** une page de détail ouverte depuis une liste filtrée
**When** le visiteur suit le lien « ← {Liste} »
**Then** le contrôleur `back-link` rouvre la liste avec son dernier filtre, lu dans `sessionStorage` (UX-DR9)
**And** aucune liste n'a de défilement infini (UX-DR42)

### Story 2.8 : Découvrir le projet depuis l'accueil

En tant que visiteur qui arrive sur le site,
je veux comprendre le projet et voir tout de suite des modèles et des morceaux choisis,
afin d'avoir envie d'explorer.

**Acceptance Criteria:**

**Given** des modèles et des morceaux en vedette
**When** le visiteur ouvre `/`
**Then** il voit la présentation du projet, le carrousel des modèles en vedette, une sélection de morceaux en vedette et la liste des marques (FR-7)
**And** chaque sélection montre au plus 10 fiches visibles triées par `featuredRank` (AD-6)

**Given** le carrousel
**When** le visiteur l'utilise
**Then** il défile seulement à la main, par les flèches, le balayage ou le clavier, avec `carousel-dots` ; le bouton principal ouvre le modèle affiché ; la présentation est à côté sur ordinateur et au-dessus sur mobile (UX-DR16)
**And** sur mobile, les rangées horizontales montrent 2,5 cartes (UX-DR4)

**Given** la CI
**When** une PR est ouverte
**Then** Lighthouse CI mesure sur mobile l'accueil, une page modèle et une page apparition, et bloque sous 90 dans l'une des quatre catégories (NFR-4)

### Story 2.9 : Garder valides les anciens liens

En tant que visiteur qui suit un lien ancien,
je veux arriver sur la bonne page même si la fiche a été renommée,
afin que les liens partagés ne se cassent pas.

**Acceptance Criteria:**

**Given** une fiche renommée dont l'ancien slug est dans la table d'historique (story 1.12)
**When** le visiteur ouvre l'ancienne URL
**Then** il est redirigé en 301 vers l'URL actuelle, en une seule redirection (NFR-5, AD-10)

**Given** une apparition supprimée qui a été visible
**When** le visiteur ouvre son URL
**Then** il reçoit la 410 de la story 2.5, sans redirection

**Given** un ancien slug dont la fiche n'est plus visible
**When** le visiteur l'ouvre
**Then** la redirection mène à la réponse que donne l'URL actuelle (410 ou 404)
**And** `WebTestCase` vérifie les codes 200, 301, 404 et 410 pour chaque type de fiche

### Story 2.10 : Être bien référencé et bien partagé

En tant que visiteur qui cherche un modèle ou reçoit un lien,
je veux trouver la page dans un moteur de recherche et un aperçu de lien parlant,
afin de savoir où je vais avant de cliquer.

**Acceptance Criteria:**

**Given** chaque contrôleur public
**When** il rend une page
**Then** il fournit un `PageMeta` (titre, description, canonique, image Open Graph, type, indexation) construit par un service unique et rendu par un seul bloc du layout, repris dans la réponse du frame (AD-18, NFR-1)
**And** chaque page est indexable sans JavaScript

**Given** le lien d'une apparition collé dans une messagerie
**When** l'aperçu est généré
**Then** il montre le modèle, le titre du morceau et l'interprète, avec le visuel par défaut en v1 (FR-16, AD-18)
**And** les autres pages publiques produisent aussi un aperçu

**Given** `/sitemap.xml` et `/robots.txt`
**When** un moteur les lit
**Then** le plan du site liste les URL visibles depuis `PublishedCatalog`, et `robots.txt` exclut `/apercu`, `/admin` et `/_signal`
**And** `noindex` s'applique sous `/apercu`, sous `/admin` et aux réponses 410

### Story 2.11 : Prévisualiser un brouillon

En tant que Jef,
je veux voir un brouillon exactement comme les visiteurs le verront une fois publié,
afin de le relire avant de le publier.

**Acceptance Criteria:**

**Given** une marque, un modèle ou une apparition en brouillon
**When** Jef clique sur « Prévisualiser » dans le back-office
**Then** la page s'ouvre sous `/apercu/…` avec les mêmes templates que la page publique, alimentés par `PreviewCatalog`, qui traite la fiche prévisualisée comme visible (FR-24, AD-9)
**And** un `preview-banner` fixé en haut indique « Prévisualisation — brouillon, invisible pour les visiteurs » (UX-DR33)

**Given** un visiteur non authentifié
**When** il ouvre une URL sous `/apercu`
**Then** il est renvoyé vers la connexion (AD-7)
**And** les pages de prévisualisation sont `noindex` et absentes du plan du site

### Story 2.12 : Lire les pages de pied

En tant que visiteur,
je veux savoir qui fait le site et d'où viennent les photos,
afin de faire confiance au contenu.

**Acceptance Criteria:**

**Given** le pied de page
**When** le visiteur ouvre `/a-propos`
**Then** il lit la présentation du projet et de son auteur, et trouve le lien vers le code source

**Given** des fiches visibles qui ont des images publiables
**When** le visiteur ouvre `/credits-photos`
**Then** il voit, via `PublishedCatalog`, chaque image publiable avec son crédit, sa licence et un lien vers la fiche (FR-27, AD-16)
**And** une image non publiable n'y figure jamais

**Given** les textes de ces pages
**When** on les relit
**Then** ils suivent la voix de l'interface (vouvoiement, phrases courtes, ni point d'exclamation ni emoji, titres d'œuvres en italique dans le texte courant) et vivent dans `messages.fr.yaml` (UX-DR41)
**And** le lien « vie privée » du pied de page arrive avec la page `/vie-privee` (epic 5)

## Epic 3 : Le visiteur écoute le passage et le partage

Le visiteur lance l'écoute au timecode depuis la page apparition ou une tracklist. Le lecteur continue pendant qu'il navigue, sur ordinateur (`player-bar`) comme sur mobile (vignette et panneau). Il partage le lien de l'apparition, et un toast le lui confirme. L'epic s'appuie sur le montage validé par le spike (story 2.1).

### Story 3.1 : Écouter un passage depuis la page apparition

En tant que visiteur sur ordinateur,
je veux lancer l'écoute d'une apparition et entendre le passage à partir du bon moment,
afin d'entendre le son du modèle dont parle l'anecdote.

**Acceptance Criteria:**

**Given** le contrat `assets/controllers/player-contract.js`
**When** on l'inspecte
**Then** il type en JSDoc les commandes `player:play` (`appearanceId`, `youtubeId`, `start`, `template`), `player:pause`, `player:close`, `toast:show` et l'état `player:state` (`idle`, `loading`, `playing`, `paused`, `error`), importés par l'émetteur comme par le destinataire (AD-11)
**And** le contrôleur `player`, monté une fois dans le layout après `<main>` et hors du frame, est le seul code qui référence `YT`

**Given** une apparition jouable
**When** le visiteur clique sur son `button-listen` (rond `primary` de 44 px, nommé « Écouter *{morceau}* sur {modèle}, à partir de m:ss »)
**Then** `play-button` émet `player:play` depuis le gestionnaire du clic, `player` charge l'API IFrame à cette première commande seulement, crée l'iframe `youtube-nocookie.com` avec `enablejsapi=1&origin=…`, et la lecture démarre au timecode (FR-12, NFR-4, UX-DR12)

**Given** une lecture en cours sur un écran d'au moins 768 px
**When** le visiteur regarde le bas de l'écran
**Then** `player-bar` montre, de gauche à droite, la fenêtre vidéo de 356 × 200 px sur fond noir, la miniature et le nom du modèle, le titre du morceau et l'interprète en liens, la progression avec le temps écoulé et la durée totale, lecture et pause, et la fermeture ; la barre n'est ni réductible ni masquable (FR-14, UX-DR23, AD-5, AD-12)
**And** `player` pose `--player-reserved-height` sur `<html>`, si bien qu'aucun contenu n'est caché sous la barre

**Given** une lecture en cours
**When** le visiteur utilise lecture et pause, ou la fermeture
**Then** le bouton reflète l'état et la progression avance en temps réel ; fermer arrête la lecture et masque le lecteur, sans retirer l'iframe du DOM pendant un changement d'état (FR-14, AD-12)
**And** `player` reflète son état sur `<html>` (`data-player-status`, `data-player-appearance`) et émet `player:state`

**Given** un lien d'apparition ouvert directement, partagé ou restauré par Turbo
**When** la page s'affiche
**Then** aucune lecture ne démarre sans un geste du visiteur (FR-13, UX-DR42)
**And** un test Playwright vérifie l'absence de lecture automatique à l'ouverture d'un lien partagé

### Story 3.2 : Écouter depuis toute tracklist

En tant que visiteur,
je veux lancer l'écoute depuis n'importe quelle liste d'apparitions,
afin d'enchaîner les passages sans ouvrir chaque page.

**Acceptance Criteria:**

**Given** une `tracklist-row` d'une apparition jouable sur une page modèle, morceau, interprète ou musicien
**When** le visiteur clique sur son bouton d'écoute
**Then** l'écoute démarre au timecode, et le `<template data-player-meta>` frère du bouton fournit au lecteur le titre, l'interprète, la miniature et l'URL du modèle, et l'URL canonique de l'apparition (FR-12, AD-11)
**And** le bouton remplace le timecode affiché par l'epic 2, et une apparition sans vidéo garde « Écoute bientôt disponible »

**Given** une écoute en cours
**When** le visiteur lance une autre apparition
**Then** la nouvelle écoute remplace celle en cours (FR-12)

**Given** l'apparition en cours affichée dans une liste
**When** la page est rendue ou restaurée
**Then** sa ligne passe en `surface-sunken` avec le titre en `primary`, son bouton montre les trois barres « en cours » (figées sous `prefers-reduced-motion`) et devient pause et reprise (UX-DR12, UX-DR18)
**And** le bouton lit l'état dans `connect()` depuis les attributs de `<html>`, et retire son état « en cours » avant `turbo:before-cache` (AD-11)

### Story 3.3 : Garder le lecteur pendant la navigation

En tant que visiteur qui écoute,
je veux continuer à naviguer sans que le son s'arrête,
afin d'explorer le catalogue en écoutant.

**Acceptance Criteria:**

**Given** une lecture en cours
**When** le visiteur suit un lien du contenu, de l'en-tête, de la `tab-bar`, du pied de page ou du lecteur
**Then** seul le frame `content` change et la lecture continue ; tout lien rendu hors du frame porte `data-turbo-frame="content"` (FR-14, AD-11)

**Given** les liens du lecteur vers le modèle, le morceau et l'interprète
**When** le visiteur en suit un
**Then** la page correspondante s'ouvre dans le frame, et l'entrée active de la navigation est recalculée à `app:page-change`

**Given** une lecture en cours
**When** le visiteur utilise Précédent et Suivant, revient sur une page restaurée depuis le cache, ou tombe sur une 404 ou une 410
**Then** la lecture continue et les boutons d'écoute affichés reflètent l'état courant
**And** des tests Playwright couvrent la navigation, Précédent et Suivant, la restauration depuis le cache et la panne réseau d'une visite

### Story 3.4 : Écouter sur mobile

En tant que visiteur sur téléphone,
je veux un lecteur qui laisse la page lisible et que je peux déplier,
afin d'écouter en lisant, puis de regarder la vidéo en grand si je le souhaite.

**Acceptance Criteria:**

**Given** une lecture en cours sur un écran de moins de 768 px
**When** le visiteur regarde l'écran
**Then** il voit, de bas en haut, la `tab-bar`, une mini-barre (titre, miniature du modèle, lecture et pause, fermeture, fine progression) et une vignette vidéo flottante de 200 × 200 px ; l'espace réservé couvre la `tab-bar` et la mini-barre (UX-DR24, AD-12)

**Given** le lecteur réduit
**When** le visiteur touche la mini-barre
**Then** un panneau plein écran se déplie : vidéo en 16:9 sur toute la largeur (200 × 200 px si l'écran fait moins de 356 px), titre, interprète, progression, contrôles, modèle avec sa photo
**And** un balayage vers le bas, le bouton « Réduire » ou Échap le réduisent ; l'ouverture n'est pas animée sous `prefers-reduced-motion`

**Given** une lecture en cours
**When** l'écran franchit le seuil de 768 px, dans un sens ou dans l'autre, ou que le panneau se déplie
**Then** l'iframe est seulement redimensionnée en CSS, jamais déplacée dans le DOM, et la lecture continue ; la zone vidéo ne descend jamais sous 200 × 200 px et n'est jamais masquée ni recouverte (AD-12, NFR-3)
**And** un test Playwright vérifie le redimensionnement sans rechargement

### Story 3.5 : Utiliser le lecteur au clavier et avec un lecteur d'écran

En tant que visiteur qui navigue au clavier ou avec un lecteur d'écran,
je veux piloter le lecteur et savoir ce qu'il joue,
afin d'écouter comme tout le monde.

**Acceptance Criteria:**

**Given** le lecteur ouvert
**When** une technologie d'assistance le parcourt
**Then** il est une `region` nommée « Lecteur », son bouton se nomme « Lire » ou « Mettre en pause », sa progression est exposée en valeur et en texte (« 1:04 sur 4:20 »), et le `title` de l'iframe est réécrit à chaque écoute (« Vidéo : *{morceau}*, {interprète} ») (UX-DR25)

**Given** le focus dans le lecteur
**When** le visiteur presse Espace
**Then** la lecture se met en pause ou reprend
**And** pendant le chargement, le bouton affiche un indicateur de chargement

**Given** le lecteur ouvert
**When** le visiteur parcourt la page au clavier
**Then** le lien d'évitement « Aller au lecteur » apparaît au focus, et le lecteur vient après le contenu principal dans l'ordre du focus (UX-DR10, UX-DR25)
**And** axe-core ne relève aucune erreur sur une page avec le lecteur ouvert

### Story 3.6 : Comprendre un échec de chargement

En tant que visiteur,
je veux un message clair quand la vidéo ne se charge pas,
afin de ne pas rester devant un lecteur muet.

**Acceptance Criteria:**

**Given** une écoute lancée
**When** l'API YouTube signale une erreur de chargement
**Then** `player` passe en état `error`, et `unavailable-visual` (aplat `surface-sunken` au format de la fenêtre, icône de note barrée) couvre l'iframe arrêtée avec « Contenu non disponible, une mise à jour est en cours » (FR-14, FR-19, UX-DR26, AD-12)
**And** le reste du lecteur et la page restent utilisables, et le visiteur peut fermer le lecteur ou lancer une autre écoute

**Given** l'état `error`
**When** `player` le constate
**Then** il émet `player:state` avec `status: error` et l'`appearanceId`, point d'accroche du signal d'échec de l'epic 4

### Story 3.7 : Partager une apparition

En tant que visiteur,
je veux copier ou partager le lien d'une apparition en un geste,
afin de faire entendre le passage à quelqu'un.

**Acceptance Criteria:**

**Given** le bouton « Partager » de la page apparition ou du lecteur
**When** le visiteur l'utilise sur un appareil qui offre le partage natif
**Then** la feuille de partage native s'ouvre avec l'URL canonique de l'apparition (FR-15, UX-DR29)

**Given** un appareil sans partage natif
**When** le visiteur clique sur « Partager »
**Then** le lien est copié et le toast « Lien copié » s'affiche (FR-15)
**And** le lien partagé porte `?via=partage`, ajouté par `share-button` au moment du partage, jamais écrit dans le HTML (AD-15)

**Given** le contrôleur `toast` et sa région `aria-live="polite"` dans le layout
**When** une commande `toast:show` arrive
**Then** un bandeau sombre s'affiche en bas pendant 4 s, au-dessus du lecteur sans le chevaucher, un seul à la fois (UX-DR28, AD-12)

**Given** le bouton « Partager » du lecteur
**When** le visiteur l'utilise depuis une autre page que l'apparition
**Then** il partage l'URL canonique de l'apparition en cours, pas celle de la page affichée (AD-11)

## Epic 4 : Une vidéo disparue ne casse rien

Le serveur établit seul la disponibilité des vidéos : par une vérification quotidienne, et quand le lecteur d'un visiteur échoue. Jef est prévenu par mail et sur le tableau de bord. La page reste lisible pendant ce temps, et « Remplacer le lien » rétablit l'écoute sans recréer l'apparition. En local, les mails sont capturés par Mailpit ; le fournisseur de production se choisit à l'epic 6.

### Story 4.1 : Afficher une apparition dont la vidéo est indisponible

En tant que visiteur,
je veux qu'une apparition dont la vidéo a disparu reste lisible et me dise ce qui se passe,
afin de lire l'anecdote même quand l'écoute n'est pas possible.

**Acceptance Criteria:**

**Given** l'objet-valeur `Video` d'une apparition
**When** on inspecte sa disponibilité
**Then** elle vaut `unchecked`, `available` ou `unavailable`, avec `lastSuccessfulCheckAt` et la date du constat, et elle n'est écrite que par le handler de `RecordVideoAvailability(appearanceId, youtubeId, result, checkedAt)` (AD-13)
**And** ce handler ignore un résultat dont le `youtubeId` diffère du `youtubeId` courant, Appearance porte un verrou optimiste (colonne `version`), et les handlers du worker rejouent une fois en cas de conflit

**Given** la valeur dérivée `listening` des read models
**When** elle est calculée
**Then** elle vaut `playable` (vidéo `unchecked` ou `available`), `no_video` ou `unavailable`, et c'est la seule valeur que consultent la page, la tracklist et le lecteur (AD-13)

**Given** une apparition visible dont la vidéo est `unavailable`
**When** le visiteur ouvre sa page
**Then** l'apparition reste publiée et lisible, et `unavailable-visual` remplace la zone d'écoute avec « Contenu non disponible, une mise à jour est en cours » (FR-19, UX-DR26)
**And** dans une tracklist, le libellé court « Contenu non disponible » remplace le bouton d'écoute (UX-DR18)

### Story 4.2 : Vérifier chaque jour la disponibilité des vidéos

En tant que Jef,
je veux que le site contrôle chaque jour toutes les vidéos,
afin de savoir qu'une vidéo a disparu sans attendre qu'un visiteur s'en plaigne.

**Acceptance Criteria:**

**Given** le port `VideoChecker` et son implémentation sur la YouTube Data API v3
**When** `CheckVideoAvailability` s'exécute
**Then** il interroge `videos.list` (`status`, `contentDetails`) par lots de 50, et envoie `RecordVideoAvailability` pour chaque vidéo contrôlée (FR-17, AD-13)
**And** la clé d'API est lue dans une variable d'environnement, jamais versionnée (NFR-7)

**Given** la réponse de l'API
**When** une vidéo en est absente, ou que `privacyStatus` vaut `private`, ou `embeddable` vaut faux, ou `uploadStatus` vaut `rejected`, `deleted` ou `failed`
**Then** elle est enregistrée `unavailable` ; dans tous les autres cas, elle est enregistrée `available`, et `regionRestriction` ne change jamais le résultat
**And** des tests unitaires couvrent chacune de ces règles sur un `VideoChecker` en mémoire

**Given** une erreur technique (quota, clé, réseau, réponse illisible)
**When** le contrôle échoue
**Then** l'erreur est journalisée et aucune disponibilité n'est écrite

**Given** Symfony Scheduler
**When** le worker tourne (en local, un service `worker` qui consomme `async` et `scheduler_default`)
**Then** le contrôle s'exécute une fois par jour, et le planning `stateful` rattrape une exécution manquée pendant un redémarrage

**Given** une vidéo qui passe à `unavailable`, depuis `unchecked` comme depuis `available`
**When** `RecordVideoAvailability` l'enregistre
**Then** l'agrégat émet `VideoBecameUnavailable`, transmis par `event.bus` au transport `async` (AD-14)

### Story 4.3 : Signaler l'échec du lecteur au serveur

En tant que Jef,
je veux que l'échec de lecture vécu par un visiteur déclenche un contrôle immédiat,
afin d'apprendre la disparition d'une vidéo le jour même.

**Acceptance Criteria:**

**Given** le lecteur qui passe en état `error` (story 3.6)
**When** `player` émet `player:state` avec `status: error`
**Then** il envoie `POST /_signal/lecture` avec le seul `appearanceId` en corps form-encoded (AD-13, AD-17)

**Given** la route `POST /_signal/lecture`
**When** elle reçoit une requête
**Then** elle répond 204 sans corps dans tous les cas, n'accepte qu'un `appearanceId` validé comme UUID et sans aucun texte, et est limitée par IP
**And** pour une apparition qui a une vidéo, elle envoie `CheckVideoAvailability(youtubeId)` sur le transport asynchrone, au plus une fois toutes les 10 minutes par `youtubeId`

**Given** le signal reçu
**When** le contrôle conclut que la vidéo est disponible
**Then** rien ne change pour le public : un échec du lecteur seul ne rend jamais une vidéo indisponible (AD-13)
**And** `robots.txt` exclut `/_signal`, et des tests fonctionnels couvrent le 204, la validation et la limite de fréquence

### Story 4.4 : Prévenir Jef d'une vidéo indisponible

En tant que Jef,
je veux être prévenu par mail et retrouver l'alerte dans le back-office,
afin de remplacer la vidéo rapidement.

**Acceptance Criteria:**

**Given** l'événement `VideoBecameUnavailable`
**When** son handler d'Infrastructure le traite
**Then** un mail part vers l'adresse de Jef, avec le morceau, le modèle et le lien vers le formulaire de l'apparition (FR-18, AD-14)
**And** le handler est idempotent sur l'identifiant de l'événement : un rejeu n'envoie pas un second mail
**And** en local, le mail apparaît dans Mailpit (service `mailer` de `compose.override.yaml`, interface sur le port 8025), absent du Compose de production

**Given** le tableau de bord du back-office
**When** Jef l'ouvre
**Then** il voit une `admin-alert` par vidéo `unavailable` d'une apparition visible : « Vidéo indisponible depuis le {date} : *{morceau}* — {modèle}. Remplacer le lien. » (UX-DR34, UX-DR37)
**And** ces alertes sont des requêtes sur l'état courant, jamais des enregistrements stockés (AD-13)

**Given** le formulaire d'une apparition dont la vidéo est indisponible
**When** Jef l'ouvre
**Then** la même alerte s'affiche en tête du formulaire

**Given** aucune vérification réussie depuis plus de 48 h
**When** la tâche planifiée constate le passage de « vérification en panne » de faux à vrai
**Then** elle émet une seule fois `AvailabilityCheckBroke`, qui envoie un mail, puis `AvailabilityCheckRecovered` au retour à la normale
**And** le tableau de bord affiche l'alerte « vérification en panne » tant qu'elle dure

**Given** un mail qui ne peut partir
**When** le transport `async` échoue
**Then** il fait 3 tentatives, puis le message passe au transport `failed`, sans perte de l'alerte du tableau de bord

### Story 4.5 : Remplacer la vidéo d'une apparition

En tant que Jef,
je veux coller un nouveau lien YouTube sur une apparition existante,
afin de rétablir l'écoute sans recréer l'apparition ni casser son lien.

**Acceptance Criteria:**

**Given** une `admin-alert` de vidéo indisponible
**When** Jef clique sur « Remplacer le lien »
**Then** le formulaire de l'apparition s'ouvre, avec une ancre sur le champ vidéo (UX-DR34, AD-13)

**Given** le champ vidéo
**When** Jef colle un nouveau lien et enregistre
**Then** le use case de l'apparition change le `youtubeId`, ce qui remet la disponibilité à `unchecked` ; l'apparition garde son slug et son URL (FR-25, AD-10)
**And** l'écoute redevient possible pour le public dès l'enregistrement, et l'alerte disparaît du tableau de bord

**Given** une modification du seul timecode ou d'un autre champ
**When** Jef enregistre
**Then** la disponibilité est conservée (AD-13)

**Given** un contrôle de l'ancienne vidéo encore en file d'attente
**When** il revient après le remplacement
**Then** `RecordVideoAvailability` l'ignore, parce que le `youtubeId` ne correspond plus

## Epic 5 : Les visiteurs apportent des précisions, et Jef mesure les partages

Le visiteur signale une correction ou une source depuis une apparition, sans CAPTCHA et sans couper l'écoute ; Jef reçoit, lit et supprime les signalements, purgés après la durée de conservation, et la page `/vie-privee` dit tout cela. Umami auto-hébergé mesure les pages vues, les partages et les visites arrivées par un lien partagé, sans cookie, et le tableau de bord en donne les chiffres.

### Story 5.1 : Apporter une précision sur une apparition

En tant que visiteur qui connaît le sujet,
je veux signaler une correction ou une source depuis l'apparition,
afin d'améliorer l'attribution sans devoir écrire un mail.

**Acceptance Criteria:**

**Given** la page d'une apparition
**When** le visiteur la lit sous les sources ou sous `unsourced-note`
**Then** il trouve `link-report`, le lien texte souligné « Apporter une précision », jamais un bouton (UX-DR20, UX-DR21)

**Given** le contrôleur `modal`, unique
**When** le visiteur active ce lien
**Then** la modale s'ouvre dans le frame `content`, centrée sur ordinateur et en feuille montant du bas sur mobile, sans `showModal()` ; son voile `scrim` s'arrête à `--player-reserved-height` ; le focus va au premier champ, Échap ferme, le focus revient au déclencheur, et `inert` n'est posé que sur le frame (UX-DR27, AD-12)
**And** une lecture en cours continue, la vidéo n'est jamais recouverte, et jamais deux modales ne s'empilent ; un test Playwright le vérifie

**Given** la modale ouverte
**When** le visiteur la lit
**Then** elle affiche l'apparition en tête, non modifiable, un message obligatoire, une adresse mail facultative, et la mention de la finalité et de la durée de conservation, lue dans le paramètre unique de conservation (UX-DR39, AD-17)

**Given** le formulaire en Live Component, sans session sur les pages publiques
**When** le visiteur envoie
**Then** le serveur vérifie le délai minimal de remplissage par un horodatage signé, les longueurs et le format, le champ piège invisible et un RateLimiter par IP, sans CAPTCHA (FR-28, NFR-7, AD-17)
**And** le texte est stocké brut et toujours affiché échappé, jamais avec `|raw`

**Given** l'envoi
**When** il est en cours, réussit, échoue ou dépasse la limite
**Then** le bouton affiche « Envoi… » désactivé ; un succès ferme la modale et affiche le toast « Merci. Votre précision a bien été envoyée. » ; un échec s'affiche dans la modale en conservant le texte ; la limite affiche « Vous avez envoyé plusieurs précisions à la suite. Réessayez dans quelques minutes. » (UX-DR39)

### Story 5.2 : Recevoir et traiter les signalements

En tant que Jef,
je veux être prévenu des signalements et les traiter dans le back-office,
afin de corriger le catalogue et de répondre aux contributeurs.

**Acceptance Criteria:**

**Given** un signalement enregistré
**When** l'événement `ReportSubmitted` est traité par son handler d'Infrastructure
**Then** un mail part vers Jef, avec l'apparition concernée et un lien vers le signalement, une seule fois même si l'événement est rejoué (FR-28, AD-14)

**Given** le back-office
**When** Jef ouvre la liste des signalements
**Then** il voit chaque signalement avec son texte échappé, l'adresse mail si elle a été donnée, la date et un lien vers l'apparition concernée (UX-DR37)
**And** ouvrir un signalement pose `readAt`, et le tableau de bord affiche le nombre de signalements dont `readAt` est nul (AD-13)

**Given** un signalement
**When** Jef le supprime, de lui-même ou à la demande de son auteur
**Then** `DeleteReport` le supprime définitivement (NFR-8, AD-17)

### Story 5.3 : Purger les signalements et informer sur la vie privée

En tant que visiteur,
je veux savoir ce que le site garde de moi et pour combien de temps,
afin de contribuer en confiance.

**Acceptance Criteria:**

**Given** le paramètre unique de durée de conservation des signalements, fixé à 12 mois (hypothèse à confirmer avant le lancement)
**When** la tâche planifiée de purge s'exécute chaque jour
**Then** elle supprime les signalements plus anciens que cette durée (NFR-8, AD-17)

**Given** le pied de page
**When** le visiteur ouvre `/vie-privee`
**Then** il lit : l'absence de cookie non essentiel et donc de bandeau, la mesure d'audience sans cookie, l'hôte YouTube nocookie du lecteur, la finalité et la durée de conservation des signalements (lue dans le même paramètre), la conservation résiduelle dans les sauvegardes (6 mois au plus), le fournisseur de mail comme sous-traitant, la rétention des journaux, et l'adresse de contact pour exercer ses droits (NFR-8, AD-17)
**And** le lien « vie privée » rejoint le pied de page (UX-DR8)

### Story 5.4 : Mesurer l'audience sans cookie

En tant que Jef,
je veux compter les pages vues, les partages et les visites arrivées par un lien partagé, sans cookie,
afin de savoir si le site circule, sans suivre personne.

**Acceptance Criteria:**

**Given** Umami auto-hébergé (version 3.5 ou ultérieure épinglée)
**When** l'environnement local démarre
**Then** un service `umami` tourne avec sa base `umami` dans le même PostgreSQL, et le script est chargé avec `data-domains` et sans page vue automatique (option vérifiée sur la version épinglée) (FR-29, AD-15)

**Given** le module JS `analytics`, seul à appeler Umami
**When** `layout` émet `app:page-change`
**Then** `analytics.pageview()` envoie une page vue, une seule par navigation ; rien n'est envoyé sous `/apercu`, sous `/admin`, ni tant que le drapeau `localStorage` `umami.disabled`, posé à la connexion au back-office, est présent

**Given** une visite arrivée par un lien portant `?via=partage`
**When** `analytics` traite la page vue
**Then** il l'envoie avec la provenance « partage », puis retire le marqueur par `history.replaceState(history.state, '', url)` en conservant l'état de Turbo ; aucun autre code n'appelle `history.pushState` ni `history.replaceState` (AD-15)
**And** l'URL canonique et le plan du site ne portent jamais ce marqueur

**Given** un partage par `share-button`
**When** le lien est copié ou partagé
**Then** `analytics.track('Partage')` est envoyé
**And** aucun cookie n'est posé et aucune donnée personnelle n'est collectée (NFR-8, AD-17)

### Story 5.5 : Lire l'audience sur le tableau de bord

En tant que Jef,
je veux voir les chiffres clés et les alertes en ouvrant le back-office,
afin de savoir d'un coup d'œil ce qui circule et ce qui demande mon attention.

**Acceptance Criteria:**

**Given** le port `AudienceStatistics`, implémenté sur l'API d'Umami avec une clé d'API et un cache court
**When** Jef ouvre le tableau de bord
**Then** il voit les chiffres clés : pages vues, partages, visites arrivées par un partage (FR-29, UX-DR37, AD-15)
**And** un test d'intégration fige les chemins et les filtres de l'API sur la version épinglée

**Given** Umami injoignable
**When** Jef ouvre le tableau de bord
**Then** les chiffres affichent un message d'indisponibilité, et le reste du tableau de bord fonctionne

**Given** moins de 5 modèles en vedette visibles
**When** Jef ouvre le tableau de bord
**Then** une alerte le signale, calculée sur l'état courant comme les autres (AD-13)
**And** l'interface d'Umami n'est accessible que derrière sa propre authentification

## Epic 6 : Le site est en ligne et le contenu est à l'abri

Jef choisit son hébergeur, puis le site part en production sur un VPS sous Docker Compose : image publiée sur GHCR, proxy Caddy, déploiement par SSH, sauvegardes chiffrées hors du VPS dont la restauration est testée, supervision. Le contenu saisi en local (`app_contenu` et ses images) est transféré et vérifié avant l'ouverture au public.

### Story 6.1 : Choisir l'hébergeur et les services externes

En tant que Jef,
je veux trancher l'hébergeur, le domaine, le fournisseur de mail et le stockage des sauvegardes sur des critères écrits,
afin de lancer le site sur une base que je comprends et que je peux changer.

**Acceptance Criteria:**

**Given** les candidats Hetzner, OVH et Scaleway
**When** le comparatif est fait
**Then** il compare, pour un VPS qui fait tourner le Compose de production, le prix mensuel, la localisation des données dans l'Union européenne, les performances mesurées (CPU, disque, réseau) et la facilité de provisionnement, et il conclut sur un choix (Deferred)

**Given** les autres décisions différées
**When** elles sont prises
**Then** le nom de domaine, le fournisseur de mail transactionnel gratuit et le stockage objet des sauvegardes (Backblaze B2 ou Cloudflare R2) sont choisis
**And** les décisions sont consignées dans le dossier d'architecture, et aucune n'introduit de service managé propre à l'hébergeur (AD-19)

### Story 6.2 : Publier l'image de production

En tant que Jef,
je veux une image de production construite et publiée automatiquement,
afin de déployer exactement ce que la CI a vérifié.

**Acceptance Criteria:**

**Given** un merge sur `main`, ou l'échéance hebdomadaire sans merge
**When** GitHub Actions s'exécute
**Then** il construit une image unique (FrankenPHP et l'application), étiquetée par le SHA du commit, et la publie sur GHCR (AD-19, AD-21)

**Given** l'image de production
**When** elle démarre
**Then** le mode worker de FrankenPHP est actif, Mercure et le hot reload sont désactivés, et l'entrypoint ne lance aucune migration
**And** les services à état implémentent `ResetInterface`, et un test vérifie qu'aucun état propre à une requête ne fuit vers la suivante

### Story 6.3 : Préparer le serveur

En tant que Jef,
je veux un VPS préparé par un script versionné et fermé par défaut,
afin de pouvoir le reconstruire à l'identique et de ne rien exposer d'inutile.

**Acceptance Criteria:**

**Given** un VPS neuf chez l'hébergeur choisi
**When** Jef lance le script versionné (`ops/provision.sh` ou cloud-init)
**Then** SSH n'accepte que les clés, le pare-feu n'ouvre que les ports 22, 80 et 443, `unattended-upgrades` est actif, et Docker avec Compose est installé (AD-21)

**Given** les secrets de production (clé YouTube, accès au Mailer, jeton d'Umami, accès au stockage de sauvegarde, mot de passe restic, `APP_SECRET`)
**When** ils sont posés sur le VPS
**Then** ils vivent dans un fichier non versionné, lu en variables d'environnement, dont une copie est conservée dans le gestionnaire de mots de passe de Jef (AD-19, NFR-7)

**Given** le domaine
**When** ses enregistrements DNS sont créés
**Then** il pointe vers le VPS, avec un sous-domaine pour Umami, et porte SPF, DKIM et DMARC du fournisseur de mail (AD-21)
**And** le README d'exploitation décrit la préparation du serveur, sans aucune valeur secrète

### Story 6.4 : Faire tourner le Compose de production

En tant que visiteur,
je veux un site servi en HTTPS, qui affiche un message clair pendant une maintenance,
afin de le consulter en sécurité et sans tomber sur une erreur brute.

**Acceptance Criteria:**

**Given** `compose.prod.yaml`, qui référence l'image GHCR par `image:` et ne construit rien
**When** il est lancé sur le VPS
**Then** il démarre `proxy` (Caddy officiel, seul à publier 80 et 443), `app`, `worker` (une instance, `messenger:consume async scheduler_default --time-limit=3600`), `database` (bases `app` et `umami`, volume sur `/var/lib/postgresql`), `umami` et `backup`, tous en `restart: unless-stopped`, sans Mailpit (AD-19)

**Given** le proxy
**When** un visiteur ouvre le site
**Then** il obtient le TLS par ACME et HSTS ; le domaine principal mène à `app` et le sous-domaine de mesure à `umami`
**And** une réponse 502, 503 ou 504 affiche `maintenance.html`, jamais une page blanche (NFR-9)

**Given** Symfony derrière le proxy
**When** une requête arrive
**Then** `framework.trusted_proxies` déclare `proxy`, et l'IP du visiteur est celle que voient les RateLimiters

**Given** les journaux
**When** les services écrivent
**Then** tous écrivent sur la sortie standard, Monolog en JSON sans donnée personnelle hormis l'IP, et le pilote `json-file` les fait tourner avec une conservation de 14 jours (AD-21)

### Story 6.5 : Déployer et revenir en arrière

En tant que Jef,
je veux déployer une version en une action, et revenir à la précédente si besoin,
afin de mettre en ligne sans crainte de casser le site.

**Acceptance Criteria:**

**Given** une image publiée sur GHCR
**When** le déploiement par SSH s'exécute (clé de déploiement dans les secrets de GitHub Actions)
**Then** il enchaîne, dans cet ordre, `docker compose pull`, l'arrêt du `worker`, un `pg_dump` de la base `app`, `docker compose run --rm app bin/console doctrine:migrations:migrate --no-interaction` sur la nouvelle image, puis `docker compose up -d` (AD-19)

**Given** une migration en échec
**When** le déploiement l'exécute
**Then** il s'arrête, et l'ancienne version continue de servir

**Given** une version déployée qui pose problème
**When** Jef redéploie le SHA précédent
**Then** le site revient à cette version sans migration descendante
**And** `CONTRIBUTING.md` impose le motif expand/contract : aucune colonne supprimée ni renommée dans la release qui cesse de l'utiliser

### Story 6.6 : Sauvegarder et restaurer le contenu

En tant que Jef,
je veux des sauvegardes chiffrées hors du VPS, dont la restauration est prouvée,
afin de ne jamais perdre mes apparitions, même si le VPS disparaît.

**Acceptance Criteria:**

**Given** le service `backup`
**When** il s'exécute chaque nuit
**Then** il fait un `pg_dump` des bases `app` et `umami`, y ajoute le volume des images hors cache de LiipImagine, et envoie le tout avec restic, chiffré, vers le stockage objet choisi (AD-20)
**And** la rétention garde 7 sauvegardes quotidiennes, 4 hebdomadaires et 6 mensuelles, et un `restic check` tourne chaque semaine

**Given** le README d'exploitation
**When** on le lit
**Then** il liste les éléments nécessaires à la restauration (mot de passe restic, clés du stockage), sans leurs valeurs, et décrit la procédure pas à pas

**Given** une machine qui n'a jamais eu accès au VPS
**When** Jef y suit la procédure de restauration
**Then** il retrouve la base et les images de la dernière sauvegarde, et le site restauré affiche le contenu
**And** ce test est fait avant le lancement et son résultat est consigné

### Story 6.7 : Superviser le site

En tant que Jef,
je veux être averti quand le site, le worker ou une sauvegarde ne fonctionne plus, et pouvoir diagnostiquer,
afin qu'aucune panne ne reste silencieuse.

**Acceptance Criteria:**

**Given** une sonde externe gratuite
**When** `/` ou `/healthz` ne répond plus
**Then** Jef reçoit une alerte par mail (AD-21)

**Given** des heartbeats externes (de type healthchecks.io)
**When** un `backup` ou un `CheckVideoAvailability` se termine
**Then** un heartbeat est envoyé, et son absence alerte Jef par mail

**Given** Renovate configuré sur le dépôt
**When** une dépendance de `composer.json`, `importmap.php`, d'un Dockerfile ou d'une image Compose a une nouvelle version
**Then** Renovate ouvre une PR, soumise à la CI complète

**Given** un ralentissement ou un comportement anormal en production
**When** Jef se connecte au VPS par SSH
**Then** il peut lancer Ember (`docker compose exec app ember`) pour observer en direct les threads et les requêtes de FrankenPHP, sans port supplémentaire exposé
**And** le README d'exploitation documente cette commande ; Ember est un outil de diagnostic ponctuel, qui ne remplace ni la sonde ni les heartbeats (écart à reporter dans AD-21)

### Story 6.8 : Mettre en ligne le contenu saisi en local

En tant que Jef,
je veux retrouver en production exactement le contenu saisi sur mon poste,
afin d'ouvrir le site avec mes apparitions, sans rien ressaisir.

**Acceptance Criteria:**

**Given** la commande de sauvegarde locale de la story 1.2
**When** Jef l'exécute sur `app_contenu`
**Then** il obtient un `pg_dump` et une archive des images, horodatés

**Given** le Compose de production démarré et migré à la même version que l'instance de contenu
**When** Jef lance depuis son poste le script versionné de transfert (`ops/transfer-content.sh`)
**Then** le script copie le dump et l'archive sur le VPS par SSH (`scp` ou `rsync`, clé de déploiement), arrête `app` et `worker`, restaure le dump dans la base `app` (`pg_restore --clean`), extrait les images dans le volume de production, lance les migrations puis redémarre les services
**And** aucun import ne passe par le back-office, et la base `umami` n'est pas transférée : la mesure d'audience démarre à zéro en production

**Given** le transfert terminé
**When** la commande de comptage s'exécute des deux côtés
**Then** le nombre de marques, modèles, artistes, morceaux, apparitions et images est identique
**And** une vérification de disponibilité des vidéos est lancée juste après

**Given** une base de production qui contient déjà du contenu
**When** Jef relance le script de transfert
**Then** il refuse de s'exécuter, sauf avec une option explicite d'écrasement qui demande une confirmation
**And** le README d'exploitation indique qu'après la mise en ligne la production devient la référence : la saisie se fait dans le back-office de production, et l'instance de contenu locale n'est plus transférée vers elle

**Given** le besoin, après la v1, de tester une évolution sur les vraies données
**When** il se présentera
**Then** le sens inverse (rafraîchir l'instance locale depuis la production) réutilisera la restauration restic de la story 6.6 ; il est hors du périmètre de la v1 et noté comme piste dans le README d'exploitation

**Given** le contenu en production
**When** Jef parcourt le site
**Then** les pages s'affichent avec leurs images, et Lighthouse sur mobile dépasse 90 dans les quatre catégories sur l'accueil, une page modèle et une page apparition (NFR-4)
**And** avant l'ouverture au public, les questions ouvertes du lancement sont tranchées et consignées : droits des photos, durée de conservation des signalements, conformité du lecteur YouTube aux recommandations de la CNIL
