# Jimi and the Wolf

Jimi and the Wolf relie des instruments iconiques aux passages de morceaux célèbres où on les entend. Le nom est un clin d'œil à *Pierre et le Loup* de Prokofiev, où chaque personnage est un instrument. Le visiteur entre par un instrument, un morceau ou un artiste, lit une anecdote sourcée, puis écoute le passage au moment exact où l'instrument sonne.

C'est un projet passion, publié en open source sous licence MIT. C'est aussi une vitrine : un produit livré de bout en bout et piloté avec une méthode spec-driven.

## La démarche BMAD

Le projet suit la méthode [BMAD](https://github.com/bmad-code-org/BMAD-METHOD) (v6) : les documents de planification précèdent le code et en font foi. Chaque étape produit un artefact versionné, et les agents de code implémentent ensuite les stories une par une.

Tous les artefacts sont dans [`_bmad-output/`](_bmad-output/) :

- [`planning-artifacts/`](_bmad-output/planning-artifacts/) : le product brief, le PRD, l'UX (`DESIGN.md`, `EXPERIENCE.md`), la spine d'architecture, les epics et stories ;
- [`planning-artifacts/roadmap.md`](_bmad-output/planning-artifacts/roadmap.md) : la feuille de route du parcours, avec l'étape en cours ;
- [`implementation-artifacts/`](_bmad-output/implementation-artifacts/) : le suivi de sprint et les spécifications de chaque story.

Les instructions destinées aux agents de code sont dans [`AGENTS.md`](AGENTS.md). Le dossier [`docs/draft-v0/`](docs/draft-v0/) est une ébauche antérieure : il sert d'inspiration et ne fait pas foi.

## La pile technique

- Symfony 8.2 sur PHP 8.5, servi par FrankenPHP (starter [symfony-docker](https://github.com/dunglas/symfony-docker)) ;
- PostgreSQL 18 et Doctrine ORM 3 ;
- une architecture hexagonale légère : modules `Catalog`, `Media`, `Feedback` et `Identity`, chacun en `Domain/Application/Infrastructure/UI`, plus `src/Shared/` ; les couches sont vérifiées par deptrac ;
- les mutations passent par un bus de commandes Messenger transactionnel, et les événements du domaine par une boîte d'envoi Doctrine.

## Démarrer

Il suffit de Docker :

```console
docker compose build --pull
docker compose up --wait
```

L'installation détaillée, les tests et les règles de contribution sont dans [`CONTRIBUTING.md`](CONTRIBUTING.md).

## Instance de contenu

Le contenu éditorial réel vit dans une instance à part, pour qu'aucune fixture, aucun `docker compose down -v` ni aucune migration ratée de l'instance de développement ne puisse l'effacer. Elle a son propre dossier, son projet Compose, ses ports, sa base et ses volumes `external`, que `docker compose down -v` ne supprime jamais.

L'instance de développement utilise la base `app_dev`, les tests `app_test`. Les fixtures sont refusées sur toute base dont le nom ne finit ni par `_dev` ni par `_test`, et les images sont rangées par base dans `var/uploads/<base>`.

### Mise en place

Dans un dossier distinct, sur la branche `main` : un clone (recommandé) ou un worktree.

```console
git clone https://github.com/jeanfrancois-morin/jimi-and-the-wolf.git ../jimi-contenu
cd ../jimi-contenu
```

Créez-y un `.env.local` (jamais versionné), seule configuration de l'instance :

```dotenv
COMPOSE_PROJECT_NAME=jimi-contenu
IMAGES_PREFIX=jimi-contenu-
HTTP_PORT=8180
HTTPS_PORT=8543
HTTP3_PORT=8543
DATABASE_PORT=55432
POSTGRES_DB=app_contenu
```

Choisissez des ports libres, différents de ceux de l'instance de développement. `POSTGRES_DB` ne doit finir ni par `_dev` ni par `_test` : le script refuse ces noms, qui acceptent les fixtures. Le port PostgreSQL n'est publié que sur `127.0.0.1`.

Ne lancez jamais `docker compose` tel quel dans le dossier de l'instance de contenu : passez toujours par `bin/content-instance` (au besoin `bin/content-instance compose …`). Ses volumes externes s'appellent `<COMPOSE_PROJECT_NAME>_content_database` et `<COMPOSE_PROJECT_NAME>_content_uploads`. Puis :

```console
bin/content-instance up
bin/content-instance compose exec -T app bin/console doctrine:migrations:migrate --no-interaction
```

Le back-office répond alors sur <https://localhost:8543>.

### Commandes

`bin/content-instance` refuse d'agir sans `.env.local` ni `COMPOSE_PROJECT_NAME`.

| Commande | Effet |
|----------|-------|
| `up` | crée les volumes externes manquants et démarre l'instance |
| `down` | arrête l'instance ; ses volumes sont conservés |
| `backup` | écrit `backups/<horodatage UTC>/` avec `<base>.dump` (`pg_dump`) et `uploads.tar.gz` (images) ; en cas d'échec, le dossier partiel est supprimé |
| `restore <horodatage>` | remplace la base et les images par une sauvegarde, après confirmation |
| `update` | sur `main` seulement : sauvegarde, `git pull --ff-only`, reconstruction, `composer install`, migrations ; un échec de la sauvegarde arrête tout avant la migration |
| `compose <arguments>` | lance `docker compose` avec la configuration de l'instance |

Si une étape de `update` échoue après la sauvegarde, le script affiche le dossier de cette sauvegarde et la commande `bin/content-instance restore <horodatage>` qui ramène l'état d'avant la mise à jour.

Les sauvegardes restent sur le poste, dans `backups/` (ignoré par Git) : copiez-les ailleurs pour vous protéger d'une panne du disque.

### Restaurer

```console
ls backups/
bin/content-instance restore 20261130T142500Z
```

Tapez `oui` pour confirmer. Le script vérifie d'abord que le dump et l'archive sont lisibles (sinon rien n'est modifié), puis sauvegarde l'état actuel dans `backups/<horodatage>-avant-restauration/` et affiche la commande pour y revenir. Ensuite seulement, la base est supprimée puis recréée depuis `<base>.dump`, le dossier `var/uploads/<base>` est remplacé par l'archive, puis le conteneur `app` redémarre.

## Licence

[MIT](LICENSE).
