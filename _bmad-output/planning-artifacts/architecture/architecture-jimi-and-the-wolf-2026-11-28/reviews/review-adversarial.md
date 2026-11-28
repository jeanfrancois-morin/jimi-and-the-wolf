---
type: review
lens: adversarial (paires d'unités conformes mais incompatibles)
target: ../ARCHITECTURE-SPINE.md (status draft, 2026-11-28)
date: 2026-11-28
---

# Revue adversariale — Spine d'architecture Jimi and the Wolf

## Verdict

La spine fixe bien les invariants de haut niveau (un propriétaire du lecteur, une porte de visibilité, des use cases), mais elle laisse ouverts plusieurs **contrats d'interface** que deux stories honnêtes rempliront différemment. Les trous les plus graves touchent le montage Turbo (et donc les pages d'erreur et le déploiement), la concurrence entre le worker et le back-office sur la vidéo, et le contrat d'événements du lecteur, qui contredit la convention de nommage de la spine elle-même.

20 paires retenues : 3 critiques, 8 hautes, 7 moyennes, 2 basses. Les candidats écartés parce qu'un AD tranche déjà sont listés à la fin.

Les unités sont nommées comme des stories plausibles du futur découpage (le préfixe est indicatif).

---

## Critiques

### P-01 — Le montage de la « zone remplacée par Turbo » n'est pas fixé, et les événements de cycle de vie en dépendent

- **Unité A — FRONT-01 Spike du lecteur et layout.** Pour garder l'iframe hors de la zone remplacée, la story enveloppe le contenu dans `<turbo-frame id="content" data-turbo-action="advance">` (le motif noté au memlog). Les liens hors zone portent `data-turbo-frame="content"`. Le lecteur ne bouge jamais : AD-11 est respecté.
- **Unité B — MES-01 Mesure d'audience et navigation active.** Conformément à AD-15 et AD-11, `analytics.pageview()` et le recalcul de l'entrée de navigation active s'accrochent à `turbo:load`. Le titre de la page et la canonique viennent du bloc `PageMeta` du `<head>` (AD-18).
- **Divergence.** Une navigation de frame, même promue en visite (`advance`), a son propre cycle : l'événement fiable est `turbo:frame-load`, et la fusion du `<head>` (titre du document, canonique, `meta`) n'est pas celle d'une visite Drive (comportement à vérifier dans le spike selon la version de Turbo). B compte donc zéro page vue après la première, laisse l'onglet actif figé et un `<title>` périmé (défaut RGAA : le titre doit changer). À l'inverse, si A choisit Turbo Drive avec `data-turbo-permanent`, l'iframe est déplacée dans le DOM à chaque visite et se recharge, ce qu'AD-12 interdit. Les deux montages respectent la lettre d'AD-11 ; ils ne produisent pas les mêmes événements.
- **AD qui laisse passer.** AD-11 (« hors de la zone remplacée ») et AD-1 nomment l'objectif sans nommer le mécanisme ; AD-15 et AD-11 citent `turbo:load` comme s'il était garanti.
- **Correction proposée (AD-11, nouveau point « Le montage »).**
  > La zone de contenu est un unique `<turbo-frame id="content" data-turbo-action="advance">` placé dans `<main>` ; le lecteur, le toast, l'en-tête, la `tab-bar` et le pied de page sont hors de ce frame. Turbo Drive reste actif pour le premier chargement. Le layout émet un seul événement applicatif `app:page-change` (détail : URL, titre), déclenché à la fois sur `turbo:load` et sur `turbo:frame-load` du frame `content`, après mise à jour de `document.title` et des balises de `PageMeta` lues dans la réponse. `analytics`, le recalcul de la navigation active et `back-link` écoutent `app:page-change`, jamais `turbo:load` directement. Le spike valide ce montage ; s'il en retient un autre, il réécrit ce point avant toute autre story du front.

### P-02 — Les réponses d'erreur et de maintenance ne passent pas par le même chemin que les pages

- **Unité A — ERR-01 Pages d'erreur et page de maintenance.** La story fait un `public/maintenance.html` autonome (AD-1), servi par `handle_errors` de Caddy, et un template 500 sans base. Elle ajoute le contrôleur Stimulus sur `turbo:fetch-request-error`.
- **Unité B — OPS-01 Pipeline de déploiement.** Elle applique AD-19 à la lettre : `docker compose pull`, `doctrine:migrations:migrate`, `docker compose up -d`. `up -d` recrée le conteneur `app`.
- **Divergence.** Trois fuites, toutes conformes au texte :
  1. Caddy est embarqué dans FrankenPHP, donc dans le conteneur `app`. Pendant que `up -d` recrée ce conteneur, il n'y a plus de Caddy pour servir `handle_errors` : le visiteur reçoit une connexion refusée, et la promesse d'AD-1 (« y compris pendant un déploiement ») n'est pas tenue.
  2. `turbo:fetch-request-error` ne se déclenche que sur une erreur réseau. Une réponse HTTP 502/503 de Caddy, ou la page 500, est une réponse : Turbo la rend. Si elle ne contient pas le frame `content` (la page statique ne le contient pas), Turbo émet `turbo:frame-missing` et, selon la version et la gestion de cet événement, affiche « Content missing » dans le frame ou fait une visite complète, ce qui détruit le lecteur.
  3. Les migrations tournent alors que l'ancienne image sert encore le trafic et que l'ancien worker consomme encore : une migration destructrice (colonne renommée ou supprimée) casse l'ancien code pendant la fenêtre `migrate → up`, et le retour arrière « redéployer le SHA précédent » ramène un code qui ne connaît pas le nouveau schéma.
- **AD qui laisse passer.** AD-1 (niveaux d'erreur) et AD-19 (ordre du déploiement) sont écrits chacun pour soi ; aucun ne dit qui sert la page quand `app` est absent, ni ce que Turbo fait d'une réponse d'erreur sans frame, ni la compatibilité des migrations.
- **Correction proposée (AD-1 et AD-19 resserrés).**
  > AD-1 : chaque réponse HTML d'erreur (404, 410, 500, page de maintenance) contient le frame `content` avec son message, dans le même gabarit minimal que `maintenance.html`. Un contrôleur `turbo:frame-missing` du layout annule la visite par défaut (`event.preventDefault()`) et affiche le message de NFR-9 dans la zone de contenu ; il ne déclenche jamais de visite complète. `turbo:fetch-request-error` couvre l'absence de réponse.
  > AD-19 : la page statique de panne est servie par un point d'entrée qui survit au redémarrage de `app` (service `proxy` Caddy dédié devant `app`, ou équivalent), ou bien l'écart est accepté explicitement et le test Playwright « panne pendant un déploiement » est retiré. Toute migration est compatible avec la version N-1 de l'image (ajouts d'abord, suppressions et renommages dans une migration d'un déploiement ultérieur) ; le retour arrière ne joue jamais de migration descendante. Le déploiement arrête le `worker` avant `migrate` et le redémarre avec la nouvelle image.

### P-03 — Un contrôle de disponibilité appliqué à la mauvaise vidéo, et une disponibilité effacée par une simple édition

- **Unité A — VID-02 Vérification quotidienne (worker).** `CheckVideoAvailability` charge les apparitions par lots de 50, appelle `videos.list` (quelques secondes), puis écrit pour chaque `AppearanceId` le résultat reçu. Seul ce use case écrit la disponibilité (AD-13).
- **Unité B — BO-05 Remplacer la vidéo / modifier une apparition.** Le formulaire EasyAdmin envoie `ReplaceVideo` ou `ModifyAppearance`, qui reconstruit l'objet-valeur `Video` à partir du lien collé : la vidéo repart en `unchecked` (AD-13, « une vidéo saisie ou remplacée démarre en `unchecked` »).
- **Divergence.**
  1. Si l'auteur remplace la vidéo X par Y pendant que le lot du worker est en vol, le worker écrit « X indisponible » sur l'apparition qui porte désormais Y. Doctrine calcule le changeset par colonne : l'`id` YouTube n'est pas écrasé, mais la disponibilité `unavailable` est posée sur Y, `VideoBecameUnavailable` part, l'auteur reçoit un mail faux, et `listening()` coupe l'écoute d'une vidéo saine.
  2. Si B reconstruit `Video` à chaque enregistrement, corriger le timecode ou l'anecdote remet une vidéo `unavailable` en `unchecked` : l'alerte du tableau de bord disparaît sans remplacement, et le contrôle suivant émet un second `VideoBecameUnavailable` pour la même panne (second mail). Une autre story B, qui ne reconstruit `Video` que si l'id change, est tout aussi conforme.
- **AD qui laisse passer.** AD-13 dit qui écrit, pas sur quelle vidéo porte l'écriture ; AD-3 fait de `Video` un objet-valeur sans dire ce qui est « remplacer ».
- **Correction proposée (AD-13, point « L'écriture » resserré).**
  > Le résultat d'un contrôle est porté par la commande `RecordVideoAvailability(appearanceId, youtubeId, result, checkedAt)` ; le handler l'ignore si l'`youtubeId` courant de l'apparition diffère de celui contrôlé. `Appearance` porte un verrou optimiste (colonne `version`), et les handlers du worker rejouent une fois en cas de conflit. « Remplacer la vidéo » signifie changer l'`youtubeId` : c'est le seul cas qui remet la disponibilité à `unchecked`. Changer le timecode ou tout autre champ conserve la disponibilité. Le formulaire d'apparition n'envoie jamais la disponibilité.

---

## Hautes

### P-04 — `player:play` contredit la convention de préfixe, et sa charge utile n'est pas fixée

- **Unité A — PLY-02 Bouton d'écoute (`play-button`).** La convention JavaScript dit : « les échanges entre contrôleurs passent par des événements DOM, préfixés par le contrôleur émetteur ». La story utilise `this.dispatch('play', { detail: { appearanceId } })`, que Stimulus préfixe automatiquement : l'événement s'appelle `play-button:play`. Elle le dispatche sur son élément, dans la zone de contenu.
- **Unité B — PLY-01 Contrôleur `player`.** AD-11 nomme la commande `player:play` (préfixe du destinataire, pas de l'émetteur). Le contrôleur écoute `player:play` sur son propre élément, placé après `<main>`, et attend dans `detail` `youtubeId`, `start` et l'élément `<template>` des métadonnées.
- **Divergence.** Le nom (`play-button:play` contre `player:play`), la cible d'écoute (l'élément du lecteur n'est pas un ancêtre du bouton, donc il ne reçoit jamais l'événement), et la charge (A n'envoie qu'un identifiant ; B attend la vidéo, le timecode et le template). Même chose pour `toast:show`, qui est émis par `share-button`.
- **AD qui laisse passer.** AD-11 contre la convention « JavaScript » : elles se contredisent. AD-11 dit seulement que `player:play` « référence l'apparition ».
- **Correction proposée (AD-11, point « Les commandes », et convention JavaScript).**
  > Les événements d'état sont préfixés par leur émetteur (`player:state`) ; les commandes sont préfixées par leur destinataire (`player:play`, `player:pause`, `player:close`, `toast:show`) et émises avec `this.dispatch(name, { prefix: '<destinataire>', target: window })`. Le destinataire les écoute sur `window` (`player:play@window->player#play`). `player:play` porte `detail = { appearanceId, youtubeId, start, template }`, où `template` est l'élément `<template data-player-meta>` frère du bouton, que le lecteur clone immédiatement. `player:state` porte `detail = { status, appearanceId }`. Ces deux formes sont typées en JSDoc dans `assets/controllers/player-contract.js`, seul fichier importé par les deux côtés.

### P-05 — La forme de ce que rend `PublishedCatalog` n'est pas fixée, et l'image traverse les modules

- **Unité A — CAT-02 Page modèle.** `PublishedCatalog::modelBySlug()` renvoie l'agrégat `Model` ; le contrôleur passe ensuite les `AppearanceId` à d'autres méthodes du port, et le template appelle `appearance.listening()` (AD-13) puis rend l'image à partir de l'`ImageId` en demandant l'`Image` au composant Twig.
- **Unité B — MED-02 Crédits photos et composant d'image.** `/credits-photos` liste « via `PublishedCatalog` » (AD-16) les images publiables des fiches visibles : l'implémentation Doctrine du port joint les tables de `Catalog` et de `Media` en une requête, et renvoie des lignes plates.
- **Divergence.** A renvoie des agrégats (références par identifiant seulement, donc N+1 requêtes ou un composant Twig qui interroge un repository de `Media`, interdit par AD-9 et la règle des couches) ; B renvoie des modèles de lecture plats et fait la jointure inter-modules qu'AD-3 dit vouloir empêcher. `PreviewCatalog`, s'il est écrit par une troisième story, peut choisir encore une autre forme, alors qu'il doit « rendre les mêmes templates ».
- **AD qui laisse passer.** AD-9 (une porte, sans forme de sortie), AD-3 (pas de jointure inter-modules, sans exception pour la lecture), AD-16.
- **Correction proposée (AD-9, nouveau paragraphe).**
  > `PublishedCatalog` et `PreviewCatalog` implémentent une même interface `CatalogReader` et renvoient uniquement des modèles de lecture immuables (`ModelPage`, `AppearanceRow`, `ImageView`…) définis dans `Catalog/Application/ReadModel/`, jamais des agrégats. Chaque modèle de lecture porte déjà les valeurs dérivées (`listening`, `isPublishable`, crédit, licence, URL). Les requêtes de lecture publique sont le seul endroit où une jointure SQL entre tables de modules différents est permise ; elles vivent dans `Catalog/Infrastructure/ReadModel/` et lisent les tables de `Media` en lecture seule. Le composant Twig d'image reçoit un `ImageView`, jamais un `ImageId`.

### P-06 — Le script Umami et le retrait du marqueur cassent l'historique de Turbo

- **Unité A — MES-01 Module `analytics`.** La story charge le script Umami avec sa configuration par défaut, et appelle `analytics.pageview()` à chaque changement de page (AD-15).
- **Unité B — PAR-02 Marqueur à l'arrivée.** Après la visite comptée, elle retire `?via=partage` par `history.replaceState(null, '', urlSansMarqueur)` (AD-15 dit `history.replaceState`).
- **Divergence.** Par défaut, le traceur Umami compte lui-même les pages vues et écoute `pushState` et `replaceState` : chaque navigation est comptée deux fois, et le retrait du marqueur crée une troisième page vue sans provenance. Par ailleurs, `replaceState(null, …)` efface l'état `turbo` (identifiant de restauration) de l'entrée d'historique : au retour sur cette entrée, Turbo ne sait plus la restaurer (selon la version, rien ne se passe ou la page est rechargée en entier, ce qui coupe la lecture). Enfin, si B retire le marqueur dans un `connect()` Stimulus, il passe avant `turbo:load` et la visite n'est jamais attribuée au partage.
- **AD qui laisse passer.** AD-15 (« retiré par `history.replaceState` » sans préciser l'état conservé, ni le suivi automatique d'Umami, ni l'ordre d'exécution entre deux contrôleurs).
- **Correction proposée (AD-15, point « Le marqueur »).**
  > Le script Umami est chargé avec `data-auto-track="false"` : seules les pages vues envoyées par `analytics` comptent. `analytics` est le seul à lire et à retirer `?via=partage` : dans le gestionnaire de `app:page-change` (P-01), il envoie la page vue avec la provenance, puis appelle `history.replaceState(history.state, '', url)` en conservant l'état de Turbo. Aucun autre code n'appelle `history.pushState` ou `history.replaceState`.

### P-07 — « Distribués après le commit » se construit de deux façons, qui doublent ou perdent les mails

- **Unité A — VID-03 Alerte d'indisponibilité.** Les agrégats accumulent leurs événements ; le handler du use case, après `flush()`, appelle `$eventBus->dispatch()` pour chaque événement libéré.
- **Unité B — FB-01 Signalement.** Un listener Doctrine `postFlush` collecte les événements de toutes les entités de l'unité de travail et les envoie sur le transport Doctrine.
- **Divergence.** Si les deux mécanismes coexistent (ils sont tous deux conformes), un même `VideoBecameUnavailable` part deux fois : deux mails, alors qu'AD-14 veut empêcher les doublons. Si seul `postFlush` est utilisé hors transaction, un plantage entre le commit et l'insertion du message perd l'alerte. La spine ne dit pas non plus si les commandes passent par un bus Messenger avec le middleware `doctrine_transaction`, ou si EasyAdmin appelle le handler directement : de ce choix dépend la frontière de la transaction.
- **AD qui laisse passer.** AD-14 (« après le commit par Messenger, sur un transport asynchrone Doctrine ») et AD-6 (« une commande et un handler »).
- **Correction proposée (AD-14 resserré).**
  > Les commandes passent par un bus Messenger synchrone `command.bus` muni du middleware `doctrine_transaction`. Un seul middleware, placé après lui, collecte les événements des agrégats enregistrés pendant la commande et les envoie sur `event.bus` routé vers le transport Doctrine `async` ; l'insertion du message a lieu dans la même transaction que les écritures (boîte d'envoi). Aucun handler et aucun listener Doctrine n'envoie d'événement du domaine lui-même. Chaque handler de mail est idempotent sur l'identifiant de l'événement.

### P-08 — Un lien partagé qui passe de 200 à 404 quand le modèle est dépublié, et « a été publiée » n'est stocké nulle part

- **Unité A — BO-03 Publier et dépublier (workflow).** Les places `draft` et `published`, les transitions `publish` et `unpublish` (AD-8). Rien d'autre n'est stocké.
- **Unité B — CAT-06 Page apparition et 410.** AD-10 : 410 « pour une apparition dépubliée ou tracée », 404 pour « un brouillon jamais publié ». B lit le statut via `PublishedCatalog`.
- **Divergence.** B ne peut pas distinguer un brouillon dépublié d'un brouillon jamais publié : le workflow de A ne laisse aucune trace de la première publication. Et sous la cascade d'AD-9, une apparition `published` dont le modèle ou la marque passe en brouillon n'est plus visible, mais elle n'est ni dépubliée ni tracée : selon AD-10 elle répond 404, alors que son lien a été partagé. Enfin, le 410 exige de lire une apparition non visible, ce que `PublishedCatalog` exclut par construction et qu'aucun contrôleur public n'a le droit de faire autrement.
- **AD qui laisse passer.** AD-8 (aucun horodatage), AD-9 (cascade), AD-10 (410 défini sur le statut propre de l'apparition).
- **Correction proposée (AD-8 et AD-10).**
  > AD-8 : `Brand`, `Model` et `Appearance` portent `firstPublishedAt`, posé par la première transition `publish` et jamais effacé.
  > AD-10 : une URL `/apparitions/{slug}` répond 410 dès que l'apparition a un `firstPublishedAt` (ou une trace) et n'est pas visible au sens d'AD-9, quelle que soit la raison (dépubliée, modèle ou marque dépubliés, supprimée). `PublishedCatalog` expose `goneAppearance(slug): ?GoneAppearanceView` (liens vers le modèle et le morceau seulement s'ils sont visibles) ; c'est la seule lecture publique d'une apparition non visible.

### P-09 — « Renommer » a deux sens, et le slug d'une apparition ne suit pas son modèle

- **Unité A — BO-02 Modifier un modèle.** Le formulaire modifie le nom du modèle par `ModifyModel` ; le slug ne bouge pas, puisque seul « renommer » le change (AD-10). `RenameModel` est une action séparée, qui édite le slug.
- **Unité B — BO-06 Renommer.** `RenameModel` change le nom, régénère le slug par le service du domaine et écrit l'historique. B en déduit que changer le modèle ou le morceau d'une apparition (via `ModifyAppearance`) doit aussi régénérer son slug, puisqu'il « dérive du modèle et du morceau ».
- **Divergence.** Avec A, un modèle renommé « Les Paul Custom » garde le slug `les-paul-standard` à vie. Avec B, `ModifyAppearance` change un slug sans passer par « renommer », ce qu'AD-10 interdit ; et si B s'abstient, une apparition déplacée vers une SG garde le slug `les-paul-…-crossroads`. Personne ne dit si renommer un modèle ou un morceau renomme en cascade les apparitions qui en dérivent (et écrit leur historique), ni si le slug est attribué à la création en brouillon ou à la première publication (réservation de slugs par des brouillons abandonnés).
- **AD qui laisse passer.** AD-10 (« ne change que par le use case renommer », « dérive du modèle et du morceau »), AD-6.
- **Correction proposée (AD-10, paragraphe slug).**
  > Le slug est attribué à la création. Changer le nom d'une fiche est le use case `Rename{Fiche}` et lui seul ; il régénère le slug. Tant que la fiche n'a jamais été publiée (`firstPublishedAt` nul), l'ancien slug n'est pas historisé. Le slug d'une apparition est figé à sa création : ni le renommage de son modèle ou de son morceau, ni un changement de modèle ou de morceau ne le modifient (le slug est un identifiant lisible, pas un titre). Seul `RenameAppearance`, explicite, le régénère.

### P-10 — Deux propriétaires possibles pour le lien entre une fiche et ses images

- **Unité A — MED-01 Envoi d'images.** L'`Image` (Media) porte `subjectType` et `subjectId` : c'est le moyen simple de lister « les images du modèle X » et de les supprimer avec leur sujet.
- **Unité B — BO-02 Fiche modèle.** Le `Model` porte une liste ordonnée d'`ImageId` (le memlog dit « Catalog → ImageId ») ; la première est l'image principale et l'image Open Graph.
- **Divergence.** Deux stories conformes à AD-3 (références par identifiant) installent deux sources de vérité pour la même relation, avec des ordres différents ; « son image » (FR-1) et « l'image publiable du modèle » (AD-18) ne désignent pas la même. La suppression d'une image utilisée par une fiche publiée n'est encadrée par aucune règle d'AD-6 : la page référence un `ImageId` disparu.
- **AD qui laisse passer.** AD-3 (le sens de la référence Catalog–Media n'est pas fixé dans la spine, seulement au memlog), AD-6 (règles de suppression muettes sur `Image`), AD-16.
- **Correction proposée (AD-3 et AD-16).**
  > `Brand` et `Model` possèdent la relation : une liste ordonnée d'`ImageId`, modifiée par leurs use cases. `Image` ne connaît pas ses sujets. L'image principale (page, carte, Open Graph) est la première image publiable de la liste. Supprimer une image référencée par une fiche est refusé ; un `ImageId` orphelin s'affiche comme `photo-placeholder`.

### P-11 — Le schéma des URL d'aperçu et la génération des liens dans les templates partagés

- **Unité A — CAT-02 Templates publics.** Les templates utilisent `path('public_model_show', { slug })`, conforme à la convention de routes.
- **Unité B — BO-04 Prévisualisation.** AD-9 : mêmes templates, et les liens vers des fiches en brouillon pointent vers `/apercu/…`. B crée `/apercu/appearance/{id}` (l'UUID, parce qu'un brouillon est cherché par identifiant depuis EasyAdmin).
- **Divergence.** Les templates de A ne savent pas produire une URL d'aperçu ; B doit soit dupliquer les templates (contraire à AD-9), soit post-traiter le HTML. Le schéma `/apercu/…` n'est pas dans le tableau figé d'AD-10, donc deux stories choisissent l'UUID ou le slug, l'anglais ou le français. Le `<template>` du lecteur (AD-11) porte une « URL canonique de l'apparition » qui, en aperçu, pointe vers une page 404.
- **AD qui laisse passer.** AD-9, AD-10 (schéma muet sur `/apercu`), convention Nommage (routes).
- **Correction proposée (AD-10, ligne de tableau, et AD-9).**
  > Aperçu : `/apercu` suivi exactement du chemin public (`/apercu/apparitions/{slug}`, `/apercu/instruments/{slug}`…). Les templates ne génèrent jamais d'URL de fiche par `path()` : ils appellent la fonction Twig unique `catalog_url(view)`, qui produit l'URL publique, ou l'URL `/apercu/…` si le rendu est un aperçu et la fiche non visible. L'URL de partage et la canonique sont toujours l'URL publique.

---

## Moyennes

### P-12 — « Le bouton lit l'état courant à sa connexion » : par quel canal ?

- **Unité A — PLY-01 `player`.** L'état n'existe que sous forme d'événements `player:state`, émis aux transitions.
- **Unité B — PLY-02 `play-button`.** À sa connexion après une navigation, le bouton lit l'état par un outlet Stimulus vers `#player`, ou par un attribut `data-player-status` lu sur `<html>`, ou en émettant une requête `player:state-request`.
- **Divergence.** Trois mécanismes, chacun conforme ; A n'en fournit aucun, et un bouton connecté après la dernière transition reste à l'état « repos » alors que sa piste joue. Le cache de Turbo restaure aussi un instantané où un autre bouton porte encore l'état « en cours ».
- **AD qui laisse passer.** AD-11, point « L'état ».
- **Correction proposée.**
  > `player` reflète en permanence son état sur `<html>` (`data-player-status`, `data-player-appearance`) en plus d'émettre `player:state`. Un bouton lit ces attributs dans `connect()` et efface tout état « en cours » qu'il porterait. Avant la mise en cache de Turbo (`turbo:before-cache`), les boutons retirent leur état « en cours ».

### P-13 — « 48 h d'échecs consécutifs » : quel horodatage, et un mail ou pas ?

- **Unité A — VID-02 Vérification.** Elle met à jour « la dernière vérification » de chaque vidéo à chaque tentative, réussie ou non (c'est la dernière vérification).
- **Unité B — BO-07 Tableau de bord.** Il calcule « vérification en panne » comme une requête sur l'état courant (AD-13) : `now - max(dernière vérification) > 48 h`.
- **Divergence.** Avec A, B ne voit jamais la panne. Le texte dit aussi que les échecs « déclenchent l'alerte », alors que les alertes sont des requêtes : un mail part-il ? AD-14 ne prévoit de mail qu'aux transitions d'événements, et rien n'émet d'événement de panne.
- **AD qui laisse passer.** AD-13, points « L'échec technique » et « Le tableau de bord ».
- **Correction proposée.**
  > Chaque vidéo porte `lastSuccessfulCheckAt` (seule une réponse lisible le met à jour) ; les échecs techniques sont journalisés, mais n'écrivent rien sur la vidéo. « Vérification en panne » est la requête `max(lastSuccessfulCheckAt) < now - 48 h` sur les vidéos d'apparitions visibles. Le passage de cette requête de faux à vrai est détecté par la tâche planifiée, qui émet `AvailabilityCheckBroke` une seule fois (mail), puis `AvailabilityCheckRecovered`.

### P-14 — Le signal d'échec du lecteur : route, synchronisme et clé de dédoublonnage

- **Unité A — PLY-04 Échec côté lecteur.** `player` envoie un `POST /api/appearances/{id}/playback-failure` ; le contrôleur appelle le use case en synchrone, qui interroge YouTube dans la requête HTTP.
- **Unité B — VID-02 Vérification.** Le dédoublonnage « par vidéo » se fait sur l'`youtubeId`, via le `lastCheckedAt` en base.
- **Divergence.** A crée un préfixe `/api` qu'AD-1 exclut, absent du schéma d'AD-10, et fait dépendre une réponse publique d'un appel à YouTube (latence, quota). A dédoublonne par `AppearanceId` (ce qu'il reçoit), B par `youtubeId` : deux apparitions qui partagent la vidéo d'un concert produisent deux contrôles ou un seul selon la story.
- **AD qui laisse passer.** AD-13 (« vérification immédiate »), AD-17 point 2, AD-10 (schéma figé sans route technique pour le signal).
- **Correction proposée.**
  > Le signal est `POST /_signal/lecture` (ajout à la ligne « Technique » d'AD-10), corps `appearanceId`, réponse `204` sans contenu dans tous les cas. Le contrôleur envoie `CheckVideoAvailability(youtubeId)` sur le transport asynchrone ; « immédiate » signifie « au prochain message traité par le worker ». La fenêtre de 10 minutes est un RateLimiter clé `youtubeId`, distinct du RateLimiter par IP.

### P-15 — La mise en vedette : où, dans quel ordre, et dans quelles limites

- **Unité A — BO-08 Mettre en vedette.** `FeatureModel` et `FeatureSong` posent un booléen `featured` sur l'agrégat.
- **Unité B — CAT-07 Accueil.** Le carrousel montre « de 5 à 10 modèles » dans un ordre choisi par l'auteur ; B attend un rang et une sélection bornée.
- **Divergence.** A n'a pas d'ordre ni de bornes ; si l'auteur met 12 modèles en vedette, ou si la dépublication d'une marque en fait tomber 4 hors de la visibilité, B montre 12 ou 4 modèles, ou tronque arbitrairement. Un morceau en vedette sans apparition visible (un morceau n'a pas de statut) est filtré, ou pas, selon la story.
- **AD qui laisse passer.** AD-6 (cite « mettre en vedette » sans la forme), AD-9.
- **Correction proposée (AD-6 ou nouvel AD court).**
  > La vedette est un rang entier facultatif `featuredRank` sur `Model` et `Song`, posé par `Feature{Fiche}` et retiré par `Unfeature{Fiche}`. L'accueil affiche, via `PublishedCatalog`, les fiches visibles ayant un rang, triées par rang, au plus 10. Le tableau de bord signale (requête) moins de 5 modèles en vedette visibles. Aucune borne n'est imposée à l'écriture.

### P-16 — La modale de signalement : `<dialog>` natif ou couche maison

- **Unité A — FB-01 Modale « Apporter une précision ».** Elle utilise `<dialog>.showModal()`, qui donne gratuitement le piège du focus, Échap et le retour du focus qu'exige EXPERIENCE.md.
- **Unité B — PLY-01 `player`.** Il compte sur AD-12 : rien ne recouvre l'iframe, et le voile s'arrête au bord de `player-bar`.
- **Divergence.** `showModal()` place la modale dans la couche supérieure, son `::backdrop` couvre tout le viewport et rend le reste du document inerte, lecteur compris. La règle d'AD-12 est violée par un mécanisme que la story A choisit pour respecter l'accessibilité. Une story conforme à AD-12 doit écrire son propre piège à focus.
- **AD qui laisse passer.** AD-12 décrit le résultat sans exclure le mécanisme ; AD-1 autorise le Live Component pour la modale sans dire où il est monté.
- **Correction proposée (AD-12, point « La visibilité »).**
  > Les modales n'utilisent ni `showModal()` ni la couche supérieure : elles sont rendues dans la zone de contenu, avec un voile en `position: fixed` borné par `bottom: var(--player-reserved-height)`, et un contrôleur Stimulus `modal` unique qui gère le focus, Échap et l'attribut `inert` posé sur la zone de contenu seulement, jamais sur le lecteur.

### P-17 — La création à la volée : une commande ou deux

- **Unité A — BO-09 Artistes.** `CreateArtist` est un use case autonome ; le champ « Musicien » du formulaire d'apparition l'appelle en AJAX, puis sélectionne l'artiste créé.
- **Unité B — BO-05 Apparition.** `CreateAppearance` accepte `musician: ArtistId|NewArtist` et crée l'artiste dans la même transaction.
- **Divergence.** Deux formes de commande incompatibles pour le même formulaire. Avec A, abandonner le formulaire laisse des artistes et morceaux orphelins ; un morceau créé à la volée avant son interprète (lui aussi à la volée) ne peut pas calculer son slug de collision (`crossroads-cream`), qui dépend de l'interprète.
- **AD qui laisse passer.** AD-6 (« création à la volée » sans contrat), AD-10.
- **Correction proposée (AD-6).**
  > La création à la volée appelle le use case autonome de la fiche (`CreateArtist`, `CreateSong`) au moment où l'auteur la valide dans le champ, avant l'enregistrement de l'apparition. Un morceau ne se crée qu'avec un interprète déjà existant. Les fiches sans apparition ne sont pas visibles (AD-9) ; aucun nettoyage automatique n'est prévu.

### P-18 — Un cache HTTP qui survit à une dépublication en cascade

- **Unité A — PERF-01 Lighthouse.** Pour tenir le seuil de 90, la story ajoute un cache HTTP partagé (`Cache-Control: public, s-maxage`) sur les pages publiques, invalidé par des handlers de `AppearancePublished` et `AppearanceUnpublished`.
- **Unité B — BO-03 Dépublier une marque.** La transition `unpublish` d'une marque émet `BrandUnpublished`, et la cascade d'AD-9 rend invisibles ses modèles et apparitions sans aucun événement sur eux.
- **Divergence.** Les pages des apparitions de la marque restent servies depuis le cache : un brouillon est exposé, contre FR-8.
- **AD qui laisse passer.** AD-9 (cascade sans événements), AD-14, absence de règle de cache.
- **Correction proposée (AD-9).**
  > En v1, aucune page publique n'est mise en cache partagé côté serveur (`Cache-Control: private, no-cache` pour le HTML) ; seuls les fichiers versionnés d'AssetMapper et les variantes d'images sont mis en cache longue durée. Un cache de page ne s'ajoute que par un AD qui l'invalide sur toute transition de statut de `Brand`, `Model` et `Appearance`.

---

## Basses

### P-19 — Les timecodes au-delà d'une heure

- **Unité A — DOM-02 `Video::fromShareUrl()`.** Elle couvre `t=` en secondes et le format `1m30s`, comme l'énumère la convention.
- **Unité B — CAT-06 Affichage « à partir de m:ss ».** Un concert filmé de deux heures, solo à 1 h 12 min.
- **Divergence.** `t=1h12m3s` est refusé par A ou mal lu ; B affiche « 72:03 » ou « 1:12:03 » selon la story.
- **AD qui laisse passer.** Convention Timecode.
- **Correction proposée.**
  > Le parseur accepte `t=` et `start=` en secondes ou au format `[Nh][Nm][Ns]`, ainsi que `#t=`. L'affichage est `m:ss` sous une heure et `h:mm:ss` au-delà.

### P-20 — Le slug des types d'instrument et le filtre inconnu

- **Unité A — DATA-01 Liste de référence.** Les `InstrumentType` sont insérés par une migration avec des slugs écrits à la main (`basse`, `guitare-electrique`).
- **Unité B — CAT-03 Liste des modèles.** Elle suppose les slugs produits par le service unique (AD-10), et répond 404 à `?type=inconnu`, quand une autre lecture ignorerait le paramètre.
- **Divergence.** Deux sources de slugs et deux réponses à un filtre invalide.
- **AD qui laisse passer.** AD-10 (le service unique vise les fiches ; `InstrumentType` n'est pas un agrégat).
- **Correction proposée.**
  > Les slugs d'`InstrumentType` sont des constantes de la liste de référence, versionnées par migration, hors du service de slug. Un `?type=` inconnu répond 404 ; un `?type=` vide redirige en 301 vers `/instruments`.

---

## Candidats écartés (un AD tranche déjà)

- Deux composants qui pilotent YouTube, ou un lecteur dans un Live Component : AD-1 et AD-11 l'interdisent explicitement.
- Lecture automatique depuis un paramètre d'URL ou une restauration du cache : AD-11, point « Les commandes ».
- Rôle d'artiste stocké contre rôle déduit, ou deux fiches pour un artiste solo : AD-4.
- Statut porté par `Song` ou `Artist` : AD-8.
- Disponibilité vidéo prise en compte dans la visibilité : AD-9 et AD-13.
- Messages de FR-19 calculés différemment par la page, la tracklist et le lecteur : AD-13, `Appearance::listening()` (sous réserve de P-05 sur la forme du modèle de lecture).
- Chaînes de 301 après plusieurs renommages : AD-10 réécrit l'historique.
- Mail envoyé par un use case : AD-14.
- `?via=partage` écrit dans le HTML ou utilisé en canonique : AD-15 et AD-10.
- Image sans crédit publiée par un template : AD-16, composant unique.
- Signalement d'une apparition supprimée : AD-3 (« apparition retirée »).
- Durée de conservation lue à deux endroits : AD-17, paramètre unique.
