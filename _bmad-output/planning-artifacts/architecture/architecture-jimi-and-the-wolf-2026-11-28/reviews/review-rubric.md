# Relecture selon la grille — ARCHITECTURE-SPINE.md

- **Objet :** `ARCHITECTURE-SPINE.md` (draft du 2026-11-28), AD-1 à AD-20
- **Références :** `.memlog.md` (décisions validées), `prd.md` (FR-1 à FR-29, NFR-1 à NFR-11)
- **Périmètre :** grille en 7 points. Les décisions marquées validées dans le memlog ne sont pas remises en cause, seule leur formulation l'est. Les versions n'ont pas été revérifiées sur le web.

## Verdict

La spine est solide sur le domaine, la visibilité, le lecteur et les saisies publiques. Elle est en revanche incomplète sur l'enveloppe opérationnelle. Elle contient aussi trois mécanismes qui ne tiennent pas tels qu'ils sont écrits : la clé des sauvegardes n'existe que sur le VPS, la page de maintenance est servie par un Caddy qui s'arrête pendant le déploiement, et EasyAdmin enfreint la règle des couches. Enfin, le mécanisme de la « zone remplacée par Turbo » n'est pas fixé, alors que quatre AD en dépendent. Sous réserve de ces corrections, elle peut servir de contrat aux epics.

Bilan : 1 critique, 5 haut, 13 moyen, 9 bas.

---

## Critique

### C-1 — Les sauvegardes sont illisibles si le VPS disparaît (AD-20, AD-19)

**Constat.** AD-19 dit que tous les secrets, dont l'accès au stockage de sauvegarde et donc le mot de passe du dépôt restic, viennent d'un fichier qui n'existe que sur le VPS. Si le VPS est perdu, ce qui est précisément le scénario visé par AD-20, ce mot de passe est perdu avec lui. Les sauvegardes chiffrées ne peuvent alors plus être déchiffrées. La règle ne protège donc pas contre ce que son champ Prevents annonce.

**Correction.** Ajouter à AD-20 : « Le mot de passe du dépôt restic, les clés du stockage objet et une copie du fichier d'environnement de production sont aussi conservés hors du VPS, dans le gestionnaire de mots de passe de l'auteur. Le test de restauration d'avant le lancement se fait depuis une machine qui n'a jamais eu accès au VPS, à partir de ces seuls éléments. » Lister ces éléments dans le README d'exploitation, sans leurs valeurs.

---

## Haut

### H-1 — La page de maintenance ne peut pas être servie pendant un déploiement (AD-1, AD-19)

**Constat.** AD-1 promet que « Caddy sert une page statique autonome (`handle_errors`) » quand l'application ne répond pas, « y compris pendant un déploiement ». Or Caddy est embarqué dans FrankenPHP, donc dans le conteneur `app`. Pendant `docker compose up -d`, ce conteneur est recréé et plus rien n'écoute sur 80 et 443. Le premier chargement d'une page échoue au niveau du navigateur. Le gestionnaire `turbo:fetch-request-error` ne couvre que les navigations Turbo. Le même manque laisse ouvertes deux autres questions, que la spine ne tranche pas : qui expose Umami au navigateur (le diagramme dessine `Visitor --> umami`), et qui termine TLS pour Umami.

**Correction.** Ajouter un service Compose `proxy` (image Caddy officielle), seul à publier les ports 80 et 443 :
- TLS automatique par ACME et HSTS ;
- le domaine principal vers `app` en HTTP interne ;
- un sous-domaine de mesure vers `umami` ;
- `handle_errors` pour les codes 502, 503 et 504, avec `maintenance.html` monté dans `proxy`.

Côté Symfony, `framework.trusted_proxies` pointe sur `proxy`, et le RateLimiter de AD-17 lit la vraie IP. Mettre à jour AD-1, la liste des services de AD-19, le diagramme de déploiement et l'arborescence (`public/maintenance.html` devient un fichier de `proxy`). Si l'on refuse ce service, reformuler AD-1 pour ne promettre la page statique qu'en cas d'erreur PHP ou de base indisponible, et inscrire la coupure pendant le déploiement dans Deferred.

### H-2 — L'enveloppe opérationnelle est en grande partie passée sous silence (AD-19, AD-20, Deferred)

**Constat.** La spine décide l'image, le déploiement, les secrets et les sauvegardes. Elle ne dit rien de :
- **la supervision** : aucune sonde de disponibilité, aucune politique de redémarrage des conteneurs, aucune alerte si `backup` échoue ou si le worker s'arrête ;
- **les journaux** : où ils vont, comment ils tournent, combien de temps on les garde. AD-17 parle d'une « rétention courte » sans valeur ni mécanisme ;
- **les mises à jour de sécurité** : mise à jour des dépendances Composer et importmap, reconstruction de l'image de base sans merge, système du VPS ;
- **le renouvellement TLS et le durcissement de l'hôte** (pare-feu, SSH).

Deux stories qui toucheront l'exploitation divergeront, ou l'oublieront.

**Correction.** Ajouter une AD-21 « Exploitation » [ADOPTED ou ASSUMPTION], avec cinq volets.

- **Supervision**
  - Une route `GET /healthz` (sans base) et une sonde externe gratuite sur `/` et `/healthz`.
  - `restart: unless-stopped` sur tous les services.
  - Des heartbeats externes (type healthchecks.io) envoyés en fin de `backup` et en fin de `CheckVideoAvailability`.
  - Un `restic check` hebdomadaire.
- **Journaux**
  - Tous les services écrivent sur stdout.
  - Pilote Docker `json-file` avec `max-size` et `max-file`.
  - Rétention fixée en jours, par exemple 14 jours, et reprise telle quelle par la mention RGPD de AD-17.
  - Monolog en JSON en production, sans donnée personnelle hors de l'IP.
- **Mises à jour**
  - Renovate ou Dependabot sur `composer.json`, `importmap.php`, les Dockerfile et les images Compose.
  - `composer audit` bloquant en CI.
  - Reconstruction et déploiement hebdomadaires de l'image même sans merge.
  - `unattended-upgrades` sur le VPS.
- **TLS** : ACME automatique par `proxy` (H-1).
- **Hôte** : SSH par clé seulement, pare-feu limité à 22, 80 et 443, et clé de déploiement dans les secrets GitHub Actions.

Ajouter la ligne correspondante dans la carte des capacités.

### H-3 — Migrations et retour arrière incompatibles (AD-19)

**Constat.** Le déploiement enchaîne `pull`, `migrate`, puis `up -d`, et le retour arrière consiste à « redéployer le SHA précédent ». Deux problèmes en découlent.

- La règle ne dit pas dans quel conteneur les migrations s'exécutent. Le conteneur en cours d'exécution porte l'ancien code, et donc ne connaît pas les nouvelles migrations.
- Après une migration destructive (colonne supprimée ou renommée), le SHA précédent ne fonctionne plus sur le nouveau schéma. L'ancien code tourne d'ailleurs déjà sur ce schéma entre `migrate` et `up -d`.

Chaque story qui écrit une migration choisira sa propre politique.

**Correction.** Réécrire le volet « Le déploiement » :
1. « `docker compose pull` ;
2. `pg_dump` de la base `app` avant migration ;
3. `docker compose run --rm app bin/console doctrine:migrations:migrate --no-interaction` (exécuté sur la nouvelle image) ;
4. `docker compose up -d`.

Toute migration reste compatible avec le code de la version précédente (motif expand/contract : on ne supprime ni ne renomme une colonne dans la release qui cesse de l'utiliser). Le retour arrière redéploie le SHA précédent, sans migration descendante. »

### H-4 — EasyAdmin contredit la règle des couches et l'interdiction des setters (AD-2, AD-6, table du paradigme)

**Constat.** La table du paradigme dit que l'UI ne dépend « jamais [d']Infrastructure directement », et AD-2 fait bloquer la CI par deptrac. Or un `AbstractCrudController` d'EasyAdmin est un adaptateur Doctrine par construction (`getEntityFqcn()`, `EntityManager`, requêtes d'index). Ses formulaires se lient par défaut aux propriétés de l'entité, ce qui exige des setters. AD-6 les interdit pourtant pour le slug, le statut et la disponibilité, et AD-2 veut un domaine pur. La première story de CRUD échouera donc en CI, ou inventera son propre contournement, et les suivantes divergeront.

**Correction.** Fixer dans AD-6 :
- **L'emplacement.** Les contrôleurs EasyAdmin vivent dans `src/{Module}/Infrastructure/Admin/`, puisque EasyAdmin est un adaptateur Doctrine. deptrac les range dans Infrastructure.
- **Le motif.** L'index et le détail lisent les entités. Les pages `new` et `edit` utilisent un formulaire lié à la commande du use case (`data_class` = la commande, préremplie depuis l'entité). `persistEntity()`, `updateEntity()` et `deleteEntity()` sont surchargées pour dispatcher la commande, et ne font jamais `persist()` ni `flush()` elles-mêmes. Les actions personnalisées (publier, dépublier, renommer, mettre en vedette) dispatchent leur commande.
- **Les entités.** Les entités du domaine n'exposent aucun setter public.

### H-5 — Le mécanisme de la « zone remplacée » n'est pas fixé, alors que quatre AD en dépendent (AD-1, AD-11, AD-15, AD-18, Deferred « Spike »)

**Constat.** AD-1 parle de Turbo Drive, alors que AD-11 et le memlog décrivent une zone de contenu remplacée, avec un lecteur hors de cette zone et des liens qui « ciblent explicitement la zone ». Selon la piste retenue, la piste du memlog (une `<turbo-frame>` en `data-turbo-action="advance"`) ou Drive avec des éléments permanents, quatre comportements changent :
- l'événement qui suit une navigation (`turbo:load` contre `turbo:frame-load`). Il est utilisé par l'entrée de navigation active (AD-11), par `analytics.pageview()` (AD-15) et implicitement par `back-link` ;
- la mise à jour de `<title>`, de la balise canonique et des balises Open Graph (AD-18), puisque la `<head>` n'est pas remplacée par une frame ;
- le rendu des pages 404, 410 et 500 « dans la zone de contenu » (AD-1), puisqu'une réponse sans la frame attendue donne « Content missing » ;
- l'attribut porté par les liens hors zone (`data-turbo-frame`).

Le spike est différé, mais les stories qui l'utiliseront ne sont pas protégées.

**Correction.**
1. Écrire dans AD-11 l'hypothèse retenue, par exemple : « La zone est `<turbo-frame id="content" data-turbo-action="advance">` ; les liens hors zone portent `data-turbo-frame="content"`. »
2. Fixer un événement unique `layout:navigated`, émis par un seul contrôleur `layout` après chaque navigation de contenu, quel que soit l'événement Turbo sous-jacent. `analytics`, la navigation active, `back-link` et `play-button` s'y abonnent, et rien d'autre n'écoute `turbo:load` ni `turbo:frame-load`.
3. Ajouter à AD-18 : « Le `<title>` et les métadonnées sont mis à jour à chaque `layout:navigated` depuis des données portées par la zone. »
4. Ajouter à AD-1 : « Tout template d'erreur rend la zone `content`. »

Le spike valide ou remplace l'émetteur, sans toucher aux consommateurs.

---

## Moyen

### M-1 — Codes HTTP des fiches invisibles par cascade non définis (AD-9, AD-10)

**Constat.** AD-10 ne prévoit le 410 que pour une apparition « dépubliée ou tracée ». Plusieurs cas ne sont pas tranchés :
- une apparition publiée dont le modèle ou la marque passe en brouillon (invisible par cascade) ;
- un modèle ou une marque dépubliés après avoir été publiés ;
- un morceau ou un artiste qui perd sa dernière apparition visible.

Les stories répondront tantôt 404, tantôt 410.

**Correction.** Ajouter à AD-10 : « Une apparition qui a déjà été visible et ne l'est plus, quelle qu'en soit la cause (statut, cascade, suppression), répond 410. Toute autre fiche non visible répond 404. La décision est rendue par une seule méthode, `PublishedCatalog::resolve{Type}(slug)`, qui renvoie `Visible`, `Gone` ou `NotFound`. »

### M-2 — Mécanique des bus non fixée (AD-6, AD-14)

**Constat.** AD-6 dit que l'adaptateur « envoie » la commande, sans dire par quel bus. AD-14 dit que les événements sont distribués « après le commit », sans dire qui les collecte sur les agrégats. Chaque handler risque de dispatcher ses événements à la main.

**Correction.** Ajouter à AD-14 :
- un `command.bus` Messenger synchrone, avec le middleware `doctrine_transaction` ;
- les agrégats enregistrent leurs événements ; un seul middleware, ou un seul écouteur `postFlush`, les publie sur `event.bus` après le commit ;
- le transport asynchrone `async` (Doctrine), avec 3 tentatives et un transport `failed` ;
- des handlers d'événements idempotents ;
- aucun handler de commande ne dispatche lui-même un événement.

### M-3 — Umami compte deux fois et compte l'auteur (AD-15)

**Constat.** Le traceur d'Umami suit par défaut les changements d'historique. Ajouté à `analytics.pageview()` à chaque navigation, il compte chaque page en double, et le `history.replaceState` qui retire `?via=partage` peut compter une page de plus. Par ailleurs, le champ Prevents cite les visites de l'auteur, mais la Rule ne les exclut que sous `/apercu` et `/admin`. Il n'y a pas de session sur les pages publiques (AD-17), donc le serveur ne peut pas reconnaître l'auteur.

**Correction.** Ajouter à AD-15 :
- « Le script Umami est chargé avec `data-auto-track="false"`, et seul `analytics.pageview()` compte une page, sur `layout:navigated` (H-5). »
- « La connexion au back-office pose le drapeau `localStorage` `umami.disabled`, et `analytics` n'envoie rien tant qu'il est présent. »
- Préciser l'hôte d'Umami (le sous-domaine servi par `proxy`, voir H-1).

### M-4 — Aucune politique de sécurité des contenus (CSP) (NFR-7, AD-12, AD-15)

**Constat.** La spine fixe `Referrer-Policy`, mais aucune CSP. Une story qui ajoute un script inline ou une origine tierce ne violera alors aucune règle. Or AssetMapper émet un `importmap` inline, et il faut autoriser l'API IFrame, `youtube-nocookie` et Umami.

**Correction.** Ajouter à AD-12, ou à l'AD-21 proposée en H-2, un volet « En-têtes » posé en un seul endroit (le `proxy` ou un bundle) :
- CSP avec `script-src 'self'`, un nonce par requête pour l'importmap, l'origine d'Umami et les origines de l'API IFrame ;
- `frame-src` limité à `https://www.youtube-nocookie.com` ;
- `object-src 'none'` et `frame-ancestors 'none'` ;
- aucun script inline ni attribut `on*` dans les templates. Les `<template>` de AD-11 restent autorisés.

Ajouter un test fonctionnel qui vérifie la présence de l'en-tête.

### M-5 — La table des dépendances interdit à l'UI des usages que la spine prescrit (paradigme, AD-2, conventions Erreurs)

**Constat.** L'UI ne peut dépendre que d'Application. Pourtant :
- l'UI « traduit » les exceptions du domaine (`AppearanceNotFound`) ;
- l'UI valide un `AppearanceId` (AD-17) ;
- les templates consultent `Appearance::listening()` (AD-13).

Ce sont trois dépendances UI → Domain, que deptrac bloquera.

**Correction.** Soit autoriser explicitement dans la table « UI → Domain, limité aux identifiants, objets-valeurs, enums et exceptions ». Soit faire exposer ces types par Application, à travers les read models (M-6). Encoder le choix dans la configuration deptrac décrite par AD-2.

### M-6 — Le type renvoyé par `PublishedCatalog` n'est pas fixé (AD-9, AD-11, AD-16)

**Constat.** Les templates publics, qui sont aussi rendus par la prévisualisation, recevront tantôt des entités Doctrine, tantôt des tableaux ou des DTO. Avec des entités, un template peut naviguer vers des données non filtrées. Les deux catalogues doivent pourtant être interchangeables.

**Correction.** Ajouter à AD-9 : « `PublishedCatalog` et `PreviewCatalog` implémentent la même interface et renvoient les mêmes read models en lecture seule (`Application/ReadModel/`), qui portent déjà les URL, `listening` et l'image principale. Twig ne reçoit jamais d'entité. »

### M-7 — L'image Open Graph : contradiction entre AD-18 et Deferred

**Constat.** AD-18 dit que l'aperçu montre « l'image publiable du modèle, ou un visuel par défaut ». Deferred dit : « En attendant, le visuel par défaut s'applique. » La story de l'aperçu de lien ne sait pas laquelle des deux règles appliquer.

**Correction.** Écrire dans AD-18 : « En v1, l'image Open Graph est le visuel par défaut. L'usage de l'image publiable du modèle est activé par un seul paramètre du service `PageMeta`, après décision sur la question ouverte 2 du PRD. » Aligner Deferred sur ce texte.

### M-8 — L'alerte « vérification en panne » ne voit pas un worker arrêté, et `regionRestriction` n'est pas traité (AD-13)

**Constat.**
- « 48 h d'échecs consécutifs » suppose que des contrôles s'exécutent. Si le worker ou le Scheduler sont arrêtés, il n'y a aucun échec, donc aucune alerte. C'est en outre une alerte événementielle, alors que le volet « Le tableau de bord » exige des alertes calculées par une requête sur l'état courant.
- `contentDetails` est demandé, mais la Rule ne dit pas ce qu'on fait de `regionRestriction`. Le champ Prevents cite pourtant le blocage régional.
- La Rule ne dit pas si cette alerte part aussi par mail.

**Correction.**
- « L'alerte "vérification en panne" est une requête : dernière vérification réussie datant de plus de 48 h. Elle s'affiche sur le tableau de bord, et le heartbeat externe (H-2) couvre le mail. »
- « `regionRestriction` ne modifie jamais la disponibilité. »

### M-9 — Le droit à l'effacement d'un signalement n'est pas couvert (NFR-8, AD-6, AD-17)

**Constat.** NFR-8 exige une « suppression possible ». La liste des use cases de AD-6 ne contient pas la suppression d'un signalement, et AD-17 ne prévoit pas de canal de demande.

**Correction.** Ajouter `DeleteReport` à la liste de AD-6. Ajouter à AD-17 : « `/vie-privee` indique l'adresse de contact pour exercer ses droits. La suppression passe par `DeleteReport`. » Compléter la carte des capacités, à la ligne NFR-8.

### M-10 — Le signal d'échec du lecteur n'a ni route ni format, et frôle l'interdiction d'API JSON (AD-1, AD-10, AD-17)

**Constat.** AD-17 crée une saisie publique en POST, mais elle n'apparaît pas dans le schéma d'URL de AD-10. AD-1 interdit par ailleurs toute « API JSON publique ». Deux implémentations peuvent diverger : JSON ou formulaire, code 200 ou 204, chemin.

**Correction.** Ajouter une ligne « Technique » dans la table de AD-10, par exemple `POST /signal/lecture` (route `public_playback_failure`), avec un corps form-encoded `appearance=<uuid>` et une réponse 204 sans corps. Ajouter à AD-1 que c'est la seule route non HTML du site public, hors Live Component et `sitemap.xml`. Ajouter `Disallow` dans `robots.txt`.

### M-11 — Le mode worker de FrankenPHP n'est pas tranché (AD-19, Stack)

**Constat.** Avec le mode worker activé, les services ne doivent garder aucun état mutable entre deux requêtes. Sans lui, la contrainte tombe. Une story peut introduire un cache en mémoire ou un singleton à état sans savoir si c'est un défaut.

**Correction.** Décider dans AD-19, par exemple : « Le mode worker de FrankenPHP est activé en production. Aucun service ne garde d'état propre à une requête ; les services à état implémentent `ResetInterface`. » Ou l'inverse, mais par écrit.

### M-12 — Provisionnement du VPS, domaine et authentification des mails absents (AD-19, Deferred)

**Constat.** Le choix de l'hébergeur est différé, mais rien ne dit comment le VPS est préparé (manuellement ou par un script versionné). Rien non plus sur le nom de domaine et le DNS, ni sur SPF, DKIM et DMARC, pourtant nécessaires pour que les mails de FR-18 et FR-28 arrivent.

**Correction.** Ajouter à AD-19 : « Le VPS est préparé par un script versionné (`ops/provision.sh` ou cloud-init), décrit dans le README d'exploitation. Le domaine porte les enregistrements SPF, DKIM et DMARC du fournisseur de mail. » Ou bien inscrire explicitement chacun de ces points dans Deferred, avec l'échéance « avant le premier déploiement ».

### M-13 — Image principale d'un modèle non définie (AD-16, modèle de domaine)

**Constat.** Le diagramme dit `MODEL }o--o{ IMAGE`, mais les cartes, la fiche et l'Open Graph parlent de « l'image » d'un modèle ou d'une marque. Chaque story choisira la sienne : la première, la plus récente, une aléatoire.

**Correction.** Ajouter à AD-16 : « Les images d'un modèle ou d'une marque forment une liste ordonnée, une suite de `ImageId` avec une position. L'image principale est la première image publiable de la liste. »

---

## Bas

### B-1 — « Pas de second runtime Node » contre les outils de CI (AD-1, conventions Tests)

Playwright, axe-core et Lighthouse CI tournent sous Node. Reformuler le champ Prevents de AD-1 : « aucun Node dans l'image de production ni dans le parcours de développement courant ; Node n'est utilisé qu'en CI et pour les tests E2E. »

### B-2 — La table Stack est incomplète et hétérogène (Stack)

- Il manque les outils que les conventions rendent bloquants : PHPUnit, deptrac, PHPStan, PHP-CS-Fixer, ainsi que l'outil de fixtures (B-6).
- EasyAdmin est figé à `5.10` alors que le reste suit « la dernière compatible ». Il faut uniformiser, par exemple `^5.10`.
- La ligne Symfony contient une remarque datée (« 8.1 aujourd'hui, 8.2 imminente »), qui vieillira. La remplacer par la règle seule : « la dernière mineure 8.x stable au démarrage, puis chaque mineure jusqu'à la 8.4 LTS ».

### B-3 — Des justifications et une section hors contrat (grille 7)

À retirer ou à déplacer :
- AD-12 : « car YouTube exige le Referer » ;
- AD-11, champ Prevents : « (le piège rencontré dans le POC de la v0) » ;
- Seed, Environnements : « la prévisualisation couvre le besoin éditorial, la CI couvre le code » ;
- Deferred : « Il faut vérifier les offres gratuites sur leurs pages tarifs ».

La section « Écarts à reporter en amont » ne fixe aucun invariant. La déplacer dans un compagnon `upstream-deltas.md`, déclaré dans `companions`.

### B-4 — Tri des listes et vedettes non fixés (FR-6, FR-7, FR-26)

Ajouter une convention « Tri » :
- les listes sont triées alphabétiquement, avec une collation française insensible aux accents et sans article initial pour les morceaux ;
- les vedettes de l'accueil sont triées par date de mise en vedette décroissante, avec 10 modèles visibles au plus. Aucune contrainte n'est imposée au back-office.

### B-5 — Le formulaire de connexion est une saisie publique non chiffrée (AD-7, AD-17)

`/login` est accessible à tous, mais AD-17 affirme qu'il y a « trois saisies publiques, et pas une de plus ». Préciser dans AD-17 que la connexion relève de AD-7, et fixer dans AD-7 la limite (`login_throttling`, par exemple 5 tentatives par 15 minutes et par IP et identifiant).

### B-6 — Pas de stratégie de données de test (conventions Tests)

Chaque story inventera ses fixtures. Fixer un outil, par exemple Foundry pour les tests fonctionnels et E2E, avec des factories dans `tests/Factory/`, et un jeu de démonstration pour le poste local.

### B-7 — Les slugs d'artiste et d'apparition après un renommage (AD-10)

Préciser :
- que l'historique d'un slug d'artiste redirige sur les deux préfixes, `/artistes` et `/musiciens` ;
- que renommer un modèle ou un morceau ne modifie pas le slug des apparitions existantes.

### B-8 — Le worker et l'image (AD-19)

Préciser que `worker` utilise la même image que `app`, avec la commande `messenger:consume async scheduler_default --time-limit=3600`, qu'il redémarre à chaque déploiement, et qu'il n'y en a qu'une instance (le Scheduler n'est pas dupliqué). Préciser aussi que le cache de LiipImagine est exclu de la sauvegarde (AD-20).

### B-9 — Diagramme du domaine (Structural Seed)

Le diagramme Mermaid est valide. `VIDEO` y figure comme une entité, alors que c'est un objet-valeur (AD-3), et `REPORT` est relié par identifiant. Annoter `VIDEO` (« objet-valeur ») ou le retirer du diagramme pour éviter qu'une story crée une table `video` autonome. Les trois diagrammes ont été relus et ne présentent pas d'erreur de syntaxe apparente.

---

## Couverture de la grille

| Point | Résultat |
| --- | --- |
| 1. Points de divergence | Manquent : mécanisme de la zone Turbo (H-5), bus (M-2), read models (M-6), codes des fiches en cascade (M-1), route du signal (M-10), mode worker (M-11), image principale (M-13), tri (B-4), fixtures (B-6). |
| 2. Rules vérifiables et conformes à Prevents | Écarts : AD-20 (C-1), AD-1 (H-1), AD-15 (M-3), AD-13 (M-8). Les autres sont vérifiables (deptrac, grep sur `YT`, Playwright, WebTestCase). |
| 3. Deferred sans divergence | Écarts : la contradiction sur l'image Open Graph (M-7) et le spike, qui laisse ouvert un mécanisme utilisé par plusieurs AD (H-5). |
| 4. Cohérence interne des technologies | Node (B-1), table Stack (B-2), Caddy embarqué (H-1), EasyAdmin face aux couches (H-4). |
| 5. Couverture du PRD | Toutes les FR et NFR sont reliées. Manques partiels : NFR-8, sur l'effacement (M-9), et NFR-7, sur la CSP (M-4). |
| 6. Dimensions de l'altitude | L'enveloppe opérationnelle est le principal défaut (H-2, H-3, M-12). |
| 7. Concision et Mermaid | Quelques justifications et une section hors contrat (B-3). Les diagrammes sont valides (B-9). |
