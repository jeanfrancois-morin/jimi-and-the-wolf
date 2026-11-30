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

## Licence

[MIT](LICENSE).
