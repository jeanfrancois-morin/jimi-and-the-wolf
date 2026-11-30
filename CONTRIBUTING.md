# Contribuer à Jimi and the Wolf

Merci de votre intérêt. Ce document décrit l'installation locale, les règles de branche et de commit, et les contrôles exigés avant toute fusion.

## Installation locale

Prérequis : Docker avec Docker Compose 2.10 ou plus. Aucun PHP n'est nécessaire sur le poste. Node n'est utile que pour lancer en local le contrôle des types JavaScript ; la CI le lance de toute façon.

```console
docker compose build --pull
docker compose up --wait
docker compose exec app bin/console doctrine:migrations:migrate
```

Le site répond sur <https://localhost> (acceptez le certificat local). Si les ports 80 et 443 sont déjà pris, choisissez-en d'autres :

```console
HTTP_PORT=8080 HTTPS_PORT=8443 HTTP3_PORT=8443 docker compose up --wait
```

Le service applicatif s'appelle `app` ; la base PostgreSQL 18, `database`. L'application utilise la base `app_dev` (créée au démarrage du conteneur si elle manque), les tests la base `app_test`. `DATABASE_URL` ne porte que le serveur et les identifiants : le nom de base vient de `DATABASE_NAME` (`app_dev` par défaut), et les images sont rangées dans `var/uploads/<base>`. Un volume de développement créé avant ce changement garde ses données dans l'ancienne base `app`, qui ne sert plus : si vous n'en avez pas besoin, supprimez-la avec `docker compose exec -T database dropdb -U app app`. Les migrations ne sont jamais lancées au démarrage du conteneur : lancez-les vous-même après chaque `git pull` qui en ajoute.

Les fixtures (`doctrine:fixtures:load`) sont refusées sur toute base dont le nom ne finit ni par `_dev` ni par `_test`. Le contenu éditorial réel vit dans une instance séparée, décrite dans la section « Instance de contenu » du [`README.md`](README.md) : n'y touchez pas depuis votre instance de développement.

La configuration passe uniquement par des variables d'environnement. `.env`, `.env.dev` et `.env.test` sont versionnés et ne contiennent aucun secret. Vos surcharges personnelles vont dans `.env.local` ou `.env.<env>.local`, que Git ignore. Ne versionnez jamais de secret.

## Branches et commits

Les règles complètes sont dans [`AGENTS.md`](AGENTS.md). En résumé :

- **Une branche par story** : `story/<id>-<slug>`, par exemple `story/1-1-initialiser-depot-ci`.
- **Une pull request vers `main`** par story, fusionnée une fois la revue faite et la CI au vert. Ne regroupez jamais plusieurs stories dans une branche.
- **La révision d'un artefact déjà figé** (PRD, architecture…) passe par une branche `docs/<artefact>-<motif>` et sa propre pull request.
- **Les messages de commit** suivent les Conventional Commits, rédigés en français : `type(scope): description`, par exemple `feat(catalog): publier une apparition`.
- Le code, les identifiants et les tables sont en anglais ; l'interface et les messages sont en français, et tous les textes visibles vivent dans `translations/messages.fr.yaml`.

## Tests et contrôles exigés

La CI GitHub Actions lance les contrôles suivants sur chaque pull request. Chacun bloque la fusion en cas d'échec. Lancez-les en local avant de pousser :

```console
# Préparer la base de test (une fois, puis après chaque nouvelle migration)
docker compose exec -T app bin/console -e test doctrine:database:create --if-not-exists
docker compose exec -T app bin/console -e test doctrine:migrations:migrate --no-interaction

# Tests unitaires et d'intégration
docker compose exec -T app bin/phpunit

# Analyse statique, niveau max
docker compose exec -T app vendor/bin/phpstan analyse

# Style de code (règles Symfony) ; retirez --dry-run pour corriger
docker compose exec -T app vendor/bin/php-cs-fixer fix --dry-run --diff

# Règles de dépendance entre couches (AD-2)
docker compose exec -T app vendor/bin/deptrac analyse

# Vulnérabilités connues des dépendances
docker compose exec -T app composer audit

# Types des modules JavaScript (// @ts-check + JSDoc), sans étape de build.
# Sur le poste, avec Node ; mêmes commandes que la CI
npm ci
npm run check:js
```

Le domaine (`src/*/Domain/`) reste du PHP pur : seuls `Psr\Clock\ClockInterface` et `Symfony\Component\Uid` y sont permis. deptrac fait échouer la CI à la moindre autre dépendance vers Symfony ou Doctrine.
