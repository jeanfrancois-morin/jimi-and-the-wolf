# AGENTS.md — Jimi and the Wolf

Instructions pour les agents de code qui travaillent dans ce dépôt. Le projet est piloté avec la méthode spec-driven BMAD (v6) : les documents de planification précèdent le code et en font foi.

## Où en est le projet

La feuille de route du parcours BMAD est dans [`_bmad-output/planning-artifacts/roadmap.md`](_bmad-output/planning-artifacts/roadmap.md). Lis-la en début de session : elle donne l'étape en cours, la suivante, et la raison de cet ordre. Coche une étape quand son skill est terminé et commité.

- Les artefacts de planification sont dans `_bmad-output/planning-artifacts/`.
- `docs/draft-v0/` est une ébauche antérieure. Elle sert d'inspiration et ne fait pas foi.

## Commandes

- **PHP, Composer et la console Symfony s'exécutent dans le conteneur**, jamais sur le poste : `docker compose exec -T app composer …`, `docker compose exec -T app bin/console …`, `docker compose exec -T app vendor/bin/phpunit`. Les outils de qualité (`phpstan`, `php-cs-fixer`, `deptrac`) suivent la même forme.
- **Garde la forme exacte `docker compose exec -T app …`** : c'est elle que les autorisations de `.claude/settings.json` reconnaissent. Une variante (autre service, `docker exec`, chemin différent) déclenche une demande d'autorisation.
- **Ne préfixe pas une commande par `cd … &&`** : le shell est déjà à la racine du dépôt ou du worktree. Lance une commande par appel plutôt qu'une longue chaîne.

## Contenu éditorial réel : interdit aux agents

Jef saisit le contenu réel dans une **instance de contenu** séparée : un autre dossier (clone ou worktree sur `main`), son propre projet Compose, ses ports, sa base `app_contenu` et ses volumes `external`, pilotés par `bin/content-instance`. Une perte de ce contenu est irréversible.

- **N'utilise jamais la base `app_contenu`** : ni connexion, ni `DATABASE_NAME`, ni `POSTGRES_DB`, ni commande qui la vise. Ton instance utilise `app_dev`, PHPUnit utilise `app_test`.
- **Ne crée ni ne modifie de `.env.local`** qui sélectionne `app_contenu` ou le projet Compose de l'instance de contenu, et aucun fichier versionné ne doit la sélectionner.
- **N'agis jamais sur le dossier, les conteneurs, les volumes ni les sauvegardes (`backups/`) de l'instance de contenu**, et ne lance pas `bin/content-instance` : seul Jef s'en sert.
- Les fixtures sont refusées sur toute base dont le nom ne finit ni par `_dev` ni par `_test`. Ne contourne pas ce garde-fou.

## Hygiène de commit

### Pendant la planification

Cela concerne le brief, le PRD, l'UX, l'architecture, les epics et stories, et le sprint planning.

- **Un commit par skill BMAD terminé, directement sur `main`.** Ces skills s'enchaînent en ligne, donc une branche n'apporte rien.
- **Le commit marque un jalon.** Le message dit quel artefact est figé :
  ```
  docs(brief): finaliser le product brief
  docs(prd): finaliser le PRD
  ```
- **Le commit inclut les fichiers de trace du skill**, comme `.memlog.md` et `addendum.md`.
- **Une session qui dure plusieurs jours** peut avoir des commits intermédiaires `wip(<artefact>): …`.
- **Le même commit met à jour `roadmap.md`** en cochant l'étape.

### Pendant l'implémentation

Cela concerne `bmad-build`, une story à la fois.

- **Une branche par story** : `story/<id>-<slug>`, par exemple `story/cat-01-liste-instruments`.
- **Une PR vers `main`.** La revue `bmad-code-review` et les tests doivent passer avant le merge.
- **Un merge par story.** Ne regroupe jamais plusieurs stories dans une même branche.

### Révision d'un artefact déjà figé

Cela concerne `bmad-correct-course` ou une mise à jour du PRD ou de l'architecture en cours d'implémentation.

- **Une branche `docs/<artefact>-<motif>` et une PR**, pour que le changement et sa raison restent lisibles.

### Format des messages

- Conventional commits : `type(scope): description`, rédigés en français.
- Ne commite jamais de secrets (`.env`, clés, identifiants).
