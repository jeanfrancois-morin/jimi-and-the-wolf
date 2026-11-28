---
review: freshness
target: ../ARCHITECTURE-SPINE.md
date: 2026-11-28
method: recherches web (WebSearch standard, WebFetch des docs officielles, métadonnées Packagist, fichiers du starter dunglas/symfony-docker sur la branche main)
---

# Relecture de fraîcheur : ARCHITECTURE-SPINE.md

## Verdict

La spine est dans l'ensemble à jour, et chaque bibliothèque nommée existe, est maintenue et accepte Symfony 8. Il reste quatre problèmes de fond que le memlog n'avait pas vus :

- la page statique `handle_errors` de Caddy ne peut pas couvrir un déploiement, parce que Caddy tourne dans le même conteneur que l'application ;
- le starter lance déjà les migrations Doctrine au démarrage de chaque conteneur ;
- Symfony 8.2 est sorti aujourd'hui, alors que la spine le dit « imminent » ;
- l'option `host` de `YT.Player` n'est pas documentée.

Les autres corrections sont mineures. Il s'agit de noms et de versions à préciser : `deptrac/deptrac`, Umami 3.5, Vich 3.0, Tailwind 4 réglé en CSS, PostgreSQL 18 dans Docker, et Scheduler `stateful`.

Légende :

- **Confirmé** : vérifié sur une source web à jour.
- **À corriger** : la spine affirme quelque chose de faux, de périmé ou d'incomplet.
- **Non vérifiable** : aucune source officielle trouvée, à couvrir par le spike ou à l'installation.

## Tableau de synthèse

| # | Point | Statut | Section de la spine |
| --- | --- | --- | --- |
| 1 | Symfony 8.x, « 8.1 aujourd'hui, 8.2 imminente » | **À corriger** | Stack |
| 2 | symfonycasts/tailwind-bundle, Tailwind 4 et AssetMapper | Confirmé, avec une **précision à apporter** | Conventions (Styles), Stack |
| 3 | Symfony UX Turbo, Stimulus et Live Components avec Symfony 8 | Confirmé (précision) | AD-1, Stack |
| 4 | VichUploader, LiipImagine et Flysystem avec Symfony 8 et PHP 8.5 | Confirmé (préciser Vich 3, ajouter l'extension d'image) | AD-16, Stack |
| 5 | `host: 'https://www.youtube-nocookie.com'` dans `YT.Player` | **Non documenté, à corriger** | AD-12 |
| 6 | YouTube exige le Referer | Confirmé | AD-12 |
| 7 | Page d'erreur Caddy `handle_errors` dans FrankenPHP et symfony-docker | **À corriger** | AD-1, Seed |
| 8 | deptrac ou un équivalent maintenu | **À corriger** (nom du paquet) | AD-2 |
| 9 | EasyAdmin 5 : template de connexion, plusieurs tableaux de bord | Confirmé | AD-7, Deferred |
| 10 | API de statistiques d'Umami 3 | Confirmé, avec une **version à mettre à jour** et un risque à couvrir | AD-15, Stack |
| 11 | Transport Doctrine de Messenger et Scheduler en 8.x | Confirmé, avec une **précision à apporter** | AD-13, AD-14 |
| 12 | Image de base de symfony-docker et version de PHP | Confirmé, mais des **réglages par défaut du starter** ne sont pas pris en compte | AD-19, Stack |
| 13 | PostgreSQL 18 dans Docker | **À corriger** (piège du volume) | AD-19, Stack |
| 14 | Doctrine ORM 3.x et mapping XML | Confirmé | AD-2, Stack |
| 15 | Live Component sans session (signalement) | Confirmé, avec une précision | AD-17 |

---

## 1. Symfony 8.x : **à corriger**

La spine dit (Stack) : « 8.x, la mineure la plus récente au démarrage (8.1 aujourd'hui, 8.2 imminente) ». Le memlog s'appuie sur une vérification qui donnait 8.1.4 comme dernière version stable.

Ce qu'on constate :

- `symfony/framework-bundle` **v8.2.0** a été publié le **2026-11-28** à 12:12 UTC. Les versions 8.1.12 et 7.4.24 datent du 2026-11-25. Sources : <https://repo.packagist.org/p2/symfony/framework-bundle.json> et <https://symfony.com/releases>.
- La page des versions donne 8.2 comme dernière stable : PHP ≥ 8.4, fin du support en juillet 2027. La 8.3 est prévue en mai 2027, et la 8.4 LTS reçoit des correctifs jusqu'en novembre 2030. La fin du support de la 8.1 est en janvier 2027.
- La documentation du Scheduler est déjà servie en 8.2 (<https://symfony.com/doc/current/scheduler.html>).
- Le memlog donne la 7.4.16 comme LTS, alors que la dernière est la 7.4.24 ou la 7.4.25. Ce chiffre n'apparaît pas dans la spine.

**Correction proposée** (Stack) : « 8.x, la mineure la plus récente au démarrage (**8.2**, sortie le 2026-11-28 ; la 8.1 n'est plus supportée après janvier 2027), puis chaque mineure jusqu'à la 8.4 LTS ».

## 2. symfonycasts/tailwind-bundle avec Tailwind 4 et AssetMapper : **confirmé, précision à apporter**

Ce qu'on constate :

- La dernière version est la **v1.0.0** (2026-07-23). Elle exige `php >=8.2` et `symfony/asset-mapper ^6.4|^7.0|^8.0`. Source : <https://packagist.org/packages/symfonycasts/tailwind-bundle>.
- Tailwind 4 est pris en charge depuis la v0.8.0. La v0.12.0 autorise Symfony 8, et la v1.0.0 retire la couche de dépréciation. Jusque-là, une `binary_version` absente déclenchait une dépréciation et un repli sur Tailwind 3.4.17. Source : <https://github.com/SymfonyCasts/tailwind-bundle/releases>.
- Selon la documentation, en v4+ `config_file` (`tailwind.config.js`) est ignoré, PostCSS n'est pas disponible et les plugins se déclarent par `@plugin` dans le CSS. Pour passer de v3 à v4, il faut régler `binary_version` à la main, car `tailwind:update` reste dans la majeure courante. Source : <https://symfony.com/bundles/TailwindBundle/current/index.html>.

La spine dit que les jetons de DESIGN.md « alimentent Tailwind » et que les seuils `md` et `lg` « sont ceux d'EXPERIENCE.md ». En Tailwind 4, cela se fait en CSS (`@import "tailwindcss"` puis `@theme { … }`), et pas dans `tailwind.config.js`. Les seuils par défaut de Tailwind 4 valent déjà 48rem (768 px) et 64rem (1024 px). Cette dernière affirmation vient de la connaissance de Tailwind 4, sans page relue pendant cette relecture.

**Correction proposée** (Conventions, Styles) : « Tailwind **4** (`symfonycasts/tailwind-bundle` ≥ 1.0, `binary_version` épinglée explicitement sur une 4.x). Les jetons de `tokens.css` sont exposés à Tailwind par `@theme` dans le CSS d'entrée, sans `tailwind.config.js`. »

## 3. Symfony UX Turbo, Stimulus et Live Components avec Symfony 8 : **confirmé**

Ce qu'on constate :

- `symfony/ux-turbo` est en **v3.8.0** (2026-11-22), `symfony/stimulus-bundle` en **v3.8.0** (Symfony `^7.4|^8.0`) et `symfony/ux-live-component` en **v3.8.1** (2026-11-24). Les trois exigent PHP ≥ 8.4. Sources : <https://packagist.org/packages/symfony/ux-turbo> et <https://packagist.org/packages/symfony/ux-live-component>.
- Symfony 8 est pris en charge depuis UX 2.29. UX 3.0 relève le minimum à PHP 8.4 et Symfony 7.4. Sources : <https://ux.symfony.com/changelog> et <https://symfony.com/blog/symfony-ux-3-0-0-released>.
- Une faille CSRF, **CVE-2026-49215**, touche `ux-live-component` de 2.22 à 2.36 exclue, ainsi que la 3.0.0. Elle est corrigée en 3.1.0 et 2.36.0, et la correction exige l'en-tête `X-Requested-With`. Source : <https://symfony.com/cve-2026-49215>.

**Correction proposée** (Stack) : « Symfony UX **3.x** (≥ 3.8 au démarrage ; Live Components ≥ 3.1 obligatoire, CVE-2026-49215) ». C'est une simple précision : la ligne actuelle n'est pas fausse.

## 4. VichUploader, LiipImagine et Flysystem avec Symfony 8 et PHP 8.5 : **confirmé, avec deux précisions**

Ce qu'on constate :

- `vich/uploader-bundle` est en **v3.0.0** stable (2026-09-07). Il exige `php ^8.3`, Symfony `^6.4 || ^7.4 || ^8.0` et `league/flysystem-bundle ^2.4 || ^3.0`. C'est une nouvelle majeure, dont la configuration est passée en PHP. Sources : <https://packagist.org/packages/vich/uploader-bundle> et <https://newreleases.io/project/github/dustin10/VichUploaderBundle/release/v2.9.0>.
- `liip/imagine-bundle` est en **2.19.0** (2026-11-18). Il exige `php ^8.1` et accepte `symfony/framework-bundle ^8.0`. Source : <https://packagist.org/packages/liip/imagine-bundle>.
- `league/flysystem-bundle` est en **3.7.1** (2026-08-10). Il exige `php >=8.2`, `league/flysystem ^3.0` et accepte Symfony `^8.0`. Source : <https://packagist.org/packages/league/flysystem-bundle>.
- Pour PHP 8.5, aucune des contraintes n'a de borne haute, donc l'installation passera. Aucun des trois projets n'affiche cependant de CI en PHP 8.5. Ce point reste **non vérifiable** sur le web, et il faut le contrôler à l'installation (`composer require`, puis la suite de tests).

Le starter crée un piège : le Dockerfile de symfony-docker n'installe que `apcu intl opcache zip` (voir le point 12). LiipImagine a besoin de `gd` compilé avec WebP, ou d'`imagick`, pour produire les variantes WebP d'AD-16.

**Correction proposée** : dans la Stack, écrire « VichUploader **3.x**, LiipImagine 2.x, league/flysystem-bundle 3.x ». Dans AD-16 ou AD-19, ajouter l'extension `gd` (avec WebP) ou `imagick` à l'`install-php-extensions` du Dockerfile, et vérifier que l'étape `frankenphp_prod` (debian:13-slim, bibliothèques recopiées par `libtree`) embarque bien libwebp.

## 5. Option `host: 'https://www.youtube-nocookie.com'` de l'API IFrame : **non documentée, à corriger**

La spine dit (AD-12) : « `YT.Player` est créé sur l'hôte `https://www.youtube-nocookie.com` ».

Ce qu'on constate :

- La référence officielle de l'API IFrame ne liste que `width`, `height`, `videoId`, `playerVars` et `events` comme options du constructeur. Elle ne mentionne ni `host` ni `youtube-nocookie.com`. Sources : <https://developers.google.com/youtube/iframe_api_reference> et <https://developers.google.com/youtube/player_parameters>.
- L'option `host` n'est connue que par des sources communautaires : un ticket Trac de WordPress et un billet de Portalzine. Sources : <https://core.trac.wordpress.org/ticket/44610> et <https://portalzine.de/youtube-iframe-api-and-cookieless-domain-solution-gdpr-dsgvo/>. Elle fonctionne en pratique, mais Google ne la garantit pas.
- Le mode de confidentialité avancée (domaine `youtube-nocookie.com` dans l'URL d'intégration) est, lui, documenté. Source : <https://support.google.com/youtube/answer/171780>.
- Une voie documentée existe : construire soi-même l'`<iframe src="https://www.youtube-nocookie.com/embed/{id}?enablejsapi=1&origin=…">`, puis passer cet élément à `new YT.Player(element, { events })`. La référence prévoit ce cas, et dans ce cas les dimensions et les paramètres viennent de l'iframe. Elle recommande aussi le paramètre `origin`.

Des tests tiers montrent en plus que le mode nocookie contacte toujours Google et peut utiliser le stockage du navigateur. Cela renforce le point déjà différé sur la CNIL. Source : <https://swarmify.com/blog/what-is-youtube-nocookie/>.

**Correction proposée** (AD-12, « Les en-têtes et l'hôte ») : « Le contrôleur `player` crée lui-même l'iframe sur `https://www.youtube-nocookie.com/embed/…?enablejsapi=1&origin={origine du site}` et l'attache avec `new YT.Player(iframe)`, qui est la voie documentée. L'option `host` de `YT.Player`, non documentée, n'est qu'une solution de repli, à valider par le spike. » Ajouter ce point à la liste du spike (Deferred). Dans Deferred, la mention sur les traceurs doit dire que le mode nocookie ne supprime pas tout contact avec Google.

## 6. YouTube exige le Referer : **confirmé**

Ce qu'on constate :

- Les règles de fonctionnalité minimale exigent que les clients du lecteur intégré, y compris l'API IFrame, s'identifient par l'en-tête `HTTP Referer`. Elles demandent aussi de ne pas régler la Referrer-Policy d'une façon qui le supprime. YouTube y recommande `strict-origin-when-cross-origin`, et y fixe un viewport d'au moins 200 × 200 px. Source : <https://developers.google.com/youtube/terms/required-minimum-functionality>.
- Sans Referer, le lecteur affiche l'erreur 153. Sources : <https://support.google.com/youtube/answer/171780> et <https://developers.google.com/youtube/iframe_api_reference>.

AD-12 est exact. Il n'y a rien à corriger. On peut seulement ajouter la source.

## 7. Page d'erreur de Caddy (`handle_errors`) dans FrankenPHP et symfony-docker : **à corriger**

La spine dit (AD-1) : « si l'application ne répond pas, **y compris pendant un déploiement**, Caddy sert une page statique autonome (`handle_errors`) ». La Seed ajoute `public/maintenance.html`.

Ce qu'on constate :

- `handle_errors` ne se déclenche que si un gestionnaire de Caddy **renvoie une erreur**. Une réponse 5xx écrite par l'application est une réponse normale et ne passe pas par les routes d'erreur. Sources : <https://caddyserver.com/docs/caddyfile/directives/handle_errors> et <https://caddy.community/t/custom-caddy-error-page-with-php/24522>. Une erreur 500 de Symfony n'atteint donc jamais cette page, ce qui convient puisque le template 500 la couvre. Il faut le tester pour un worker FrankenPHP planté ou en dépassement de délai.
- Dans symfony-docker, **Caddy et PHP forment un seul processus** (`frankenphp run --config /etc/frankenphp/Caddyfile`), dans le service `php`. Sources : <https://raw.githubusercontent.com/dunglas/symfony-docker/main/Dockerfile> et <https://raw.githubusercontent.com/dunglas/symfony-docker/main/compose.prod.yaml>. Pendant `docker compose up -d`, le conteneur est recréé et **plus aucun Caddy n'écoute**. Le visiteur reçoit un refus de connexion du navigateur, pas la page statique. La promesse « y compris pendant un déploiement » est donc impossible avec cette topologie.
- Le Caddyfile du starter n'a pas de `handle_errors`. Il propose des points d'injection par variables d'environnement, comme `CADDY_SERVER_EXTRA_DIRECTIVES`, ce qui évite de forker le Caddyfile. Sources : <https://raw.githubusercontent.com/dunglas/symfony-docker/main/frankenphp/Caddyfile> et <https://raw.githubusercontent.com/dunglas/symfony-docker/main/docs/options.md>.

**Correction proposée** (AD-1, troisième niveau) : choisir l'une de ces options et l'écrire.

- **Option A**, la plus simple, qui garde l'esprit d'AD-19 :
  - limiter `handle_errors`, injecté par `CADDY_SERVER_EXTRA_DIRECTIVES`, aux erreurs produites par Caddy ou FrankenPHP elles-mêmes (worker indisponible, délai dépassé) ;
  - pendant un déploiement, ne compter que sur `turbo:fetch-request-error`, qui garde le lecteur et affiche le message de NFR-9 pour toute navigation Turbo ;
  - accepter qu'un chargement complet pendant les quelques secondes de recréation tombe sur l'erreur du navigateur ;
  - retirer « y compris pendant un déploiement ».
- **Option B** : ajouter un service Compose `proxy` (Caddy seul) devant `app`, qui sert `maintenance.html` quand `reverse_proxy` échoue (erreur 502 générée par Caddy, donc captée). Cela coûte un service de plus et une configuration TLS déplacée.

Dans les deux cas, le spike ou la story d'exploitation doit tester le comportement réel.

## 8. deptrac ou un équivalent maintenu : **à corriger (nom du paquet)**

Ce qu'on constate :

- `qossmic/deptrac` est **abandonné** (dernière version 2.0.4, 2024-11-21). Packagist le marque `abandoned` au profit de **`deptrac/deptrac`**. Source : <https://packagist.org/packages/qossmic/deptrac>.
- `deptrac/deptrac` est en **4.7.2** (2026-09-15). Il exige `php ^8.2`, `nikic/php-parser ^5` et accepte Symfony `^8.0`. Source : <https://packagist.org/packages/deptrac/deptrac>.
- Un équivalent maintenu existe sous forme d'extension PHPStan : `phpat/phpat` 0.12.5 (2026-09-15). Il s'intègre au PHPStan déjà exigé par les Conventions. Source : <https://packagist.org/packages/phpat/phpat>.
- Aucune déclaration explicite de prise en charge de PHP 8.5 n'a été trouvée pour l'un ou l'autre : **non vérifiable**, à confirmer à l'installation.

**Correction proposée** (AD-2) : « …avec **`deptrac/deptrac`** (≥ 4.x ; pas `qossmic/deptrac`, abandonné) ou **phpat** comme règle PHPStan ».

## 9. EasyAdmin 5 : template de connexion et plusieurs tableaux de bord : **confirmé**

Ce qu'on constate :

- `easycorp/easyadmin-bundle` est en **v5.10.4** (2026-11-25). Il accepte `symfony/framework-bundle ^8.0` et `doctrine/dbal ^3.10|^4.4`. Source : <https://packagist.org/packages/easycorp/easyadmin-bundle>.
- `@EasyAdmin/page/login.html.twig` existe et se rend depuis un contrôleur de sécurité ordinaire, avec `error`, `last_username`, `csrf_token_intention` et d'autres variables. On le personnalise par un bloc (`login_form_footer`…) ou en le surchargeant globalement dans `templates/bundles/EasyAdminBundle/page/login.html.twig`. Source : <https://symfony.com/bundles/EasyAdminBundle/current/dashboards.html>.
- Une application peut avoir plusieurs tableaux de bord : la documentation donne l'exemple d'un tableau pour les employés et d'un autre pour les collaborateurs externes. Les options `allowedControllers` et `deniedControllers` de `#[AdminDashboard]` limitent les routes générées. Même source.
- Il reste un point **non vérifiable** : rien ne dit que le thème posé par `setTheme()` sur le Dashboard s'applique automatiquement à la page de connexion, qui est rendue hors du contexte d'un tableau de bord. Il faudra le vérifier dans la story d'authentification (`templates/bundles/…` en dernier recours).

AD-7 et la Deferred (« un second tableau de bord EasyAdmin ») sont exacts. La Stack peut écrire « EasyAdmin 5.10 (5.10.4) ».

## 10. API de statistiques d'Umami 3 : **confirmé, version à mettre à jour, un risque à couvrir**

Ce qu'on constate :

- La version **3.5.0** a été publiée le 12 novembre 2026, après la 3.4.1 du 23 octobre retenue par le memlog et la spine. Elle ajoute un paramètre `period` optionnel sur les points d'accès d'analyse et supprime `/api/config` public (changement cassant). La 3.4.0 a ajouté des points d'accès GET par site, un point d'accès UTM dédié et les **clés d'API de compte** (Settings → API keys). Source : <https://github.com/umami-software/umami/releases>.
- L'authentification d'une instance auto-hébergée accepte des clés d'API, la méthode recommandée : elles n'expirent pas et se révoquent une à une. L'alternative est `POST /api/auth/login`, qui donne un jeton temporaire. Source : <https://docs.umami.is/docs/api/authentication>.
- Les points d'accès `GET /api/websites/:websiteId/stats` et `GET /api/websites/:websiteId/events/stats` existent. Ce dernier renvoie les statistiques d'événements, d'où le nombre d'événements « Partage ». Sources : <https://docs.umami.is/docs/api/website-stats>, <https://docs.umami.is/docs/api/events> et <https://docs.umami.is/docs/cloud/api-changelog>. Les chemins ont changé entre la v2 et la v3.
- Il reste un point **non vérifiable** : le filtre exact qui compte les « visites arrivées par un partage » (filtre sur le paramètre de requête `via` ou sur l'URL d'arrivée). Les pages de paramètres n'ont pas pu être lues.
- Le traceur d'Umami active par défaut la détection des changements de chemin (auto-track), et l'attribut `data-auto-pageview="false"` coupe les pages vues automatiques. Source : <https://docs.umami.is/docs/tracker-configuration>. Or AD-15 appelle déjà `analytics.pageview()` à chaque `turbo:load` et retire le marqueur par `history.replaceState`. Si l'auto-track reste actif, il y a un **risque de double comptage**, ou d'une page vue sans le marqueur. Le mécanisme précis sur `pushState` et `replaceState` n'est pas documenté sur la page.

**Correction proposée** :

- Stack : « Umami **3.5** ».
- AD-15 :
  - « `AudienceStatistics` s'authentifie par une **clé d'API** Umami (≥ 3.4) » ;
  - « le script est chargé avec `data-auto-pageview="false"` (et `data-domains`), et seul `analytics` émet les pages vues ; la page vue d'arrivée part **avant** `history.replaceState` » ;
  - un test d'intégration de l'adaptateur doit figer les chemins et les filtres de l'API sur la version épinglée.

## 11. Transport Doctrine de Messenger et Symfony Scheduler en 8.x : **confirmé, précision à apporter**

Ce qu'on constate :

- `symfony/doctrine-messenger` **v8.2.0** (2026-11-10) exige `php >=8.4.1`, `doctrine/dbal ^4.3` et `symfony/messenger ^8.2`. `symfony/scheduler` est en **v8.2.0** (2026-11-25). Sources : <https://packagist.org/packages/symfony/doctrine-messenger> et <https://packagist.org/packages/symfony/scheduler>.
- La documentation 8.2 du Scheduler précise que, sans `stateful`, les déclenchements tombés pendant l'arrêt du worker sont **perdus**, et qu'après un redémarrage le planning repart de ce moment-là. `stateful` (dernière exécution gardée en cache) et `processOnlyLastMissedRun(true)` rattrapent ces déclenchements. Un verrou empêche les doublons s'il y a plusieurs workers. Source : <https://symfony.com/doc/current/scheduler.html>.

Le risque pour la spine est le suivant : le worker est recréé à chaque déploiement (AD-19). Une vérification quotidienne (AD-13) peut sauter un jour, et le compteur « 48 h d'échecs consécutifs » se trouve alors faussé.

**Correction proposée** (AD-13) : « Le planning est `stateful` (cache persistant, pas `array`) avec `processOnlyLastMissedRun(true)`. La tâche de vérification ne fait que dispatcher sur le transport Doctrine asynchrone. »

## 12. Image de base de symfony-docker et version de PHP : **confirmé, réglages par défaut du starter à prendre en compte**

Ce qu'on constate, dans le Dockerfile de la branche main de dunglas/symfony-docker (<https://raw.githubusercontent.com/dunglas/symfony-docker/main/Dockerfile>) :

- `FROM dunglas/frankenphp:1-php8.5 AS frankenphp_upstream` : PHP 8.5 et FrankenPHP 1.x. C'est **cohérent** avec la Stack.
- L'étape de production est `FROM debian:13-slim AS frankenphp_prod`. Les binaires `frankenphp` et `php`, les extensions et les bibliothèques partagées sont recopiés depuis l'étape de construction, avec `libtree`. Il y a un `HEALTHCHECK` sur `:2019/metrics`.
- Les extensions installées sont `apcu intl opcache zip`, plus `xdebug` en dev. Il n'y a ni `gd` ni `imagick` (voir le point 4).
- Le **mode worker** de FrankenPHP est actif par défaut (bloc `worker` du Caddyfile, `FRANKENPHP_WORKER_CONFIG`). En dev, `compose.override.yaml` règle `FRANKENPHP_WORKER_CONFIG=watch` et **`FRANKENPHP_SITE_CONFIG=hot_reload`**. Le hot reload local d'AD-19 est donc **déjà le réglage du starter** : confirmé. Source : <https://raw.githubusercontent.com/dunglas/symfony-docker/main/compose.override.yaml>. Le hot reload sert au développement seulement, avec Mercure obligatoire. Source : <https://frankenphp.dev/docs/hot-reload/>.

Les réglages par défaut du starter qui contredisent la spine ou qu'elle ignore sont les suivants.

1. **Les migrations automatiques.** `frankenphp/docker-entrypoint.sh` lance `doctrine:migrations:migrate --all-or-nothing` à chaque démarrage, dès que la commande commence par `frankenphp`, `php` ou `bin/console` et que `migrations/` contient un fichier. Source : <https://raw.githubusercontent.com/dunglas/symfony-docker/main/frankenphp/docker-entrypoint.sh>. La séquence d'AD-19 (`pull`, puis `migrate`, puis `up -d`) est donc redondante. Surtout, le conteneur `worker` (`php bin/console messenger:consume …`) relancera lui aussi les migrations, en même temps que `app`.
2. **Le nom du service.** Le starter s'appelle `php` (images `app-php-dev` et `app-php-prod`), alors que la spine dit `app`. C'est sans gravité, mais à décider explicitement.
3. **Le déploiement.** `compose.prod.yaml` construit l'image (`build: target: frankenphp_prod`), et la documentation déploie par `docker compose -f compose.yaml -f compose.prod.yaml up --wait`. Il faut donc ajouter `image: ghcr.io/…:${SHA}` pour le modèle « image construite en CI, puis pull ». Source : <https://raw.githubusercontent.com/dunglas/symfony-docker/main/docs/production.md>.
4. **Le mode worker.** Les services restent en mémoire d'une requête à l'autre. Le cache court d'`AudienceStatistics` (AD-15), les services qui gardent un état et le RateLimiter doivent passer par `ResetInterface` ou par le pool de cache, jamais par une propriété statique.
5. **Mercure.** Le hub Mercure est actif dans le Caddyfile du starter, et les secrets JWT sont exigés en production (`CADDY_MERCURE_JWT_SECRET`). La spine ne l'utilise pas, hors hot reload. Il faut le désactiver en production, ou ajouter ce secret à la liste d'AD-19.

**Correction proposée** (AD-19) :

- Déploiement : « `docker compose pull`, puis `docker compose up -d --wait`. Les migrations sont jouées par l'entrypoint du conteneur `app` seul. Le `worker` est lancé avec une commande qui ne déclenche pas ce bloc, ou avec une variable qui le désactive (modification de l'entrypoint à prévoir). »
- Mentionner le mode worker, le nom du service retenu et le sort de Mercure en production.

## 13. PostgreSQL 18 dans Docker : **à corriger (piège du volume)**

Ce qu'on constate :

- Le starter ne définit pas de base. Elle est ajoutée par la recette Flex de `doctrine/doctrine-bundle` (dernière recette 3.1) : `image: postgres:${POSTGRES_VERSION:-16}-alpine`, volume `database_data:/var/lib/postgresql/data`. Source : <https://raw.githubusercontent.com/symfony/recipes/main/doctrine/doctrine-bundle/3.1/manifest.json>.
- À partir de l'image officielle `postgres:18`, `PGDATA` vaut `/var/lib/postgresql/18/docker` et le `VOLUME` déclaré devient `/var/lib/postgresql`. Un montage sur `/var/lib/postgresql/data` échoue au démarrage ou crée un volume anonyme. Sources : <https://github.com/docker-library/postgres/pull/1259>, <https://github.com/docker-library/postgres/issues/1370> et <https://hub.docker.com/_/postgres>.

**Correction proposée** (AD-19, ou une note d'exploitation) : « `POSTGRES_VERSION=18`, volume monté sur `/var/lib/postgresql`, et non `/var/lib/postgresql/data` comme le génère la recette Doctrine. » Le service `backup` doit utiliser un `pg_dump` 18.

## 14. Doctrine ORM 3.x et mapping XML : **confirmé**

`doctrine/orm` **3.8.0** a été publié le 2026-11-14, avec `php ^8.1`, et il n'existe pas de 4.x stable. Source : <https://packagist.org/packages/doctrine/orm>. Le memlog disait « 3.5.x probable », ce qui est périmé, mais la spine écrit seulement « 3.x » et reste exacte. Le mapping XML reste pris en charge en ORM 3 : seules les annotations ont été retirées. Cela vient de la connaissance du projet Doctrine, sans page relue pendant cette relecture.

## 15. Live Component du signalement sans session : **confirmé, avec une précision**

AD-17 veut une modale en Live Component « sans session sur les pages publiques ». Un formulaire Symfony dans un Live Component porte par défaut un jeton CSRF. La protection CSRF **sans état** (`stateless_token_ids`, validation par `Origin` et `Referer`) est activée par défaut dans les applications Flex. Avec elle, la session ne sert que si elle existe déjà. Source : <https://symfony.com/doc/current/security/csrf.html>. Le Live Component exige en plus l'en-tête `X-Requested-With` (point 3).

**Correction proposée** (AD-17), une précision : « Le formulaire de signalement utilise un `token_id` listé dans `stateless_token_ids` (CSRF sans état). Un test fonctionnel vérifie qu'aucun cookie de session n'est posé sur une page publique. »

---

## Points du memlog déjà vérifiés et non revérifiés ici

Ces affirmations sont tracées comme vérifiées sur le web dans le `.memlog.md`, et cette relecture n'a rien trouvé qui les contredise :

- PHP 8.5 ;
- PostgreSQL 18 comme version ;
- FrankenPHP ≥ 1.11 et son hot reload ;
- les règles de taille du lecteur YouTube (200 × 200 px, pas d'autoplay) ;
- YouTube Data API v3 : `videos.list` coûte 1 unité, accepte 50 identifiants par appel, avec un quota de 10 000 unités par jour, et donne `privacyStatus`, `embeddable` et `uploadStatus` ;
- les offres gratuites de Backblaze B2 et Cloudflare R2, que la spine renvoie à juste titre en Deferred.

## Corrections à reporter, par section de la spine

| Section | Correction |
| --- | --- |
| Stack, Symfony | 8.2 (sortie le 2026-11-28), et non « 8.1 aujourd'hui, 8.2 imminente » |
| Stack, Umami | 3.5 |
| Stack, UX | Symfony UX 3.x, Live Components ≥ 3.1 (CVE-2026-49215) |
| Stack, médias | VichUploader 3.x, LiipImagine 2.x, league/flysystem-bundle 3.x |
| Conventions, Styles | Tailwind 4, `binary_version` épinglée, jetons par `@theme` en CSS (pas de `tailwind.config.js`) |
| AD-1 | `handle_errors` ne couvre pas un déploiement (Caddy est dans le conteneur `app`) : option A ou option B (point 7) |
| AD-2 | `deptrac/deptrac` (et non `qossmic/deptrac`) ou phpat |
| AD-12 | iframe nocookie construite par `player` puis `new YT.Player(iframe)` (voie documentée), avec `origin` ; `host` en repli à valider par le spike |
| AD-13 | Scheduler `stateful` + `processOnlyLastMissedRun(true)` |
| AD-15 | clé d'API Umami ; `data-auto-pageview="false"` ; page vue avant `replaceState` ; test de l'adaptateur sur la version épinglée |
| AD-16 / AD-19 | extension `gd` avec WebP (ou `imagick`) dans le Dockerfile |
| AD-17 | CSRF sans état pour le formulaire de signalement, et test d'absence de cookie de session |
| AD-19 | migrations jouées par l'entrypoint du starter (pas d'étape séparée, pas de migration dans `worker`) ; `image:` GHCR dans `compose.prod.yaml` ; mode worker ; Mercure en production ; nom du service (`php` ou `app`) ; PostgreSQL 18 monté sur `/var/lib/postgresql` |
| Deferred, spike | ajouter l'hôte nocookie et `handle_errors` au périmètre du spike ; le mode nocookie n'empêche pas tout contact avec Google (mention CNIL) |
