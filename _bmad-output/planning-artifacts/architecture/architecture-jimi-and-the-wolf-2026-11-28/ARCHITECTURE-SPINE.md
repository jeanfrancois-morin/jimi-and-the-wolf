---
name: 'Jimi and the Wolf'
type: architecture-spine
purpose: build-substrate
altitude: initiative
paradigm: 'Architecture hexagonale légère (ports et adaptateurs) dans un monolithe Symfony rendu côté serveur'
scope: 'Jimi and the Wolf v1 : site public, lecteur YouTube persistant, back-office pour un auteur unique, exploitation sur un VPS'
status: final
created: '2026-11-28'
updated: '2026-11-28'
binds: [FR-1, FR-2, FR-3, FR-4, FR-5, FR-6, FR-7, FR-8, FR-9, FR-10, FR-11, FR-12, FR-13, FR-14, FR-15, FR-16, FR-17, FR-18, FR-19, FR-20, FR-21, FR-22, FR-23, FR-24, FR-25, FR-26, FR-27, FR-28, FR-29, NFR-1, NFR-2, NFR-3, NFR-4, NFR-5, NFR-6, NFR-7, NFR-8, NFR-9, NFR-10, NFR-11]
sources:
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/prd.md
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/addendum.md
  - ../../ux-designs/ux-jimi-and-the-wolf-2026-11-27/DESIGN.md
  - ../../ux-designs/ux-jimi-and-the-wolf-2026-11-27/EXPERIENCE.md
  - ../../briefs/brief-jimi-and-the-wolf-2026-11-26/addendum.md
  - ../../../../docs/draft-v0/adr/
companions:
  - upstream-deltas.md
---

# Architecture Spine — Jimi and the Wolf

## Design Paradigm

**Hexagonale légère** dans un **monolithe Symfony** : le rendu se fait côté serveur avec Twig, la navigation passe par Turbo, l'interactivité par Stimulus. Il y a quatre couches, et les dépendances pointent toujours vers le domaine.

```mermaid
flowchart TD
    UI["UI/<br/>contrôleurs publics + Twig · console · Stimulus"]
    App["Application/<br/>use cases · ports · read models"]
    Dom["Domain/<br/>agrégats · objets-valeurs · événements · interfaces de repository"]
    Infra["Infrastructure/<br/>Doctrine · EasyAdmin · YouTube Data API · Mailer · Flysystem · Umami"]
    UI --> App
    UI -. "identifiants, objets-valeurs,<br/>enums, exceptions" .-> Dom
    App --> Dom
    Infra --> App
    Infra --> Dom
```

| Couche | Répertoire | Peut dépendre de |
| --- | --- | --- |
| Domain | `src/{Module}/Domain/` | rien (PHP pur) |
| Application | `src/{Module}/Application/` | Domain |
| Infrastructure | `src/{Module}/Infrastructure/` (dont `Admin/` pour EasyAdmin) | Domain, Application, bibliothèques |
| UI | `src/{Module}/UI/`, `templates/`, `assets/` | Application ; Domain limité aux identifiants, objets-valeurs, enums et exceptions ; jamais Infrastructure |

Les modules sont `Catalog`, `Media`, `Feedback` et `Identity` (AD-3). Code partagé : `src/Shared/` (identifiants, horloge, bus).

## Invariants & Rules

### AD-1 — Monolithe Symfony rendu côté serveur, navigation Turbo [ADOPTED]

- **Binds:** NFR-1, NFR-4, NFR-9, FR-14, tout le site public et le back-office
- **Prevents:** Node en production ou dans le développement courant, une API interne superflue, une double couche de rendu, une page blanche en cas de panne.
- **Rule:**
  - **Le rendu.** Chaque page publique est rendue en HTML complet par Twig. Il n'y a ni API Platform, ni API JSON, ni framework JS de rendu. Le JS se limite à des contrôleurs Stimulus servis par AssetMapper, sans étape de build. Node ne sert qu'en CI (Playwright, axe-core, Lighthouse CI).
  - **Le montage.** La zone de contenu est un unique `<turbo-frame id="content" data-turbo-action="advance">` placé dans `<main>`. L'en-tête, la `tab-bar`, le pied de page, le lecteur et le toast sont hors de ce frame. Le contrôleur `layout` émet un seul événement applicatif, `app:page-change` (détail : URL, titre), après chaque navigation, une fois `document.title` et les balises de `PageMeta` mis à jour depuis la réponse. Aucun autre code n'écoute `turbo:load` ni `turbo:frame-load`. Le spike valide ce montage : s'il en retient un autre, il réécrit ce point avant toute autre story du front.
  - **Les Live Components** ne sont autorisés que dans le back-office et dans la modale de signalement, jamais dans le lecteur ni dans un bouton d'écoute (AD-11).
  - **Les erreurs.** Toute réponse HTML d'erreur (404, 410, 500) contient le frame `content` avec son message. Le template 500 n'interroge pas la base. Le contrôleur `layout` intercepte `turbo:frame-missing` et `turbo:fetch-request-error`, et affiche le message de NFR-9 dans la zone de contenu, sans jamais déclencher de visite complète. Quand `app` ne répond pas, y compris pendant un déploiement, le service `proxy` sert `maintenance.html` (AD-19).
  - **Le chargement.** Entre deux pages, la barre de progression de Turbo signale le chargement, à la place des squelettes de l'UX. Le cache de Turbo sert les pages déjà visitées.
  - **La seule route publique non HTML**, hors Live Component, `sitemap.xml` et `robots.txt`, est le signal d'échec du lecteur (AD-10, AD-17).

### AD-2 — Domaine pur, repositories par interface [ADOPTED]

- **Binds:** tous les modules
- **Prevents:** des règles métier dispersées dans les contrôleurs ou liées à Doctrine, et des tests qui exigent une base.
- **Rule:** `Domain/` n'importe ni Symfony ni Doctrine. Le mapping Doctrine est en XML dans `Infrastructure/`. Les entités du domaine n'exposent aucun setter public. Chaque agrégat a une interface de repository dans `Domain/`, implémentée par Doctrine dans `Infrastructure/` et en mémoire dans `tests/`. La table des couches ci-dessus est encodée dans deptrac, qui bloque la CI.

### AD-3 — Modules, agrégats et références par identifiant [ADOPTED]

- **Binds:** tous les modules, FR-21, FR-23, FR-25, FR-27, FR-28
- **Prevents:** deux propriétaires d'une même entité ou d'une même relation, et des jointures entre modules qui figent leur couplage.
- **Rule:** Le module `Catalog` a pour racines **Brand**, **Model**, **Artist**, **Song** et **Appearance**. InstrumentType est une liste de référence. **Appearance possède ses Sources et sa Video**, qui est un objet-valeur : on ne les modifie qu'en passant par l'apparition. Le module `Media` possède **Image**, `Feedback` possède **Report** (le signalement), `Identity` possède **User**. Entre agrégats et entre modules, on se référence uniquement par identifiant, jamais par association d'objets.
  - **Brand et Model possèdent la relation à leurs images** : une liste ordonnée d'`ImageId`, modifiée par leurs use cases. `Image` ne connaît pas ses sujets.
  - **Report** référence un `AppearanceId`. Un identifiant orphelin reste lisible et s'affiche comme « apparition retirée ».
  - **La seule exception** à l'absence de jointure entre modules est la lecture publique (AD-9).

### AD-4 — Une seule entité Artist, des rôles déduits [ADOPTED]

- **Binds:** FR-3, FR-4, FR-5, FR-8, FR-21
- **Prevents:** des doublons de fiche pour un artiste solo, et une synchronisation manuelle entre interprète et musicien.
- **Rule:** `Song.performer` et `Appearance.musician` référencent tous deux un **Artist** (personne ou groupe). Les rôles ne sont jamais stockés. Un artiste est **interprète** s'il signe au moins un morceau qui a une apparition visible (AD-9), et **musicien** s'il joue dans au moins une apparition visible. Il a une page par rôle effectif, `/artistes/{slug}` et `/musiciens/{slug}`, avec le même slug. Une URL de rôle sans rôle effectif répond 404. « Joue pour » liste les interprètes distincts des morceaux de ses apparitions visibles, **sans l'artiste lui-même**. Le renvoi vers l'autre page du même artiste est un lien distinct. La page interprète d'un artiste solo le compte parmi ses musiciens dès qu'il joue dans une apparition d'un de ses morceaux. On ne stocke aucune appartenance à un groupe.

### AD-5 — Une apparition, un modèle [ADOPTED]

- **Binds:** FR-1, FR-9, FR-12, FR-14, DESIGN.md `player-bar` et `player-mobile`
- **Prevents:** une apparition à plusieurs versions, et des listes de modèles à géométrie variable dans le lecteur.
- **Rule:** `Appearance.model` est obligatoire et unique. Si un passage fait entendre deux instruments, on crée deux apparitions. Le lecteur affiche exactement un modèle.

### AD-6 — Toute mutation passe par un use case, EasyAdmin est un adaptateur [ADOPTED]

- **Binds:** FR-21 à FR-26, FR-28, NFR-8, NFR-11
- **Prevents:** des règles prisonnières d'EasyAdmin, à réécrire pour une interface contributeur en v2, des formulaires liés aux entités, et des suppressions qui cassent le maillage.
- **Rule:**
  - **Les use cases.** Créer, modifier, supprimer, publier, dépublier, remplacer une vidéo, renommer, mettre en vedette ou l'en retirer, marquer un signalement comme lu (`MarkReportRead`) et supprimer un signalement (`DeleteReport`) sont des use cases de `Application/`, chacun avec une commande et un handler.
  - **EasyAdmin.** Ses contrôleurs vivent dans `src/{Module}/Infrastructure/Admin/`. L'index et le détail lisent les entités. Les pages `new` et `edit` utilisent un formulaire lié à la commande (`data_class` = la commande, préremplie depuis l'entité). `persistEntity()`, `updateEntity()` et `deleteEntity()` sont surchargées pour envoyer la commande sur `command.bus` (AD-14), et ne font jamais `persist()` ni `flush()` elles-mêmes. Les actions personnalisées (publier, dépublier, renommer, mettre en vedette) envoient leur commande.
  - **La création à la volée** appelle le use case autonome de la fiche (`CreateArtist`, `CreateSong`) au moment où l'auteur la valide dans le champ, avant l'enregistrement de l'apparition. Un morceau ne se crée qu'avec un interprète existant. Aucun nettoyage automatique des fiches sans apparition n'est prévu : elles restent invisibles (AD-9).
  - **Les suppressions** refusent une marque qui a des modèles, un modèle, un morceau ou un artiste qui a des apparitions, et une image référencée par une fiche. Supprimer une apparition laisse une trace (AD-10).
  - **La vedette** est un rang entier facultatif, `featuredRank`, sur Model et Song, posé par `Feature{Fiche}` et retiré par `Unfeature{Fiche}`. Aucune borne n'est imposée à l'écriture. L'accueil affiche, triées par rang, au plus 10 fiches visibles qui ont un rang.
  - **Le formulaire d'apparition** est un formulaire EasyAdmin enrichi de champs Stimulus : collage du lien YouTube, aperçu calé sur le timecode, sources ligne par ligne, création à la volée. Il n'envoie jamais la disponibilité de la vidéo.

### AD-7 — Autorisations par voters [ADOPTED]

- **Binds:** FR-20, FR-24, NFR-7, NFR-11
- **Prevents:** des contrôles du genre « c'est l'auteur » codés en dur, qui bloqueraient l'arrivée de contributeurs.
- **Rule:** Il y a un seul pare-feu et un `form_login`, avec le template de connexion d'EasyAdmin habillé du thème. `access_control` réserve `^/admin` et `^/apercu` à `ROLE_AUTHOR`, le seul rôle en v1. `login_throttling` limite à 5 tentatives par 15 minutes, par IP et par identifiant. Toute décision d'accès dans le code passe par `isGranted()` et un voter, jamais par un test sur l'utilisateur. `User` (Identity) n'a aucun lien avec `Artist`.

### AD-8 — Le statut éditorial est une machine à états [ADOPTED]

- **Binds:** FR-8, FR-11, FR-24, NFR-11
- **Prevents:** des transitions de statut ad hoc, un circuit de modération v2 qui obligerait à réécrire, et l'impossibilité de savoir qu'une fiche a déjà été publiée.
- **Rule:** Brand, Model et Appearance portent un statut géré par le composant Workflow de Symfony. En v1, ce sont les places `draft` et `published`, avec les transitions `publish` et `unpublish`. Toute création démarre en `draft`. Ces trois agrégats portent aussi `firstPublishedAt`, posé par la première transition `publish` et jamais effacé. Song et Artist n'ont pas de statut : leur visibilité se déduit (AD-9). La disponibilité d'une vidéo ne modifie jamais le statut.

### AD-9 — Une seule porte pour la lecture publique, en cascade [ADOPTED]

- **Binds:** FR-1 à FR-8, FR-11, FR-16, FR-24, FR-27, NFR-1
- **Prevents:** qu'une story oublie FR-8 et expose un brouillon, applique la règle à sa manière, passe des entités aux templates, ou serve une page en cache après une dépublication.
- **Rule:**
  - **La porte.** Toute lecture destinée au public (pages, listes, accueil, lecteur, plan du site, Open Graph, crédits photos) passe par le port `PublishedCatalog`. La prévisualisation passe par `PreviewCatalog`, qui inclut les brouillons, derrière le voter de l'auteur. Les deux implémentent la même interface, `CatalogReader`, et renvoient uniquement des **read models** immuables définis dans `Catalog/Application/ReadModel/` (`ModelPage`, `AppearanceRow`, `ImageView`…). Ces read models portent déjà les valeurs dérivées : URL, `listening` (AD-13), image principale, crédit et licence. Twig ne reçoit jamais d'entité. Les requêtes de lecture vivent dans `Catalog/Infrastructure/ReadModel/`. C'est le seul endroit où une jointure SQL entre modules est permise, en lecture seule. Aucun contrôleur public n'interroge un repository.
  - **La cascade.** Une **marque** est visible si elle est publiée. Un **modèle** est visible s'il est publié et si sa marque est visible. Une **apparition** est visible si elle est publiée et si son modèle est visible. Un **morceau** ou un **artiste** est visible à partir d'une apparition visible (par rôle, AD-4). La disponibilité de la vidéo n'entre jamais dans la visibilité.
  - **La résolution.** Chaque page de fiche passe par une seule méthode, `resolve{Type}(slug)`, qui renvoie `Visible`, `Gone` ou `NotFound` (codes HTTP : AD-10).
  - **La prévisualisation** rend les mêmes templates Twig publics, sous `preview-banner`.
  - **Le cache.** Aucune page HTML publique n'est mise en cache partagé côté serveur (`Cache-Control: private, no-cache`). Seuls les fichiers versionnés d'AssetMapper et les variantes d'images ont un cache de longue durée. Un cache de page ne peut être ajouté que par un AD qui l'invalide à chaque transition de statut de Brand, Model et Appearance.

### AD-10 — URL, slugs, redirections et traces [ADOPTED]

- **Binds:** NFR-5, FR-6, FR-7, FR-11, FR-24, FR-29
- **Prevents:** des schémas d'URL hétérogènes, des liens partagés cassés après un renommage ou une dépublication, des chaînes de redirections, et deux sens pour « renommer ».
- **Rule:** Le schéma est figé :

  | Page | URL |
  | --- | --- |
  | Accueil | `/` |
  | Listes | `/instruments`, `/marques`, `/morceaux`, `/artistes`, `/musiciens` |
  | Filtre des modèles | `/instruments?type={slug-du-type}`, par exemple `?type=basse` (canonique avec `type`). Un type inconnu répond 404, un `type` vide redirige en 301 vers `/instruments`. |
  | Fiches | `/instruments/{slug}`, `/marques/{slug}`, `/morceaux/{slug}`, `/artistes/{slug}`, `/musiciens/{slug}`, `/apparitions/{slug}` |
  | Pied de page | `/a-propos`, `/vie-privee`, `/credits-photos` |
  | Prévisualisation | `/apercu` suivi exactement du chemin public (`/apercu/apparitions/{slug}`…) |
  | Technique | `/sitemap.xml`, `/robots.txt` (qui exclut `/apercu`, `/admin` et `/_signal`), `POST /_signal/lecture` (AD-17) |

  - **Les liens dans les templates.** Ils ne sont jamais générés par `path()`. Ils passent par la seule fonction Twig `catalog_url(view)`, qui produit l'URL publique, ou l'URL `/apercu/…` si le rendu est un aperçu et la fiche non visible. L'URL de partage et l'URL canonique sont toujours l'URL publique, sans paramètre de suivi.
  - **Le slug.** Il est attribué à la création, unique par type, et produit par un seul service du domaine. En cas de collision, le morceau prend le slug de son interprète en suffixe (`crossroads-cream`), et toute autre fiche un suffixe numérique. Un slug présent dans l'historique est réservé et compte comme une collision. Les slugs d'InstrumentType sont des constantes de la liste de référence, versionnées par migration, hors de ce service.
  - **Le renommage.** Changer le nom d'une fiche, c'est le use case `Rename{Fiche}`, et lui seul : il régénère le slug. Si la fiche a un `firstPublishedAt`, l'ancien slug va dans une table d'historique commune à tous les types, qui répond en 301, et les entrées existantes sont réécrites vers le nouveau slug : il n'y a jamais de chaîne de 301. L'historique d'un artiste redirige sur ses deux préfixes. Le slug d'une apparition dérive du modèle et du morceau **à sa création** : ni le renommage de son modèle ou de son morceau, ni un changement de modèle ou de morceau ne le modifient. Seul `RenameAppearance` le régénère.
  - **Les codes.** Une apparition qui a un `firstPublishedAt`, ou une trace de suppression (slug, `ModelId`, `SongId`, date), et qui n'est pas visible répond **410**, quelle qu'en soit la cause (dépubliée, modèle ou marque dépubliés, supprimée). La réponse porte le message de FR-11, avec des liens vers le modèle et le morceau s'ils sont visibles. `PublishedCatalog::goneAppearance(slug)` est la seule lecture publique d'une apparition non visible. Toute autre fiche non visible, et toute URL inconnue, répond **404**.

### AD-11 — Le lecteur a un seul propriétaire et un contrat écrit [ADOPTED]

- **Binds:** FR-12, FR-13, FR-14, FR-15, FR-19, NFR-2, NFR-4
- **Prevents:** plusieurs composants qui pilotent YouTube, des noms ou des charges d'événements incompatibles, un état « en cours » perdu ou périmé après une navigation, une lecture coupée par un nouveau rendu ou par un lien, et une lecture qui démarre seule.
- **Rule:**
  - **Le propriétaire.** Un seul contrôleur Stimulus, `player`, monté une fois dans le layout hors du frame `content`, et placé après `<main>` dans le DOM, crée l'instance `YT.Player`, l'appelle et écoute ses événements. Aucun autre code ne référence `YT`. Le script de l'API IFrame n'est chargé qu'à la première commande `player:play` (NFR-4).
  - **Le contrat.** Les **commandes** sont préfixées par leur **destinataire** (`player:play`, `player:pause`, `player:close`, `toast:show`) et émises sur `window` (`this.dispatch(nom, { prefix: '<destinataire>', target: window })`). Les **états** sont préfixés par leur **émetteur** (`player:state`). `player:play` porte `detail = { appearanceId, youtubeId, start, template }`, où `template` est l'élément `<template data-player-meta>`, frère du bouton, rendu par Twig depuis le read model : titre, interprète, miniature et URL du modèle, URL canonique de l'apparition. `player:state` porte `detail = { status, appearanceId }`, avec un `status` parmi `idle`, `loading`, `playing`, `paused` et `error`. Ces formes sont typées en JSDoc dans `assets/controllers/player-contract.js`, que les deux côtés importent.
  - **L'autoplay.** `player:play` n'est émis que depuis un gestionnaire de clic ou de touche du visiteur, jamais par un `connect()`, un paramètre d'URL ou une restauration de Turbo (FR-13).
  - **L'état courant.** `player` reflète en permanence son état sur `<html>` (`data-player-status`, `data-player-appearance`), en plus d'émettre `player:state`. Un bouton d'écoute lit ces attributs dans `connect()`, et pose l'état « en cours » sur lui-même et sur sa ligne de tracklist. Avant la mise en cache de Turbo (`turbo:before-cache`), les boutons retirent leur état « en cours ».
  - **Les liens hors zone.** Tout lien rendu hors du frame `content` (lecteur, en-tête, `tab-bar`, pied de page, liens d'évitement) porte `data-turbo-frame="content"`. Un lien qui remplacerait le `body` est un défaut. L'entrée de navigation active est recalculée à chaque `app:page-change`.
  - **Le layout** possède aussi, hors de la zone : la région `aria-live` du toast (contrôleur `toast`) ; le lien d'évitement « Aller au lecteur », affiché selon l'état ; et l'espace réservé en bas de page, piloté par `player` à travers la variable CSS `--player-reserved-height` posée sur `<html>`. `player` porte la région nommée « Lecteur », le nom du bouton lecture/pause, la progression en valeur et en texte, et réécrit le `title` de l'iframe à chaque écoute. Le bouton « Partager » du lecteur partage l'URL canonique de l'apparition en cours.
  - **Le mobile.** La vignette, la mini-barre et le panneau déplié sont trois vues du même contrôleur.

### AD-12 — La fenêtre vidéo respecte les règles de YouTube [ADOPTED]

- **Binds:** FR-14, FR-28, NFR-2, NFR-3, NFR-8, DESIGN.md `player-bar`, `player-mobile`, `scrim`
- **Prevents:** un lecteur non conforme aux conditions de YouTube, une iframe rechargée (son coupé) lors d'un changement d'état, une lecture refusée par YouTube, et une modale qui recouvre ou rend inerte le lecteur.
- **Rule:**
  - **Les tailles.** À partir de 768 px de large, la fenêtre est en 16:9 à **356 × 200 px** dans `player-bar`. En dessous, l'état réduit est une vignette carrée de **200 × 200 px** (la vidéo 16:9 cadrée dedans). Sur mobile, de bas en haut : `tab-bar`, mini-barre, vignette flottante. L'espace réservé couvre la `tab-bar` et la mini-barre, et la vignette flotte au-dessus du contenu (à revoir aux tests de l'UI). Le panneau déplié est en 16:9 sur toute la largeur si l'écran fait au moins 356 px, et reste à 200 × 200 px sinon. Le passage d'un seuil à l'autre se fait en CSS seulement, avec le même DOM et la même iframe.
  - **La visibilité.** La zone d'affichage de l'iframe ne descend jamais sous 200 × 200 px. Pendant la lecture, elle n'est jamais masquée (`display:none`, opacité nulle, hors écran) ni recouverte. Les modales n'utilisent ni `showModal()` ni la couche supérieure. Elles sont rendues dans le frame `content`, avec un voile en `position: fixed` borné par `bottom: var(--player-reserved-height)`. Un contrôleur Stimulus `modal`, unique, gère le focus, Échap, et l'attribut `inert` posé sur le frame `content` seulement, jamais sur le lecteur. Le toast se place au-dessus du lecteur sans le chevaucher.
  - **Les changements d'état.** Un changement d'état **redimensionne** l'iframe et ne la déplace jamais dans le DOM. Avant la première écoute et après une fermeture, le lecteur est arrêté et son conteneur peut être masqué. Il redevient visible avant toute lecture. En état `error`, `unavailable-visual` couvre l'iframe arrêtée.
  - **L'hôte et le Referer.** Le contrôleur `player` crée lui-même l'iframe `https://www.youtube-nocookie.com/embed/{youtubeId}?enablejsapi=1&origin={origine du site}`, puis la passe à `new YT.Player(iframe)`. L'option `host` de `YT.Player`, non documentée par Google, n'est qu'un repli à valider par le spike. Le site envoie `Referrer-Policy: strict-origin-when-cross-origin`, jamais `no-referrer` (AD-22).

### AD-13 — La disponibilité d'une vidéo est établie par le serveur seul [ADOPTED]

- **Binds:** FR-17, FR-18, FR-19, FR-25
- **Prevents:** une vidéo marquée indisponible pour tous à cause d'un blocage régional, d'une panne technique ou d'un contrôle appliqué à la vidéo précédente, des alertes répétées ou manquées, une écoute bloquée après un remplacement, et trois façons d'afficher FR-19.
- **Rule:**
  - **L'écriture.** La disponibilité vaut `unchecked`, `available` ou `unavailable`, avec `lastSuccessfulCheckAt` et la date du constat. Elle n'est écrite que par le handler de `RecordVideoAvailability(appearanceId, youtubeId, result, checkedAt)`, qui ignore le résultat si le `youtubeId` courant de l'apparition diffère de celui contrôlé. Appearance porte un verrou optimiste (colonne `version`), et les handlers du worker rejouent une fois en cas de conflit.
  - **Le remplacement.** « Remplacer la vidéo », c'est changer le `youtubeId`. C'est le seul cas qui remet la disponibilité à `unchecked`. Changer le timecode ou un autre champ conserve la disponibilité. Le public traite `unchecked` comme jouable.
  - **La vérification.** `CheckVideoAvailability` interroge la YouTube Data API v3 (`videos.list`, avec `status` et `contentDetails`, par lots de 50) à travers le port `VideoChecker`, chaque jour avec Symfony Scheduler, dont le planning est `stateful` (une exécution manquée pendant un redémarrage du worker est rattrapée). Une vidéo est indisponible si elle est absente de la réponse, si `privacyStatus` vaut `private`, si `embeddable` vaut faux, ou si `uploadStatus` vaut `rejected`, `deleted` ou `failed`. `regionRestriction` ne modifie jamais la disponibilité.
  - **L'échec côté lecteur.** Il envoie seulement le signal `POST /_signal/lecture` (AD-17). Le contrôleur répond 204 et envoie `CheckVideoAvailability(youtubeId)` sur le transport asynchrone, au plus une fois toutes les 10 minutes par `youtubeId` (un RateLimiter dont la clé est le `youtubeId`).
  - **L'échec technique.** Un contrôle en échec technique (quota, clé, réseau, réponse illisible) est journalisé, mais n'écrit rien sur la vidéo.
  - **Les événements.** `VideoBecameUnavailable` est émis à chaque passage vers `unavailable`, depuis `unchecked` comme depuis `available`. La tâche planifiée détecte le passage de la requête « vérification en panne » de faux à vrai, et émet alors une seule fois `AvailabilityCheckBroke` (mail), puis `AvailabilityCheckRecovered` au retour à la normale.
  - **L'affichage.** `listening` vaut `playable`, `no_video` ou `unavailable`. C'est la seule valeur que consultent la page, la tracklist et le lecteur pour choisir entre le bouton d'écoute et les messages de FR-19.
  - **Le tableau de bord.** Ses alertes sont des requêtes sur l'état courant, jamais des enregistrements stockés : les vidéos `unavailable` d'apparitions visibles, les signalements dont `readAt` est nul, « vérification en panne » (`max(lastSuccessfulCheckAt)` antérieur de plus de 48 h), et moins de 5 modèles en vedette visibles. Le lien « Remplacer le lien » ouvre le formulaire EasyAdmin de l'apparition, avec une ancre sur le champ vidéo.

### AD-14 — Bus de commandes, événements du domaine et boîte d'envoi [ADOPTED]

- **Binds:** FR-18, FR-28, NFR-11
- **Prevents:** des use cases qui appellent le Mailer ou un autre module directement, deux mécanismes de diffusion qui doublent les mails, et un plantage qui perd une alerte.
- **Rule:** Les commandes passent par un bus Messenger synchrone, `command.bus`, muni du middleware `doctrine_transaction`. Les agrégats enregistrent leurs événements au passé (`VideoBecameUnavailable`, `ReportSubmitted`, `AppearancePublished`…). Un seul middleware, placé après celui de la transaction, collecte ces événements et les envoie sur `event.bus`, routé vers le transport Doctrine `async`. L'insertion du message a lieu dans la même transaction que les écritures. Aucun handler et aucun listener Doctrine n'envoie lui-même un événement du domaine. Le transport `async` fait 3 tentatives, puis passe le message au transport `failed`. Les handlers d'événements sont idempotents sur l'identifiant de l'événement. Seuls des handlers de `Infrastructure/` envoient un mail (Symfony Mailer, via un fournisseur transactionnel gratuit). Les mails ne partent qu'aux transitions.

### AD-15 — Un seul module de mesure d'audience, et le marqueur de partage [ADOPTED]

- **Binds:** FR-15, FR-16, FR-29, NFR-8, SM-1
- **Prevents:** des appels à l'outil de mesure dispersés dans le code, des pages comptées deux fois, des visites de robots ou de l'auteur comptées, un historique Turbo cassé, et des doublons d'URL pour le référencement.
- **Rule:**
  - **L'outil.** La mesure passe par **Umami auto-hébergé**, sans cookie, servi sur un sous-domaine par `proxy` (AD-19). Le script est chargé avec `data-domains` et sans aucune page vue automatique (`data-auto-track="false"`, ou `data-auto-pageview="false"` selon la version 3.5 épinglée, à vérifier à l'installation). `AudienceStatistics` s'authentifie par une clé d'API, et un test d'intégration fige les chemins et filtres de l'API sur la version épinglée. Seul le module JS `analytics` l'appelle : `analytics.pageview()` sur `app:page-change`, et `analytics.track('Partage')`. Sous `/apercu` et `/admin`, `analytics` n'envoie rien. La connexion au back-office pose le drapeau `localStorage` `umami.disabled`, et `analytics` n'envoie rien tant qu'il est présent.
  - **Le marqueur.** `?via=partage` n'est ajouté **que** par le contrôleur `share-button`, au moment de copier ou de partager le lien. Il n'est jamais écrit dans le HTML. `analytics` est le seul à le lire et à le retirer : sur `app:page-change`, il envoie la page vue avec la provenance « partage », puis appelle `history.replaceState(history.state, '', url)` en conservant l'état de Turbo. Aucun autre code n'appelle `history.pushState` ni `history.replaceState`.
  - **La lecture des chiffres.** Le tableau de bord lit ses chiffres (partages, visites arrivées par un partage) par le port `AudienceStatistics`, implémenté sur l'API d'Umami avec un cache court. L'interface d'Umami n'est accessible que derrière son authentification.

### AD-16 — La règle de publication d'une image vit en un seul endroit [ADOPTED]

- **Binds:** FR-1, FR-16, FR-27, NFR-2 (A11Y-01), NFR-4
- **Prevents:** une image sans crédit ou sans licence publiée par un template qui aurait oublié la règle, deux définitions de « l'image » d'une fiche, et un `alt` incohérent d'une page à l'autre.
- **Rule:** `Image` (Media) porte le fichier, le crédit, la licence et un texte alternatif facultatif. `Image::isPublishable()` (crédit et licence renseignés) est la seule source de vérité. **L'image principale** d'une marque ou d'un modèle est la première image publiable de sa liste ordonnée (AD-3). Un `ImageId` orphelin s'affiche comme `photo-placeholder`. Les vues passent toutes par un unique composant Twig d'image, qui reçoit un `ImageView` et :
  - affiche `photo-placeholder` si l'image n'est pas publiable ;
  - affiche le crédit et la licence sous chaque photo publiée ;
  - met `alt=""` quand il n'y a pas de texte alternatif ;
  - sert des variantes WebP responsives (LiipImagine).

  `/credits-photos` liste, via `PublishedCatalog`, les images publiables des fiches visibles. L'envoi des fichiers passe par VichUploader sur un stockage Flysystem (volume local en v1). Song et Artist n'ont pas d'image.

### AD-17 — Les saisies publiques sont défendues [ADOPTED]

- **Binds:** FR-17, FR-28, FR-29, NFR-7, NFR-8
- **Prevents:** du spam, une injection par affichage, un quota YouTube épuisé par des signaux, et une conservation illimitée de données personnelles.
- **Rule:** Il y a trois saisies publiques, et pas une de plus. La connexion au back-office relève d'AD-7.
  1. **Le signalement** est une modale « Apporter une précision » en Live Component, sans session sur les pages publiques : le délai minimal de remplissage repose sur un horodatage signé. Le serveur valide les longueurs et le format, et applique un RateLimiter par IP et un champ piège invisible, sans CAPTCHA. Le texte est stocké brut et toujours affiché échappé (jamais `|raw`). L'adresse mail est facultative. `Report` porte `readAt`.
  2. **Le signal d'échec du lecteur** (`POST /_signal/lecture`, corps form-encoded `appearanceId`, réponse 204 sans corps dans tous les cas) ne contient qu'un `AppearanceId` validé comme UUID, sans aucun texte. Il est limité par IP, et dédoublonné par `youtubeId` (AD-13).
  3. **La collecte d'Umami** ne contient aucune donnée personnelle.

  **La conservation des données.**
  - La durée de conservation des signalements est un paramètre unique : **12 mois** [ASSUMPTION : à confirmer avant le lancement]. Il est lu par la mention affichée dans la modale et sur `/vie-privee`, et par la tâche planifiée de purge.
  - `/vie-privee` indique aussi la conservation résiduelle dans les sauvegardes (6 mois au plus, AD-20), le fournisseur de mail comme sous-traitant, la rétention des journaux (AD-21) et l'adresse de contact pour exercer ses droits. La suppression sur demande passe par `DeleteReport`.
  - Le RateLimiter ne garde l'IP que le temps de sa fenêtre.

### AD-18 — Les métadonnées des pages viennent d'un seul service [ADOPTED]

- **Binds:** NFR-1, FR-11, FR-16
- **Prevents:** des titres, URL canoniques, balises Open Graph et règles d'indexation composés différemment selon les pages, ou périmés après une navigation dans le frame.
- **Rule:** Chaque contrôleur public fournit un objet `PageMeta` (titre, description, canonique, image Open Graph, type, indexation), construit par un service unique. Il est rendu par un seul bloc Twig du layout, et repris dans la réponse du frame pour que `layout` mette à jour `document.title` et les balises à chaque `app:page-change`. Le plan du site `/sitemap.xml` est généré à partir de `PublishedCatalog`. `noindex` s'applique sous `/apercu`, sous `/admin` et aux réponses 410. L'aperçu d'une apparition montre le modèle, le morceau et l'interprète. **En v1, l'image Open Graph est le visuel par défaut.** L'image principale du modèle sera utilisée après la décision sur la question ouverte 2 du PRD, en changeant un seul paramètre de `PageMeta`.

### AD-19 — Une image Docker, un VPS, aucun service propre à l'hébergeur [ADOPTED]

- **Binds:** NFR-6, NFR-7, NFR-9, exploitation
- **Prevents:** un environnement de production qui diverge du local, un enfermement chez un hébergeur, une coupure sans message pendant un déploiement, une migration qui casse l'ancien code ou le retour arrière, et des secrets dans le dépôt.
- **Rule:**
  - **L'image.** Une seule image de production (FrankenPHP + application) est construite par GitHub Actions au merge sur `main`, et chaque semaine même sans merge. Elle est étiquetée par le SHA du commit et publiée sur GHCR. Le **mode worker** de FrankenPHP est activé en production : aucun service ne garde d'état propre à une requête, et les services à état implémentent `ResetInterface`. Mercure et le rechargement à chaud ne servent qu'en développement et sont désactivés en production. `compose.prod.yaml` référence l'image GHCR par `image:` et ne construit rien.
  - **Les services Compose.** `proxy` (Caddy officiel, seul service à publier les ports 80 et 443 : TLS par ACME, HSTS, domaine principal vers `app`, sous-domaine de mesure vers `umami`, et `handle_errors` en 502, 503 et 504 avec `maintenance.html`), `app` (le service `php` du starter symfony-docker, renommé), `worker` (même image qu'`app`, sans migration au démarrage, commande `messenger:consume async scheduler_default --time-limit=3600`, une seule instance), `database` (PostgreSQL : bases `app` et `umami`, volume monté sur `/var/lib/postgresql` comme l'exige l'image 18, et non sur `…/data` comme le génère la recette Doctrine), `umami` et `backup`. Symfony déclare `proxy` dans `framework.trusted_proxies`. Tous les services sont en `restart: unless-stopped`. On n'utilise aucun service managé propre à l'hébergeur.
  - **Le déploiement.** Il se fait par SSH, dans cet ordre : `docker compose pull`, arrêt du `worker`, `pg_dump` de la base `app`, `docker compose run --rm app bin/console doctrine:migrations:migrate --no-interaction` sur la nouvelle image, puis `docker compose up -d`. Le bloc de l'entrypoint du starter qui lance les migrations au démarrage est retiré : seule cette étape migre, et une migration en échec arrête le déploiement pendant que l'ancienne version continue de servir. Toute migration reste compatible avec le code de la version précédente (motif expand/contract : on ne supprime ni ne renomme une colonne dans la release qui cesse de l'utiliser). Le retour arrière redéploie le SHA précédent, sans migration descendante.
  - **Les secrets.** La clé YouTube, l'accès au Mailer, le jeton de l'API d'Umami, l'accès au stockage de sauvegarde, le mot de passe restic et `APP_SECRET` arrivent par variables d'environnement, depuis un fichier présent sur le VPS et jamais versionné. Une copie de ce fichier est conservée dans le gestionnaire de mots de passe de l'auteur.
  - **Le hot reload de FrankenPHP** est activé en local seulement (`compose.override.yaml`).

### AD-20 — Sauvegardes chiffrées hors du VPS, restaurables sans lui [ADOPTED]

- **Binds:** exploitation, NFR-8
- **Prevents:** la perte du contenu éditorial, qui est le produit, si le VPS disparaît, y compris la perte des clés qui déchiffrent les sauvegardes.
- **Rule:** Chaque nuit, le service `backup` fait un `pg_dump` des bases `app` et `umami`, ajoute le volume des images (hors cache de LiipImagine), et envoie le tout avec **restic** (chiffrement et déduplication) vers un stockage objet gratuit hors de l'hébergeur (Backblaze B2, ou Cloudflare R2 en équivalent). La rétention est de 7 sauvegardes quotidiennes, 4 hebdomadaires et 6 mensuelles, et un `restic check` tourne chaque semaine. Le mot de passe du dépôt restic et les clés du stockage objet sont conservés dans le gestionnaire de mots de passe de l'auteur. Le README d'exploitation liste ces éléments, sans leurs valeurs, et décrit la procédure de restauration. Celle-ci est testée avant le lancement depuis une machine qui n'a jamais eu accès au VPS.

### AD-21 — Exploitation [ADOPTED]

- **Binds:** NFR-7, NFR-8, NFR-9, exploitation
- **Prevents:** une panne silencieuse (site, worker, sauvegarde), des journaux sans limite ni durée, des dépendances et un système jamais mis à jour, et un hôte ouvert.
- **Rule:**
  - **La supervision.** Une route `GET /healthz` ne touche pas la base. Une sonde externe gratuite surveille `/` et `/healthz`. Des heartbeats externes (de type healthchecks.io) sont envoyés à la fin de chaque `backup` et de chaque `CheckVideoAvailability`, et leur absence alerte l'auteur par mail.
  - **Les journaux.** Tous les services écrivent sur la sortie standard. Le pilote Docker `json-file` les fait tourner (`max-size`, `max-file`), et ils sont conservés **14 jours**. En production, Monolog écrit en JSON, sans donnée personnelle hormis l'IP.
  - **Les mises à jour.** Renovate surveille `composer.json`, `importmap.php`, les Dockerfile et les images Compose. `composer audit` bloque la CI. L'image est reconstruite chaque semaine (AD-19). `unattended-upgrades` est actif sur le VPS.
  - **L'hôte.** SSH par clé seulement, et un pare-feu limité aux ports 22, 80 et 443. La clé de déploiement est dans les secrets de GitHub Actions. Le VPS est préparé par un script versionné (`ops/provision.sh` ou cloud-init), décrit dans le README d'exploitation.
  - **Le domaine** porte les enregistrements SPF, DKIM et DMARC du fournisseur de mail.

### AD-22 — Les en-têtes de sécurité sont posés en un seul endroit [ADOPTED]

- **Binds:** NFR-7, NFR-8, FR-14
- **Prevents:** un script inline ou une origine tierce ajoutés sans règle, et une politique de Referer qui ferait refuser la lecture par YouTube.
- **Rule:** Les en-têtes sont posés par un seul écouteur Symfony, et vérifiés par un test fonctionnel :
  - `Content-Security-Policy` avec `script-src 'self'`, un nonce par requête pour l'importmap d'AssetMapper, l'origine d'Umami et celles de l'API IFrame ;
  - `frame-src https://www.youtube-nocookie.com` ;
  - `object-src 'none'` et `frame-ancestors 'none'` ;
  - `Referrer-Policy: strict-origin-when-cross-origin`.

  Les templates ne contiennent aucun script inline ni attribut `on*`. Les `<template>` d'AD-11 restent autorisés.

## Consistency Conventions

| Concern | Convention |
| --- | --- |
| Langue | Le code, les identifiants, les tables et les routes internes sont en anglais. Les URL publiques, l'interface et les messages sont en français (NFR-10). Les commits sont en français (AGENTS.md). |
| Vocabulaire domaine → code | Modèle = `Model` · Marque = `Brand` · Type d'instrument = `InstrumentType` · Morceau = `Song` · Interprète = rôle `performer` d'un `Artist` · Musicien = rôle `musician` d'un `Artist` · Apparition = `Appearance` · Source = `Source` · Vidéo = `Video` · Signalement = `Report` · Vedette = `featuredRank` · Brouillon/publié = `draft`/`published`. |
| Nommage | Use cases : `{Verbe}{Objet}` en commande + `{Verbe}{Objet}Handler` (`PublishAppearance`). Événements au passé (`VideoBecameUnavailable`). Interfaces de repository : `{Agrégat}Repository` dans le domaine, `Doctrine{Agrégat}Repository` dans Infrastructure. Contrôleurs Stimulus en kebab-case (`layout`, `player`, `play-button`, `share-button`, `toast`, `modal`, `back-link`, `analytics`). Routes : `public_{entité}_{action}`, `admin_…`, `preview_…`. |
| Identifiants | UUID v7, générés par le domaine (`Symfony\Component\Uid`), typés par agrégat (`AppearanceId`). Jamais d'identifiant auto-incrémenté exposé. |
| Temps | Dates stockées en UTC (`DateTimeImmutable`), affichées en `Europe/Paris`. Horloge injectée via `Psr\Clock\ClockInterface`, et jamais de `new DateTime()` dans le domaine. |
| Timecode | Un entier, en secondes depuis le début de la vidéo. Affiché « à partir de m:ss » sous une heure, « h:mm:ss » au-delà. Le parseur du lien YouTube vit dans le domaine (`Video::fromShareUrl()`). Il couvre `youtube.com/watch`, `m.youtube.com`, `youtu.be`, `/shorts/` et `/live/`, ainsi que `t=`, `start=` et `#t=` en secondes ou au format `[Nh][Nm][Ns]`, et il ignore `si=`. |
| Tri | Les listes sont triées alphabétiquement, avec une collation française insensible aux accents. L'accueil trie les vedettes par `featuredRank`. |
| Textes | Tous les messages visibles (FR-8, FR-11, FR-19, NFR-9, toasts, back-office) vivent dans un seul catalogue, `translations/messages.fr.yaml`, dans le ton de la section Voice and Tone d'EXPERIENCE.md. Aucun texte d'interface n'est codé en dur dans un template ni dans un contrôleur JS. |
| Erreurs | Exceptions du domaine typées (`AppearanceNotFound`…), traduites en 404 ou 410 par la couche UI. Aucun message technique n'est montré au visiteur. |
| JavaScript | Modules ES natifs servis par AssetMapper, sans TypeScript ni étape de build. Chaque module porte `// @ts-check` et ses types en JSDoc, vérifiés en CI par `tsc --noEmit --checkJs`. Un contrôleur Stimulus par responsabilité. Contrat des événements : AD-11. Le lien « ← Liste » est rendu vers la liste non filtrée, puis réécrit par `back-link` avec la dernière URL de liste visitée (gardée en `sessionStorage`). Les URL de détail ne portent jamais de paramètre d'origine. Les animations ne sont déclarées que sous `prefers-reduced-motion: no-preference`. |
| Styles | Tailwind 4 (`symfonycasts/tailwind-bundle`), configuré en CSS par `@theme`, sans `tailwind.config.js`. Les jetons de DESIGN.md sont déclarés une seule fois en variables CSS. Ils alimentent Tailwind et le thème EasyAdmin, sans valeur de couleur codée en dur ailleurs. Les seuils `md` (768 px) et `lg` (1024 px) de Tailwind sont ceux d'EXPERIENCE.md. La police Inter [ASSUMPTION de l'UX] est auto-hébergée en woff2 par AssetMapper (`font-display: swap`, `preload` de la graisse principale), sans police tierce. L'aplat d'une carte typographique est calculé par une seule fonction Twig à partir de l'UUID de la fiche. |
| Tests | Tests unitaires du domaine et des use cases sur des repositories en mémoire. Foundry pour les données des tests fonctionnels et E2E (factories dans `tests/Factory/`), avec un jeu de démonstration pour le poste local. `WebTestCase` pour les pages et les codes HTTP (200, 301, 404, 410) et les en-têtes (AD-22). Playwright pour le lecteur : persistance pendant la navigation, Précédent et Suivant, restauration depuis le cache, absence d'autoplay à l'ouverture d'un lien partagé, redimensionnement sans rechargement, modale ouverte sans recouvrir la vidéo, panne réseau d'une visite. axe-core dans Playwright pour les contrôles RGAA automatisables. Lighthouse CI sur mobile (quatre catégories, seuil de 90) sur l'accueil, une page modèle et une page apparition. PHPStan au niveau maximal, PHP-CS-Fixer avec les règles Symfony, deptrac, `tsc --noEmit --checkJs` et `composer audit`. Tout ceci bloque la CI. |
| Open source (NFR-6) | Le dépôt contient `LICENSE` (MIT), `README.md` (présentation, démarche BMAD, lien vers `_bmad-output/`, pour SM-4), `CONTRIBUTING.md` (installation locale, règles de commit et de branche d'AGENTS.md, tests et lint exigés) et le README d'exploitation (AD-19 à AD-21). Toute dépendance a une licence compatible avec MIT. |
| Configuration | Variables d'environnement uniquement. `.env` versionné sans secret, valeurs réelles hors du dépôt (NFR-7). |

## Stack

| Name | Version |
| --- | --- |
| PHP | 8.5 |
| Symfony | 8.2 (sortie le 2026-11-28), puis chaque mineure jusqu'à la 8.4 LTS |
| FrankenPHP (via symfony-docker) | ≥ 1.11 |
| Caddy (service `proxy`) | 2.x, image officielle |
| PostgreSQL | 18 |
| Doctrine ORM | ^3 |
| EasyAdmin | ^5.10 |
| Symfony UX : Turbo, Stimulus, Live Components | versions compatibles avec la mineure Symfony retenue |
| AssetMapper + symfonycasts/tailwind-bundle (Tailwind 4, `binary_version` épinglée) | versions compatibles avec la mineure Symfony retenue |
| VichUploader ^3 + Flysystem + LiipImagine (extension PHP `gd` avec WebP) | dernières versions compatibles à l'installation |
| PHPUnit, Foundry, PHPStan, PHP-CS-Fixer, `deptrac/deptrac` ^4 | dernières versions compatibles à l'installation |
| Umami | ^3.5 |
| restic | dernière stable à l'installation |
| YouTube IFrame Player API, YouTube Data API v3 | services externes |
| Playwright, axe-core, Lighthouse CI (CI seulement) | dernières stables à l'installation |

## Structural Seed

### Déploiement et services externes

```mermaid
flowchart LR
    subgraph GH["GitHub (dépôt public)"]
        CI["Actions : tests, build"]
        GHCR["GHCR : image app"]
    end
    subgraph VPS["VPS unique (hébergeur à choisir)"]
        proxy["proxy<br/>Caddy · TLS · maintenance"]
        app["app<br/>FrankenPHP + Symfony"]
        worker["worker<br/>Messenger + Scheduler"]
        db[("database<br/>PostgreSQL 18<br/>app · umami")]
        umami["umami"]
        backup["backup<br/>restic"]
    end
    Visitor(("Visiteur")) --> proxy
    proxy --> app
    proxy --> umami
    Visitor -.iframe.-> YTP["YouTube IFrame Player<br/>(nocookie)"]
    CI --> GHCR
    CI -- "SSH deploy" --> VPS
    GHCR -- pull --> app
    app --> db
    app --> umami
    worker --> db
    umami --> db
    worker --> YTD["YouTube Data API v3"]
    worker --> Mail["Fournisseur mail<br/>transactionnel"]
    backup --> db
    backup --> B2["Stockage objet<br/>(Backblaze B2)"]
    Probe["Sonde + heartbeats<br/>externes"] --> proxy
```

Environnements : le poste local (symfony-docker, hot reload) et la production. Il n'y a pas de préproduction.

### Modèle de domaine

```mermaid
erDiagram
    BRAND ||--o{ MODEL : fabrique
    INSTRUMENT_TYPE ||--o{ MODEL : classe
    ARTIST ||--o{ SONG : "interprète de"
    ARTIST ||--o{ APPEARANCE : "musicien de"
    SONG ||--o{ APPEARANCE : contient
    MODEL ||--o{ APPEARANCE : "entendu dans"
    APPEARANCE ||--o{ SOURCE : "étayée par"
    MODEL }o--o{ IMAGE : "liste ordonnée (id)"
    BRAND }o--o{ IMAGE : "liste ordonnée (id)"
    APPEARANCE ||--o{ REPORT : "signalée par (id)"
```

La vidéo est un objet-valeur intégré à l'apparition, pas une table. La table d'historique des slugs et des traces de suppression (AD-10) est commune à tous les types et n'apparaît pas dans ce diagramme.

### Arborescence minimale

```text
src/
  Catalog/{Domain,Application,Infrastructure,UI}/
    Application/ReadModel/      # read models immuables (AD-9)
    Infrastructure/ReadModel/   # requêtes de lecture publique
    Infrastructure/Admin/       # contrôleurs EasyAdmin
  Media/{Domain,Application,Infrastructure,UI}/
  Feedback/{Domain,Application,Infrastructure,UI}/
  Identity/{Domain,Application,Infrastructure,UI}/
  Shared/                       # identifiants, horloge, bus
templates/
  layout.html.twig              # header, tab-bar, main > turbo-frame#content, footer, player, toast
  public/  preview/  admin/  components/
assets/
  controllers/                  # layout, player, player-contract.js, play-button, share-button, toast, modal, back-link, analytics
  styles/tokens.css             # jetons de DESIGN.md
translations/messages.fr.yaml
config/packages/                # workflow, messenger, scheduler, easy_admin…
ops/                            # provision.sh, Caddyfile du proxy, maintenance.html
tests/{Unit,Functional,E2E,Factory}/
compose.yaml  compose.override.yaml  compose.prod.yaml
LICENSE  README.md  CONTRIBUTING.md
```

## Capability → Architecture Map

| Capability / Area | Lives in | Governed by |
| --- | --- | --- |
| FR-1 à FR-7 : pages et listes du catalogue, accueil | `Catalog/UI` + `templates/public` via `PublishedCatalog` | AD-1, AD-4, AD-6, AD-9, AD-10, AD-18 |
| FR-8 : visibilité | `PublishedCatalog` (read models) | AD-8, AD-9 |
| FR-9, FR-10 : contenu d'une apparition, non sourcée | `Catalog/Domain` (Appearance, Source) | AD-3, AD-5 |
| FR-11 : lien d'une apparition | `/apparitions/{slug}`, `firstPublishedAt`, traces, 410 | AD-8, AD-10 |
| FR-12 à FR-14 : écoute, lecteur persistant | `layout`, `player`, `player-contract.js` | AD-1, AD-11, AD-12 |
| FR-15, FR-16 : partage, aperçu | `share-button`, `toast`, `PageMeta` | AD-11, AD-15, AD-18 |
| FR-17 à FR-19 : vidéo indisponible | `CheckVideoAvailability`, `RecordVideoAvailability`, `VideoChecker`, worker | AD-13, AD-14, AD-17 |
| FR-20 : accès réservé | pare-feu, voters | AD-7 |
| FR-21 à FR-26 : back-office | `Infrastructure/Admin` (EasyAdmin) → `command.bus` → use cases | AD-6, AD-8, AD-10, AD-14 |
| FR-24 : prévisualisation | `/apercu`, `PreviewCatalog`, `catalog_url()`, templates publics | AD-9, AD-10, AD-18 |
| FR-27 : images | module `Media`, composant Twig d'image, `/credits-photos` | AD-3, AD-16 |
| FR-28 : signalement | module `Feedback`, Live Component, `modal` | AD-12, AD-14, AD-17 |
| FR-29 : mesure d'audience | Umami, module JS `analytics`, port `AudienceStatistics` | AD-15 |
| NFR-1, NFR-4 : référencement, performance | rendu serveur, IFrame API chargée à la demande, WebP, Lighthouse CI | AD-1, AD-9, AD-11, AD-16, AD-18 |
| NFR-2 : accessibilité | templates, `player`, `modal`, axe-core | EXPERIENCE.md (Accessibility Floor), AD-11, AD-12, AD-16 |
| NFR-3 : mobile | `player-mobile`, seuils Tailwind | AD-12 |
| NFR-5 : URL | service de slug, historique, `catalog_url()` | AD-10 |
| NFR-6 : open source | `LICENSE`, `README.md`, `CONTRIBUTING.md` | Conventions (Open source), AD-19 |
| NFR-7 : sécurité | saisies publiques, en-têtes, secrets hors dépôt, hôte | AD-7, AD-17, AD-19, AD-21, AD-22 |
| NFR-8 : vie privée | Umami sans cookie, YouTube nocookie, purge, `DeleteReport`, `/vie-privee` | AD-12, AD-15, AD-17, AD-21 |
| NFR-9 : erreurs | pages d'erreur dans le frame, `proxy` et `maintenance.html` | AD-1, AD-19 |
| NFR-10 : langue | catalogue `messages.fr.yaml` | Conventions (Textes) |
| NFR-11 : plusieurs auteurs plus tard | use cases, voters, workflow | AD-6, AD-7, AD-8 |
| Exploitation | Compose, GHCR, restic, supervision, mises à jour | AD-19, AD-20, AD-21 |

## Deferred

Les écarts que cette spine introduit par rapport au PRD et à l'UX sont dans le compagnon [upstream-deltas.md](upstream-deltas.md).

- **Choix de l'hébergeur du VPS** (Hetzner, OVH, Scaleway) : à départager par un benchmark avant le premier déploiement. AD-19 garde l'architecture indépendante de ce choix.
- **Nom de domaine et DNS** : avant le premier déploiement.
- **Fournisseur de mail transactionnel** (offre gratuite, de type Brevo, hébergée de préférence dans l'UE puisque c'est un sous-traitant) et **stockage de sauvegarde** (B2 ou R2) : à choisir à la mise en place, derrière Symfony Mailer et restic.
- **Durée de conservation des signalements** : 12 mois par hypothèse (AD-17), à fixer **avant le lancement** avec la mention RGPD.
- **Traceurs du lecteur YouTube** : l'hôte nocookie et une mention sur `/vie-privee` sont retenus (AD-12). La conformité de cette approche aux recommandations de la CNIL est à confirmer avant le lancement.
- **Image Open Graph du modèle** : elle sera activée par un paramètre de `PageMeta` (AD-18) une fois la question ouverte 2 du PRD tranchée.
- **Double authentification de l'auteur** : à ajouter si le back-office s'ouvre à d'autres comptes (v2).
- **Interface des contributeurs v2** : un second tableau de bord EasyAdmin ou un éditeur sur mesure, à choisir en v2. AD-6, AD-7 et AD-8 laissent les deux possibilités ouvertes.
- **Recherche dans le site, archivage des sources citées, source typée avec niveau de certitude, données structurées JSON-LD, CDN, cache de page, déploiement sans coupure** : hors v1. Le cache de page est encadré par AD-9.
- **Spike du lecteur** : c'est la première story du front. Il doit valider le montage d'AD-1 (le frame `content` promu en visite, la mise à jour du titre et des métadonnées, `app:page-change`, les réponses d'erreur), Précédent et Suivant, la restauration depuis le cache, le redimensionnement sans rechargement, et la cohabitation avec le hot reload de FrankenPHP. S'il retient un autre montage, il réécrit AD-1 et AD-11 avant toute autre story du front.
