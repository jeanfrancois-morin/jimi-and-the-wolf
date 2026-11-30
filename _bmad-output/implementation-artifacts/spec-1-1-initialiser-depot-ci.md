---
title: 'Story 1.1 : initialiser le dépôt applicatif et sa CI'
type: 'chore'
created: '2026-11-29'
status: 'done'
route: 'dispatch'
baseline_commit: 'cafaf377acb17e05e8aa7c7dbe402eb4d3a694a5'
review_loop_iteration: 0
story_key: '1-1-initialiser-le-dépôt-applicatif-et-sa-ci'
context:
  - '{project-root}/_bmad-output/planning-artifacts/architecture/architecture-jimi-and-the-wolf-2026-11-28/ARCHITECTURE-SPINE.md'
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Le dépôt ne contient que la planification. Aucune story ne peut démarrer sans une application Symfony qui tourne en local, des couches hexagonales vérifiées et une CI qui bloque la dérive.

**Approach:** Installer le starter symfony-docker (FrankenPHP, PHP 8.5, Symfony 8.2, PostgreSQL 18) à la racine, poser les quatre modules et `src/Shared/`, le bus de commandes transactionnel avec sa boîte d'envoi d'événements, les outils de qualité et leur CI GitHub Actions, et les fichiers open source.

## Boundaries & Constraints

**Always:**
- Versions exactes : `dunglas/frankenphp:1-php8.5`, Symfony `8.2.*`, `postgres:18-alpine` avec volume sur `/var/lib/postgresql`.
- Service `php` renommé `app` partout (compose, CI, docs). Le bloc de migration de `frankenphp/docker-entrypoint.sh` est supprimé ; l'attente de la base est conservée.
- `Domain/` (modules et `Shared/Domain/`) n'importe que du PHP, `Psr\Clock\ClockInterface` et `Symfony\Component\Uid` (la spine impose les UUID v7 de ce composant dans le domaine) ; tout autre `Symfony\` ou `Doctrine\` y est une violation deptrac.
- `command.bus` (bus par défaut) : `doctrine_transaction`, puis le middleware de collecte des événements, puis le handler. Les événements partent sur `event.bus`, routés vers `async` (`doctrine://default`, même connexion, donc même transaction). `async` : `max_retries: 3`, puis transport `failed`.
- `.env`, `.env.dev`, `.env.test` versionnés sans secret ; `.env.local` et `.env.*.local` ignorés.
- Textes en français, code en anglais, commits conventionnels en français.

**Never:**
- Pas d'entité métier, d'EasyAdmin, de sécurité, de Twig public ni de Tailwind (stories suivantes).
- Pas de base `app_dev` ni `app_contenu` (story 1.2) : la base reste `app`, et `app_test` en test.
- Pas de Node dans l'image ni en local : `tsc` ne tourne qu'en CI (et via `npx` au besoin).
- Ne pas copier `docs/`, `README.md` ni `.devcontainer/` du starter.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Commande réussie | Handler qui enregistre un agrégat émettant un événement | Écriture et ligne `messenger_messages` (queue `async`) commitées ensemble | N/A |
| Handler en échec | Handler qui lève après avoir enregistré l'événement | Rollback : ni écriture ni message | L'exception remonte |
| Pas d'événement | Commande sans agrégat | Aucun message envoyé | N/A |
| Domaine impur | Classe de `Domain/` qui importe `Doctrine\…` | `deptrac analyse` échoue | CI rouge |

</frozen-after-approval>

## Code Map

- Environnement : les commandes `docker` et tout accès réseau (Packagist, GitHub, npm) échouent dans le bac à sable et doivent être lancés hors bac à sable ; les fichiers `.env*` y sont aussi illisibles. PHP local = 8.4 : lancer les outils PHP dans le conteneur `app` (PHP 8.5). Ports locaux : `HTTP_PORT=8080 HTTPS_PORT=8443 HTTP3_PORT=8443` pour éviter les conflits.
- `/private/tmp/claude-502/-Users-jfm-Documents-MyDocs-dev-Jimi-and-the-Wolf-jimi-and-the-wolf-bmad--claude-worktrees-story-1-1-initialiser-depot-ci-071760/b4b5fd43-399f-4d40-9f16-01486baf988d/scratchpad/symfony-docker/` (clone de dunglas/symfony-docker) -- source du starter : `Dockerfile` (déjà `1-php8.5`), `compose*.yaml`, `frankenphp/`, `.github/workflows/ci.yaml` (job Docker à reprendre), `.dockerignore`, `.editorconfig`, `.gitattributes`.
- `.gitignore` -- ignore aujourd'hui `.env` et `.env.*` : à corriger.
- `.github/workflows/vitrine.yml` -- à ne pas toucher.
- `AGENTS.md`, `_bmad-output/`, `docs/draft-v0/` -- à conserver ; `README.md` y renvoie.

## Tasks & Acceptance

**Execution:**
- [x] Starter -- copier les fichiers du starter, renommer `php` en `app`, lancer `SYMFONY_VERSION=8.2.* docker compose up` pour générer le squelette -- AC1.
- [x] `composer.json` -- requérir orm-pack, messenger, doctrine-messenger, uid, clock, translation, asset-mapper ; en dev : test-pack, phpstan (+ extension-installer, phpstan-symfony, phpstan-doctrine, phpstan-phpunit), php-cs-fixer, `deptrac/deptrac` ^4 -- outillage.
- [x] `compose.yaml` -- service `database` en `postgres:18-alpine`, volume `database_data:/var/lib/postgresql`, `serverVersion=18` -- AC1.
- [x] `frankenphp/docker-entrypoint.sh` -- retirer le bloc `doctrine:migrations:migrate` -- AD-19.
- [x] `src/{Catalog,Media,Feedback,Identity}/{Domain,Application,Infrastructure,UI}/.gitkeep`, supprimer `src/Entity`, `src/Controller` vides -- AC2.
- [x] `src/Shared/Domain/` -- `AggregateId` (UUID v7, `generate()`, `fromString()`, `equals()`), `AggregateRoot` (`recordThat()`, `releaseEvents()`), `DomainEvent` (interface : `eventId()`, `occurredAt()`) -- AC2, AC4.
- [x] `src/Shared/Application/Bus/` -- `CommandBus`, `EventBus` (interfaces), `DomainEventCollector` -- ports.
- [x] `src/Shared/Infrastructure/Messenger/` -- `MessengerCommandBus`, `MessengerEventBus`, `DispatchDomainEventsMiddleware`, `DoctrineDomainEventCollector` (lit l'identity map et les insertions/suppressions planifiées de l'UnitOfWork) -- AD-14.
- [x] `config/packages/messenger.yaml`, `doctrine.yaml`, `translation.yaml`, `framework.yaml` -- bus, transports, routage, mapping XML de test, `default_locale: fr` -- AC4.
- [x] `translations/messages.fr.yaml` -- catalogue unique -- AC5.
- [x] `deptrac.yaml` -- couches par module et par niveau, `Shared` en trois couches, règles d'AD-2 -- AC2.
- [x] `phpstan.dist.neon`, `.php-cs-fixer.dist.php` (`@Symfony`), `phpunit.dist.xml` -- AC3.
- [x] `package.json`, `tsconfig.json`, `assets/app.js` (`// @ts-check`) -- `tsc --noEmit --checkJs` -- AC3.
- [x] `tests/Unit/Shared/`, `tests/Integration/Shared/Messenger/` (agrégat de test mappé en XML dans `tests/`) -- couvrir la matrice.
- [x] `.github/workflows/ci.yaml` -- jobs `quality` (PHP 8.5 : PHPStan, CS-Fixer, deptrac, `composer audit`), `tests` (service `postgres:18`), `js` (`tsc`), `docker` (build, `compose up --wait`, HTTP) -- AC3.
- [x] `LICENSE`, `README.md`, `CONTRIBUTING.md`, `.gitignore`, `.env*` -- AC5.

**Acceptance Criteria:**
- Given Docker, when `docker compose up --wait`, then `app` répond en HTTP, `bin/console --version` affiche 8.2 et `php -v` 8.5, et `database` tourne en PostgreSQL 18.
- Given le dépôt, when on lance PHPUnit, PHPStan (max), PHP-CS-Fixer (dry-run), deptrac, `tsc` et `composer audit`, then tous passent, en local et en CI.
- Given le dépôt, when un visiteur ouvre la racine, then il trouve `LICENSE` MIT, `README.md` et `CONTRIBUTING.md` conformes à la story.

## Design Notes

Ordre des middlewares : `doctrine_transaction` enveloppe la suite et fait `flush` + `commit` au retour. Le middleware de collecte, placé après, s'exécute donc dans la transaction : il appelle le handler, puis vide les événements des agrégats suivis par l'UnitOfWork et les envoie sur `event.bus`. Le transport Doctrine insère sur la même connexion, d'où l'atomicité (boîte d'envoi). « 3 tentatives » est lu comme `max_retries: 3` de Messenger.

## Verification

**Commands:**
- `docker compose exec -T app bin/phpunit` -- vert
- `docker compose exec -T app vendor/bin/phpstan analyse` -- 0 erreur
- `docker compose exec -T app vendor/bin/php-cs-fixer fix --dry-run --diff` -- 0 fichier
- `docker compose exec -T app vendor/bin/deptrac analyse` -- 0 violation ; et en échec avec une violation volontaire temporaire
- `docker compose exec -T app composer audit` -- aucun avis
- `npx --yes -p typescript tsc --noEmit -p tsconfig.json` -- 0 erreur

## Implementation Notes

- `symfony/skeleton` n'existe pas encore en 8.2 sur Packagist (dernière : v8.1.99), alors que `symfony/framework-bundle` 8.2.0 est publié. Le squelette a été généré avec `SYMFONY_VERSION=8.1.*`, puis `composer.json` (`extra.symfony.require` et contraintes `symfony/*`) passé en `8.2.*` et mis à jour : `bin/console --version` affiche 8.2.0.
- Les migrations vivent dans `migrations/` (espace `DoctrineMigrations`), hors de `src/`, pour que `src/` ne contienne que les modules, `Shared/` et `Kernel.php`. Une première migration crée la table `messenger_messages` (`auto_setup=0`).
- Les classes de `src/*/Domain/` sont exclues des services (`config/services.yaml`).
- deptrac : `Domain/` peut aussi dépendre du `Domain/` des autres modules (références par identifiant, AD-3, par exemple `ImageId` dans Brand) ; `UI/` ne voit jamais `Infrastructure/`.
- `DispatchDomainEventsMiddleware` vide aussi les événements quand le handler échoue, pour qu'ils ne fuient pas dans la commande suivante du même processus. `MessengerCommandBus` déballe `HandlerFailedException` : l'appelant reçoit l'exception du handler.
- Test d'intégration : en plus de la matrice, un échec au `flush` (clé primaire en double) prouve que la ligne déjà insérée dans `messenger_messages` est annulée avec la transaction.
- La ligne « Domaine impur » de la matrice est couverte par `tests/Architecture/DeptracTest.php` : deptrac passe sur l'arbre réel (code 0) et échoue sur `tests/Architecture/Fixture/` (classe de `Domain/` qui importe `Doctrine\ORM\EntityManagerInterface`), via une config qui importe `deptrac.yaml`. `symfony/process` est requis en dev.
- TypeScript 7.0.2 épinglé dans `package.json` et `package-lock.json` (créé par `npm install --package-lock-only`, sans `node_modules`).
- `.env` et `.env.dev` n'ont pas pu être modifiés par l'agent (permission refusée) : voir le rapport.

## Spec Change Log

## Review Triage Log

Passe 1 (Blind Hunter, Edge Case Hunter, Verification Gap).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | BH, ECH, VG | `.env`, `.env.dev`, `.env.test` non suivis : `bootEnv`, `MESSENGER_TRANSPORT_DSN`, `APP_SECRET`, `KERNEL_CLASS` manquent en CI | high | `git status` les montre `??` ; `tests/bootstrap.php` et `messenger.yaml` les lisent | patch (bloqué : fichiers interdits à l'agent, à corriger et commiter par Jef) |
| 2 | VG | L'ordre `doctrine_transaction` → collecte n'est fixé par aucun test | medium | Inverser les deux middlewares laisse les 5 tests verts (démonstration du relecteur, vérifiée sur le code) | patch |
| 3 | VG, BH | `transport->setup()` dans le test masque une migration cassée | medium | `setUpBeforeClass()` l.49 appelle `setup()`, qui recrée la table | patch |
| 4 | VG | La règle « pas de Symfony dans Domain » n'est testée que pour Doctrine | medium | Le seul fixture importe `Doctrine\ORM\EntityManagerInterface` | patch |
| 5 | BH, ECH | Le contrôle HTTP de la CI accepte la redirection 308 de Caddy sans atteindre Symfony | medium | `curl --fail-with-body http://localhost` sans `-L` ; le rapport d'implémentation note la 308 | patch |
| 6 | BH | La CI vérifie la version de PostgreSQL dans `database`, pas l'accès depuis `app` | low | `postgres --version` exécuté dans le conteneur de base | patch |
| 7 | ECH | Le collecteur initialise les proxys non chargés de l'identity map | medium | `releaseEvents()` appelé sur chaque entité ; `UnitOfWork::isUninitializedObject()` existe (l.3361) | patch |
| 8 | ECH | Une exception du collecteur dans le `catch` masque celle du handler | low | Ne survient qu'avec le cas 7, que le correctif 7 supprime | rejeté |
| 9 | BH | `.gitattributes` : `merge=ours` sans pilote défini, risqué sur un lockfile | low | Ligne `composer.lock text eol=lf merge=ours` | patch (suppression) |
| 10 | BH | `CONTRIBUTING.md` dit « aucun Node » puis donne `npx` ; diffère de la CI | low | Sections Installation et Tests | patch |
| 11 | ECH | Le commentaire de `deptrac.yaml` promet « PHP pur » alors que seuls Symfony, Doctrine et Psr sont contrôlés | low | Les autres vendors ne sont dans aucune couche | patch (commentaire exact) |
| 12 | BH | Branches non testées : suppression planifiée ; état de transaction après la clé en double | low | Aucun test ne couvre `getScheduledEntityDeletions()` ; l.97-113 sans `isTransactionActive` | patch |
| 13 | BH, ECH | Mercure `anonymous`/`subscriptions` en prod ; `compose.prod.yaml` n'échoue pas sur secret absent ; mot de passe par défaut | medium | Hérité du starter ; la prod relève d'AD-19 et des stories 6.2 et 6.4 | defer |
| 14 | BH | La CI ne construit pas la cible `frankenphp_prod` | medium | Seuls `compose.yaml` et `compose.override.yaml` sont construits | defer (story 6.2) |
| 15 | BH | Aucun consommateur de `async` (service `worker`) | medium | Pas de `messenger:consume` ; le worker relève d'AD-19 et de l'epic 4 | defer |
| 16 | ECH | L'EntityManager n'est pas vidé après une commande en échec | medium | Les entités persistées restent planifiées ; en mode worker, le resetter les vide entre requêtes, pas entre deux commandes d'une même requête | defer |
| 17 | BH | Sérialiseur PHP natif dans la boîte d'envoi : un renommage de classe casse les messages en file | medium | Aucun `serializer` configuré sur `async` | defer |
| 18 | BH, ECH | Ordre des événements entre agrégats non garanti | low | Handlers idempotents (AD-14) ; aucun consommateur ne dépend de l'ordre | rejeté |
| 19 | BH | Dockerfile dev : `symfony-lsp` non épinglé ni vérifié | low | Hérité du starter, image dev seulement ; le correctif ajoute des arguments et une somme | rejeté |
| 20 | BH | Actions et images épinglées par étiquette et non par SHA | low | Renovate (AD-21) suivra les versions | rejeté |
| 21 | BH | PHPStan lit le conteneur dev ; `phpstan-doctrine` sans `objectManagerLoader` | low | Aucune erreur manquée démontrée | rejeté |
| 22 | BH | `strict_types` absent de fichiers de recette ; `releaseEvents()` public | low | Fichiers générés par Flex ; le collecteur, hors de la hiérarchie, a besoin de l'appel public | rejeté |
| 23 | ECH | Agrégat atteint par cascade-persist non collecté | false | AD-3 : références par identifiant seulement, aucune association en cascade entre agrégats | rejeté |
| 24 | ECH | Événements enregistrés pendant le `flush` (callbacks) | false | AD-14 interdit aux listeners Doctrine d'émettre un événement | rejeté |
| 25 | ECH | Commande imbriquée sur `command.bus` | low | Aucun use case n'en dispatche un autre ; le garde-fou ajoute de l'état | rejeté |
| 26 | ECH | Identifiants PostgreSQL contenant des caractères réservés d'URL | low | Valeurs par défaut sans ces caractères ; correctif hors du simple | rejeté |
| 27 | BH | Table de l'agrégat de test créée en SQL brut | low | Fixture de test uniquement ; aucun impact applicatif | rejeté |
| 28 | VG | `tests/Architecture/` et des modifications non indexées | false | État de travail avant commit, pas un défaut du code | rejeté |
| 29 | VG | Agrégat persisté puis supprimé dans la même commande : événements perdus | low | L'agrégat n'a jamais existé en base ; cas improbable | rejeté |
