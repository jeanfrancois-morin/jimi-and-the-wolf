---
title: 'Story 1.2 : protéger le contenu éditorial local'
type: 'chore'
created: '2026-11-30'
status: 'done'
route: 'dispatch'
baseline_commit: '7741feb65ab4d20b71e80df6325841147a170d54'
review_loop_iteration: 0
story_key: '1-2-protéger-le-contenu-éditorial-local'
context:
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Jef doit saisir son contenu réel pendant que les agents développent, mais une seule base `app` sert à tout : une fixture, un `down -v` ou une migration ratée d'un agent peut l'effacer.

**Approach:** Choisir la base par une variable (`app_dev` par défaut, `app_test` en test), refuser les fixtures hors `_dev`/`_test`, ranger les images par base, et fournir une instance de contenu (dossier, projet Compose, ports et volumes `external` à elle) pilotée par un script qui sauvegarde, restaure et met à jour en sauvegardant avant de migrer.

## Boundaries & Constraints

**Always:**
- Nom de base : un seul paramètre `app.database_name` (`%env(DATABASE_NAME)%`, `app_test` en test) alimente `dbal.dbname` et le dossier d'images `var/uploads/<base>`. `DATABASE_URL` ne porte plus de nom de base (sinon il l'emporte sur `dbname`).
- L'instance de contenu se configure par son seul `.env.local` (non versionné), lu par Compose via le script : `COMPOSE_PROJECT_NAME`, `HTTP_PORT`, `HTTPS_PORT`, `HTTP3_PORT`, `DATABASE_PORT`, `POSTGRES_DB=app_contenu`.
- Le script refuse d'agir sans `.env.local` ni `COMPOSE_PROJECT_NAME`, et `update` refuse toute branche autre que `main`.
- `update` : sauvegarde, puis migrations ; un échec de sauvegarde arrête tout avant de migrer.

**Never:**
- Aucun fichier versionné ne sélectionne `app_contenu` (le README la cite seulement comme valeur à mettre dans `.env.local`).
- Pas de VichUploader, Flysystem ni de vraie fixture (stories 1.10 et 1.13) ; pas de sauvegarde distante (AD-20, epic 6).
- Ne pas toucher `.claude/settings.json` ni les fichiers `.env*` versionnés.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Fixtures sur base autorisée | base `app_dev` ou `app_test` | la commande s'exécute | N/A |
| Fixtures sur base de contenu | base `app_contenu` (ou `app`, `app_dev_old`) | commande désactivée, aucune requête | message explicite nommant la base, code ≠ 0 |
| Sauvegarde | instance de contenu lancée | `backups/<horodatage UTC>/` avec `<base>.dump` et `uploads.tar.gz` | échec de `pg_dump` ou `tar` → code ≠ 0, dossier partiel supprimé |
| Mise à jour hors `main` | branche `story/…` | rien n'est sauvegardé ni migré | message, code ≠ 0 |

</frozen-after-approval>

## Code Map

- Environnement : `docker` et l'accès réseau (Packagist, GitHub) échouent dans le bac à sable de l'agent, à lancer hors bac à sable ; outils PHP dans le conteneur (`docker compose exec -T app …`, voir `AGENTS.md`) ; les `.env*` versionnés sont illisibles pour l'agent. Si les ports 80/443 sont pris : `HTTP_PORT=8080 HTTPS_PORT=8443 HTTP3_PORT=8443`. Aucun conteneur ne tourne au départ.
- Tests du script : PHPUnit (`symfony/process`, déjà requis) lance `bin/content-instance` avec de faux `docker` et `git` en tête de `PATH`, qui journalisent leurs appels ; couvre les lignes « Sauvegarde » et « Mise à jour hors `main` » de la matrice et l'arrêt avant migration si la sauvegarde échoue.
- `compose.yaml` -- `DATABASE_URL` sans base, `DATABASE_NAME: ${POSTGRES_DB:-app_dev}`, défaut `POSTGRES_DB` `app_dev`, nouveau volume `uploads_data:/app/var/uploads`.
- `compose.override.yaml` -- inchangé : port PostgreSQL aléatoire (`"5432"`) pour les agents ; `compose.content.yaml` le remplace.
- `config/packages/doctrine.yaml` -- `dbname_suffix` actuel (l.27) à remplacer par `dbname: '%app.database_name%'` ; `when@test` pose `app_test%env(default::TEST_TOKEN)%`.
- `frankenphp/docker-entrypoint.sh` -- la boucle d'attente fait `SELECT 1` sur la base cible : échouerait sur un volume existant sans `app_dev`. La remplacer par `doctrine:database:create --if-not-exists -q`.
- `.github/workflows/ci.yaml` -- job `tests` : `DATABASE_URL` sans base (l.72), service en `app_test` ; job `docker` : vérifier `current_database()` = `app_dev`.
- `vendor/doctrine/doctrine-bundle` 3.4.2 `ConnectionFactory::parseDatabaseUrl()` -- `array_merge($params, $parsedUrl)` : l'URL gagne, d'où l'URL sans base.
- `.env`, `.env.dev` -- illisibles et non modifiables par l'agent ; compose et CI fournissent les variables, donc pas bloquant.
- `AGENTS.md`, `README.md`, `CONTRIBUTING.md`, `.gitignore` -- documentation et `/backups/`.

## Tasks & Acceptance

**Execution:**
- [x] `composer.json` -- requérir en dev `doctrine/doctrine-fixtures-bundle` (bundle en `dev` et `test`) -- AC fixtures.
- [x] `config/services.yaml`, `config/packages/doctrine.yaml` -- paramètres `app.database_name`, `app.uploads_dir` ; `dbname` -- base par variable.
- [x] `src/Shared/Infrastructure/Console/FixturesDatabaseGuard.php` -- écouteur `console.command` sur `doctrine:fixtures:load` : lit `Connection::getDatabase()`, refuse si le nom ne finit ni par `_dev` ni par `_test` (`disableCommand()`, message traduit dans `messages.fr.yaml`).
- [x] `tests/Unit/Shared/Infrastructure/Console/FixturesDatabaseGuardTest.php`, `tests/Integration/Shared/Console/` -- matrice (bases autorisées et refusées, autre commande ignorée) ; l'écouteur est branché et `app.uploads_dir` finit par `app_test`.
- [x] `compose.yaml`, `compose.override.yaml`, `compose.content.yaml` -- variables et volumes ; le fichier de contenu déclare `database_data` et `uploads_data` `external` nommés `${COMPOSE_PROJECT_NAME}_…` et publie `${DATABASE_PORT}:5432` (`!override`).
- [x] `frankenphp/docker-entrypoint.sh` -- attente par création idempotente de la base.
- [x] `bin/content-instance` -- script shell (`up`, `down`, `backup`, `restore <horodatage>`, `update`, `compose …`) : `docker compose --env-file .env.local -f compose.yaml -f compose.override.yaml -f compose.content.yaml` ; `up` crée les volumes externes manquants ; `restore` demande confirmation.
- [x] `.github/workflows/ci.yaml` -- bases et contrôle `current_database()`.
- [x] `AGENTS.md` -- interdiction d'utiliser `app_contenu`, de créer un `.env.local` qui la sélectionne, d'agir sur le dossier ou les conteneurs de l'instance de contenu.
- [x] `README.md` -- section « Instance de contenu » : clone ou worktree sur `main`, `.env.local` type, commandes du script, restauration ; `CONTRIBUTING.md` et `.gitignore` (`/backups/`) à jour.

**Acceptance Criteria:**
- Given le dépôt, when un agent lance `docker compose up --wait`, then l'application utilise `app_dev`, PHPUnit utilise `app_test`, et `git grep app_contenu` ne trouve que le README et `AGENTS.md`.
- Given une instance de contenu de vérification dans un autre dossier, when elle tourne en même temps que l'instance de dev, then conteneurs, ports, base et volumes diffèrent, et `bin/content-instance compose down -v` laisse ses deux volumes.
- Given cette instance, when `backup` puis `restore` sont lancés, then la base et les images retrouvent leur état sauvegardé.

## Design Notes

L'URL sans nom de base laisse `dbname` venir de la config : `postgresql://app:pw@database:5432?serverVersion=18&charset=utf8`. Le dossier d'images dérive du même paramètre, donc démonstration (`app_dev`), tests et contenu ne partagent jamais un fichier, même dans un volume commun. Compose ne lit qu'un fichier d'interpolation : avec `--env-file .env.local`, le `.env` Symfony n'est pas lu par Compose, ce qui évite d'interpréter sa syntaxe.

## Verification

**Commands:**
- `docker compose exec -T app bin/phpunit` -- vert
- `docker compose exec -T app vendor/bin/phpstan analyse`, `php-cs-fixer fix --dry-run`, `deptrac analyse`, `composer audit` -- 0 erreur
- `docker compose exec -T app bin/console dbal:run-sql "SELECT current_database()"` -- `app_dev`

**Manual checks (if no CLI):**
- Instance de vérification dans un dossier temporaire (`COMPOSE_PROJECT_NAME=jimi-contenu-verif`) : `up`, `fixtures:load` refusé, `backup`, `restore`, `compose down -v`, volumes présents ; puis nettoyage de ses volumes.

## Implementation Notes

- DoctrineBundle 3.4 refuse `dbname` à côté de `url` (« Setting the "doctrine.dbal.dbname" option while the "url" one is defined is not allowed », validation de `Configuration.php`). `doctrine.yaml` n'utilise donc plus `url` : `host`, `port`, `user`, `password` viennent de `DATABASE_URL` par `%env(string:key:…:url:DATABASE_URL)%`, `dbname` de `%app.database_name%`, `driver: pdo_pgsql`, `server_version: '18'`, `charset: utf8` sont explicites. Effet de bord utile : un nom de base resté dans `DATABASE_URL` (par exemple dans le `.env` versionné, illisible pour l'agent) est ignoré au lieu de l'emporter. `compose.yaml` et la CI retirent quand même le nom de l'URL.
- `env(DATABASE_NAME): app_dev` sert de défaut quand la variable manque (hors conteneur, job `quality` de la CI) ; le test pose `app_test%env(default::TEST_TOKEN)%` dans `when@test` de `config/services.yaml`.
- Le garde-fou accepte `_test` suivi de chiffres (`app_test3`, jeton ParaTest), sinon il refuserait les bases de test parallèles. Il lit le nom configuré dans `Connection::getParams()['dbname']`, sans aucune requête ; code de sortie 113 (`RETURN_CODE_DISABLED`).
- `bin/content-instance` exige aussi `POSTGRES_DB` dans `.env.local` et refuse un nom en `_dev` ou `_test[chiffres]` (les fixtures y seraient permises) ; volumes externes `<projet>_content_database` et `<projet>_content_uploads` (noms distincts de ceux d'un `docker compose` nu), port PostgreSQL lié à `127.0.0.1` ; `update` = branche `main`, sauvegarde, `git pull --ff-only`, `up --wait --build`, `composer install`, migrations, avec la commande `restore` de la sauvegarde affichée si une étape échoue ; `restore` = vérification du dump (`pg_restore --list`) et de l'archive (`tar -tzf`), sauvegarde de sécurité `<horodatage>-avant-restauration`, puis `dropdb --force`, `createdb`, `pg_restore --exit-on-error`, remplacement de `var/uploads/<base>`, redémarrage de `app`.
- La recette Flex de `doctrine/doctrine-fixtures-bundle` créait `src/DataFixtures/AppFixtures.php` : supprimé (pas de vraie fixture avant 1.13).
- `.dockerignore` exclut `backups/` pour qu'une image construite depuis l'instance de contenu n'embarque pas les sauvegardes. Le README conseille `IMAGES_PREFIX` dans `.env.local`, pour que l'image de l'instance de contenu ne partage pas l'étiquette `app-dev`.
- Vérification manuelle faite dans une copie du dépôt (scratchpad, `.env` minimal écrit pour l'occasion) avec `COMPOSE_PROJECT_NAME=jimi-contenu-verif` en parallèle de l'instance de dev : `up`, `current_database()` = `app_contenu`, `fixtures:load` refusé (113), `backup`, modification, `restore` (marqueur et image revenus, table ajoutée disparue), `compose down -v` laisse les deux volumes, données présentes après un nouvel `up` ; volumes, image et dossier nettoyés ensuite.

- Après revue : la base CI de contrôle de la config de contenu est `app_ci_content` (pas `app_contenu_ci`), et le message de refus du script ne cite plus `app_contenu`, pour que seuls `README.md` et `AGENTS.md` la mentionnent. Recréation de `app_dev` sur volume existant vérifiée en local (`dropdb`, redémarrage, `current_database()` = `app_dev`).

## Spec Change Log

## Review Triage Log

Passe 1 (Blind Hunter, Edge Case Hunter, Verification Gap).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | BH, ECH | Un `docker compose` nu dans le dossier de contenu (nom de dossier = `COMPOSE_PROJECT_NAME` du README) adresse les volumes `jimi-contenu_database_data` non externes : `down -v` peut les supprimer, `up` y lance `app_dev` avec fixtures permises | high | Les noms externes `${COMPOSE_PROJECT_NAME}_database_data` sont exactement ceux que Compose donne aux volumes du projet par défaut | patch (noms externes distincts : `…_content_database`, `…_content_uploads`) |
| 2 | ECH | `POSTGRES_DB` de contenu finissant par `_dev`/`_test` : garde-fou des fixtures contourné | medium | `load_config` n'examine pas le nom | patch (refus dans le script) |
| 3 | BH | Port PostgreSQL de contenu publié sur toutes les interfaces avec le mot de passe par défaut | medium | `compose.content.yaml` : `${DATABASE_PORT}:5432` | patch (`127.0.0.1:`) |
| 4 | BH, ECH, VG | `restore` supprime la base avant d'avoir validé la sauvegarde, sans sauvegarde de l'état courant ; un échec laisse base vide ou images non restaurées | high | `dropdb` précède `pg_restore` ; `set -e` sort au premier échec | patch (sauvegarde de sécurité, `pg_restore --list` et `tar -tzf` avant `dropdb`) |
| 5 | BH | `update` : migration en échec sans indication de la sauvegarde à restaurer | low | La sauvegarde est faite mais son chemin n'est pas rappelé à l'échec | patch (message) |
| 6 | BH | En prod, `DATABASE_NAME` absent retombe sur `app_dev` | medium | `env(DATABASE_NAME): app_dev` sans `when@prod` | defer (epic 6, config de prod) |
| 7 | BH, ECH | Paramètres de la chaîne de requête de `DATABASE_URL` ignorés ; `POSTGRES_CHARSET` de compose sans effet | low | `doctrine.yaml` fixe driver, version et charset | patch (retirer la chaîne de requête de compose et CI) |
| 8 | BH, ECH | Test `uploads_dir` en échec sous ParaTest | low | `assertStringEndsWith('/var/uploads/app_test')` alors que le paramètre suit `TEST_TOKEN` | patch (expression régulière) |
| 9 | BH, ECH, VG | `getDatabase()` interroge le serveur, contrairement au docblock ; base absente → exception brute | medium | DBAL 4 `Connection::getDatabase()` exécute `SELECT current_database()` | patch (lire `getParams()['dbname']`) |
| 10 | BH | `--em` vers une autre connexion | low | Une seule connexion existe | rejeté |
| 11 | BH, ECH | Lecture de `.env.local` par `env_value` différente de Compose (`export`, commentaires en ligne, variables du shell) | low | Un nom erroné fait échouer `pg_dump` bruyamment | rejeté |
| 12 | BH, ECH | Sauvegardes sans rotation ni contrôle d'intégrité ; sauvegarde interrompue laisse un dossier partiel | low | Validation ajoutée au `restore` (n°4) | rejeté |
| 13 | BH | Règles d'`AGENTS.md` non appliquées par des `deny` dans `.claude/settings.json` | medium | Aucune règle de refus correspondante | defer (fichier de contexte agent, à décider par Jef) |
| 14 | BH, VG | Aucune vérification de la config fusionnée du contenu (`DATABASE_NAME` = `POSTGRES_DB`, volumes `external` et noms) | medium | Le faux `docker` ne lit pas le YAML ; la CI ne charge pas `compose.content.yaml` | patch (étape CI `compose config --format json`) |
| 15 | VG | Chemin « base absente sur volume existant » de l'entrypoint jamais exercé | medium | Volume CI neuf : `app_dev` créée par l'image | patch (étape CI : `dropdb`, redémarrage, contrôle) |
| 16 | BH | Tests du script manquants (traversée, échec de `git pull`, volumes existants, `pg_restore` en échec) | low | Branches non couvertes | patch (tests des chemins de `restore` modifiés) |
| 17 | BH, ECH | Données des volumes de dev existants laissées dans `app` sans le dire | low | `POSTGRES_DB` passe de `app` à `app_dev` | patch (une phrase dans CONTRIBUTING) |
| 18 | BH | Diff de revue sans fichiers de verrouillage ni spec | false | `composer.lock` n'ajoute que `doctrine/data-fixtures` et `doctrine/doctrine-fixtures-bundle` ; la spec est exclue à dessein | rejeté |
| 19 | ECH | `COMPOSE_PROJECT_NAME` égal à celui de l'instance de dev | low | Choix explicite de Jef, README donne un nom distinct | rejeté |
| 20 | ECH | Autres commandes destructrices non gardées | low | L'intention ne vise que les fixtures ; AGENTS.md interdit le reste | rejeté |
| 21 | ECH | Utilisateur sans `CREATEDB` ni accès à `postgres` | low | Utilisateur superutilisateur dans compose ; prod en epic 6 | rejeté |
| 22 | ECH | `compose.override.yaml` non modifié | false | Code Map : « inchangé » | rejeté |
| 23 | VG | `app.uploads_dir` sans consommateur | low | Consommé par VichUploader en 1.10 | rejeté |
