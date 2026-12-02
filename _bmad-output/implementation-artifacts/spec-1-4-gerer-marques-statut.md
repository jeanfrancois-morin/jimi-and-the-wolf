---
title: 'Story 1.4 : gérer les marques et leur statut'
type: 'feature'
created: '2026-11-30'
status: 'done'
baseline_commit: '79957897d0deace26cba34df1ee11cb46c83858b'
route: 'dispatch'
review_loop_iteration: 0
story_key: '1-4-gérer-les-marques-et-leur-statut'
context:
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Le back-office n'a aucune fiche : Jef ne peut pas saisir les fabricants, et aucun modèle (1.5) ne peut exister sans marque.

**Approach:** Premier agrégat du Catalog, `Brand`, avec ses use cases `CreateBrand`, `UpdateBrand`, `PublishBrand`, `UnpublishBrand`, `DeleteBrand`, le service de slug du domaine, le statut éditorial porté par le composant Workflow, et un CRUD EasyAdmin dont les formulaires sont liés aux commandes. Cette story pose le patron que suivront Model, Artist, Song et Appearance.

## Boundaries & Constraints

**Always:**
- Toute mutation passe par `CommandBus` ; `persistEntity()`, `updateEntity()`, `deleteEntity()` et les actions Publier/Dépublier envoient une commande et n'appellent jamais `persist()` ni `flush()`.
- Domaine pur : `Brand`, `Slug`, le service de slug et le port de la règle de suppression n'importent ni Symfony ni Doctrine (deptrac).
- Statut : places `draft`/`published`, transitions `publish`/`unpublish` d'un workflow Symfony `editorial_status` (`state_machine`) ; création en `draft` ; `firstPublishedAt` posé à la première publication, jamais effacé.
- Nom : espaces de début et de fin retirés, espaces internes réduits à un seul, caractères de contrôle et de format (`\p{C}`) refusés, 150 caractères au plus après nettoyage.
- Slug : unique parmi les marques, produit par le service de slug du domaine à la création ; translittération ASCII en minuscules (`Höfner` → `hofner`) ; coupé à 150 caractères (sans tiret final) avant le suffixe de collision `-2`, `-3`…
- Publier, dépublier et supprimer se font en POST seulement ; Publier et Dépublier refusent aussi une requête dont `Origin` (ou, à défaut, `Referer`) n'est pas l'hôte du back-office, puis reviennent à la page d'où vient l'action (liste ou édition).
- Pas de suppression groupée ni de page détail EasyAdmin pour les marques : liste, création, modification, suppression unitaire.
- Liste triée par nom, collation française insensible aux accents ; `badge-status` « Brouillon » / « Publié » sur les jetons.
- Textes dans `messages.fr.yaml` ; tout accès sous `^/admin` reste derrière le voter de 1.3.
- Décision (Jef, AD-10) : le nom est figé en 1.4 ; seul `RenameBrand` (story 1.12) le changera. Le formulaire de modification ne porte que la présentation.
- Décision (Jef) : la présentation est facultative, y compris pour publier.
- Décision (Jef) : la présentation se saisit dans l'éditeur riche d'EasyAdmin (`TextEditorField`, Trix) et se stocke en HTML. Le HTML est assaini à l'écriture par un port d'Application implémenté avec `symfony/html-sanitizer`, sur une liste blanche des balises de Trix sans pièce jointe (`div`, `p`, `br`, `strong`, `em`, `del`, `a[href]` http/https/mailto avec `rel="noopener noreferrer"` imposé et sans `target`, `h2`, `h3`, `blockquote`, `pre`, `ul`, `ol`, `li`) ; les boutons de pièce jointe et de titre `h1` de Trix sont masqués, un `h1` ou un `h4` à `h6` collé perd sa balise et garde son texte (la page publique a déjà son `h1`). Décision (Jef, après revue) : deux niveaux d'intertitre, `h2` et `h3`, avec leurs boutons « H2 » et « H3 » ajoutés à la barre d’outils de Trix ; un clic sur l’autre niveau remplace celui de la ligne (Trix seul désactive le bouton). Une présentation vide ou réduite à des balises vides est stockée vide.

**Never:**
- Pas de modèle, d'image, de vedette, de renommage, ni de page publique ou `/apercu` de marque.
- Pas de Foundry (story 1.13) ni d'événement du domaine sans consommateur.
- Ne jamais viser `app_contenu`.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Création | nom « Fender », présentation | marque `draft`, slug `fender`, retour à la liste | N/A |
| Collision de slug | « Fender » existe déjà | nouvelle marque, slug `fender-2` | N/A |
| Nom invalide | vide, espaces seuls, > 150 caractères, ou sans lettre ni chiffre (`!!!`) | rien n'est créé | erreur sous le champ, saisie conservée |
| Publier | marque `draft` | `published`, `firstPublishedAt` = maintenant | N/A |
| Dépublier puis republier | marque publiée le J1 | `draft` puis `published`, `firstPublishedAt` reste J1 | N/A |
| Transition impossible | publier une marque déjà publiée (POST rejoué) | rien ne change | message flash traduit |
| Supprimer | marque sans modèle | supprimée par `DeleteBrand` | N/A |
| Supprimer avec modèles | port `BrandModels` répond oui (test unitaire en mémoire) | rien n'est supprimé | `BrandHasModels`, message flash traduit |
| Action en GET | `GET …/publish` | rien ne change | 405 |
| POST d'une autre origine | `POST …/publish` avec `Origin` étranger | rien ne change | 403 |
| Nom long translittéré | 150 caractères, dont des `ß` | slug de 150 caractères au plus, plus le suffixe éventuel | N/A |
| HTML hostile | `<script>`, `onclick=`, `<a href="javascript:…">`, `<img>` dans la présentation | balises et attributs retirés, texte conservé | N/A |

</frozen-after-approval>

## Code Map

- Environnement (cf. specs 1.2, 1.3) : `composer`, `docker` et le réseau échouent dans le bac à sable, à lancer hors bac à sable ; outils PHP via `docker compose exec -T app …` ; `.env*` illisibles.
- `src/Identity/Domain/User.php`, `UserId.php`, `UserRepository.php` -- style à reprendre : constructeur privé, id stocké en chaîne, fabrique nommée, accesseurs sans `get`, exceptions typées à fabriques statiques.
- `src/Identity/Application/CreateAuthor*.php` -- style commande `readonly` + handler sans attribut, branché par le prototype `command_handlers` de `config/services.yaml`.
- `src/Identity/Infrastructure/Doctrine/` -- repository Doctrine (`persist` seulement, le middleware `doctrine_transaction` flushe) et mapping XML (`guid`, `datetime_immutable`).
- `config/services.yaml` -- lier `BrandRepository` et `BrandModels` comme `UserRepository`.
- `config/packages/doctrine.yaml` -- ajouter le mapping `Catalog` (exemple déjà commenté).
- `src/Catalog/Infrastructure/Admin/DashboardController.php` -- `create_shortcuts` (lien « Créer une marque ») et entrée de menu « Marques ».
- `vendor/easycorp/easyadmin-bundle/src/Controller/AbstractCrudController.php` -- `new()` appelle `EntityDto::setInstance($form->getData())`, qui refuse un objet d'une autre classe que l'entité : `new()` doit être surchargé ; `edit()` passe l'entité, pas les données du formulaire, à `updateEntity()`.
- `vendor/easycorp/easyadmin-bundle/templates/crud/action.html.twig` -- `renderAsForm()` rend un `<form method="POST">` sans jeton CSRF.
- `assets/styles/admin.css` -- `--badge-success-*`/`--badge-secondary-*` déjà branchés sur les jetons ; compléter pour `badge-status` (rayon `sm`, typo caption).
- `tests/Functional/Identity/BackOfficeAccessTest.php` -- précédent : `TRUNCATE`, auteur créé par le bus, connexion du client.
- `tests/Architecture/BackOfficeAcceptanceTest.php` -- y figer « pas de `persist(`/`flush(` dans `*/Infrastructure/Admin/` ».
- `DoctrineSlugRegistry` -- ne consulte que `brand` ; la table d'historique d'AD-10 (un slug de l'historique compte comme collision) l'étendra en 1.7 et 1.12.
- `compose.yaml` -- `postgres:18-alpine` fournit bien la collation `fr-x-icu` (vérifié).
- `config/packages/framework.yaml` -- cookie de session `SameSite=Lax` (défaut de Symfony, non surchargé).

## Tasks & Acceptance

**Execution:**
- [x] `composer.json` -- `symfony/workflow` et `symfony/html-sanitizer` 8.2.
- [x] `src/Catalog/Domain/` -- `Slug` (objet-valeur, `fromText()` par `\Transliterator`), `SlugService` + port `SlugRegistry`, `EditorialStatus`, interface `Publishable`, `Brand`, `BrandId`, `BrandRepository`, port `BrandModels`, exceptions (`InvalidBrandName`, `BrandNotFound`, `BrandHasModels`, `TransitionNotAllowed`).
- [x] `src/Catalog/Application/` -- les cinq commandes et handlers ; ports `EditorialWorkflow` et `RichTextSanitizer`.
- [x] `src/Catalog/Infrastructure/` -- `DoctrineBrandRepository`, `DoctrineSlugRegistry`, `DoctrineBrandModels` (toujours faux tant que Model n'existe pas, remplacé en 1.5), mapping XML, `SymfonyEditorialWorkflow` + marking store qui appelle `publish()`/`unpublish()` du domaine, `SymfonyRichTextSanitizer` (+ `config/packages/html_sanitizer.yaml`).
- [x] `config/packages/workflow.yaml` -- `editorial_status`, `supports: Brand`.
- [x] `src/Catalog/Infrastructure/Admin/` -- base `CommandCrudController` réutilisable (création null, formulaires à `data_class` = commande via un data mapper, `new()` surchargé) et `BrandCrudController` (actions POST Publier/Dépublier, flash sur refus).
- [x] `templates/admin/`, `assets/styles/admin.css`, `translations/messages.fr.yaml` -- badge, libellés, messages.
- [x] `migrations/` -- table `brand` (slug unique, nom en collation `fr-x-icu`).
- [x] Tests : unitaires (`Slug`, `SlugService`, `Brand`, handlers sur repositories en mémoire dont le refus de suppression) ; intégration (workflow réel : `firstPublishedAt` conservé) ; fonctionnels (créer, lister avec badge, publier, dépublier, modifier, supprimer, 405 en GET, 403 sur `Origin` étranger, erreur de nom, HTML assaini) ; architecture.

**Acceptance Criteria:**
- Given le tableau de bord, when Jef l'ouvre, then le bloc « Créer » propose « Créer une marque » et le menu « Marques ».
- Given le code, when on cherche `->persist(` ou `->flush(` dans `src/*/Infrastructure/Admin/`, then rien n'est trouvé (test d'architecture).
- Given la CI, then PHPUnit, PHPStan max, PHP-CS-Fixer, deptrac et `composer audit` passent.

## Implementation Notes

- Implémenté directement dans la session (sans sous-agent). Dépendances : `symfony/workflow` et `symfony/html-sanitizer` 8.2.0 ; la recette du workflow n'a créé aucun fichier, `config/reference.php` et `config/schema.json` sont régénérés.
- Domaine : `Catalog/Domain/{Brand,Slug,Editorial}`. Le mapping XML d'une classe de sous-espace de noms se nomme `Brand.Brand.orm.xml`. `SlugService` est déclaré à la main dans `config/services.yaml` (Domain/ est exclu de l'autoconfiguration). `Brand::assertCanBeDeleted(BrandModels)` porte la règle de suppression.
- Workflow : `editorial_status` en `state_machine`, marking store `EditorialStatusMarkingStore` (lit `editorialStatus()`, écrit par `publish($clock->now())`/`unpublish()`) ; `SymfonyEditorialWorkflow` traduit `NotEnabledTransitionException` en `TransitionNotAllowed`.
- Assainissement : sanitizer `app.rich_text` ; les éléments inconnus sont supprimés avec leur contenu (script, style, img), `h1` et `h4` à `h6` et quelques balises de mise en forme sont « bloqués » (balise retirée, texte gardé) ; `<br>` ressort en `<br />` ; `max_input_length` porté à 200 000 octets.
- EasyAdmin : `CommandCrudController` (abstrait, générique) réécrit `new()` (même événements et contrôles qu'EasyAdmin, mais `handleRequest()` direct au lieu du `handleFormRequest()` privé), mémorise le formulaire d'édition pour `updateEntity()`, et fournit `runAction()` (POST, contrôle `Origin`/`Referer`, retour au `Referer` du même hôte, sinon à la liste). Les attributs PHP ne s'héritent pas : `#[IsGranted]` est sur chaque contrôleur concret. Le champ Trix est un `<textarea>` caché.
- Le message « marque avec modèles » est vérifié de bout en bout en remplaçant `DoctrineBrandModels` dans le conteneur de test (`disableReboot()`).
- Test d'architecture ajouté : aucun `->persist(`/`->flush(` dans `src/*/Infrastructure/Admin/`. Le test du tableau de bord de 1.3 attend désormais « Créer une marque ».
- Instable, antérieur à la story : `BackOfficeAccessTest::testAnAuthorSignsOutThroughTheLinkThatCarriesTheCsrfToken` a échoué une fois sur huit exécutions de la suite complète (403 « Invalid CSRF token » sur le lien de déconnexion, puis fin prématurée du processus PHP) ; il passe seul et dans les sept autres exécutions. Aucun fichier touché par cette story n'intervient dans la déconnexion.
- Migration `Version20261130202502` jouée sur `app_dev` et `app_test` ; avant de la jouer sur l'instance de contenu, Jef fait sa sauvegarde (story 1.2).

## Spec Change Log

## Review Triage Log

Relecture de la spec avant approbation (à la demande de Jef).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | relecture | `h1` permis dans la présentation : double `h1` sur la page publique (RGAA) | medium | Trix propose un bouton titre qui produit `<h1>` | patch (Jef : pas de `h1` ; `h2` et `h3` ajoutés ensuite, boutons dans `assets/admin.js`) |
| 2 | relecture | Suppression groupée : lot supprimé en partie si une marque a des modèles | medium | `batchDelete()` appelle `deleteEntity()` entité par entité | patch (désactivée) |
| 3 | relecture | Actions POST sans jeton, SameSite ne couvre pas un sous-domaine | medium | `action.html.twig` sans champ caché ; `cookie_samesite` = `lax` | patch (contrôle d'Origin) |
| 4 | relecture | Nom non normalisé, slug allongé par la translittération | medium | `ß` → `ss`, `æ` → `ae`, plus le suffixe | patch |
| 5 | relecture | Liens sans `rel` | low | HTML stocké puis affiché tel quel | patch |
| 6 | relecture | Retour après Publier/Dépublier non précisé | low | spec muette | patch |
| 7 | relecture | Page détail inutile | low | liste et édition suffisent | patch (désactivée) |
| 8 | relecture | Historique des slugs absent | low | table créée en 1.7/1.12 | patch (note) |
| 9 | relecture | Course sur l'index unique du slug | low | Jef saisit seul (cf. 1.3, constat 18) | rejeté |

Passe 1 de revue du code (Blind Hunter, Edge Case Hunter, Verification Gap).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 10 | BH | Nom avec balises exécuté dans le titre de la page d'édition | high | `crud/edit.html.twig` affiche le titre personnalisé en `\|trans\|raw` ; `normalizeName()` accepte `<` et `>` | patch (nom échappé, test) |
| 11 | BH, ECH | `new()` réécrit sans `AfterEntityPersistedEvent` alors que le docblock promet les mêmes événements | medium | `AbstractCrudController::new()` l. 370-378 | patch (événement avec l'entité créée, docblock corrigé : pas de `Before…` ni d'upload) |
| 12 | BH, ECH | Suppression refusée : EasyAdmin envoie quand même `AfterEntityDeletedEvent` | medium | le flash était posé dans `deleteEntity()`, puis `delete()` continuait | patch (`CommandRefused`, `delete()` surchargé) |
| 13 | BH, ECH | Un seul message pour quatre causes de nom refusé (caractère invisible collé) | medium | `addCommandErrorToForm()` traduisait toujours la même clé | patch (code d'exception, quatre messages, test) |
| 14 | VG | Rejet d'un `Referer` étranger, d'`Origin: null` jamais testé | medium | aucun test n'envoie ces en-têtes | patch (tests, plus port différent) |
| 15 | BH | `Origin` du même hôte et retour à la liste sans `Referer` jamais testés | low | seuls des `Referer` automatiques de BrowserKit | patch (test) |
| 16 | VG | Conversion `UnsluggableText` → `InvalidBrandName` jamais exécutée | medium | `'!!!'` est refusé avant `uniqueSlug()` ; `ー` (`\p{Lm}`) passe `normalizeName()` et donne un slug vide (vérifié dans le conteneur) | patch (test) |
| 17 | ECH | Le formulaire de création garde `data_class` = `Brand`, la spec dit la commande | low | seul `createEditFormBuilder()` posait `data_class` | patch (`createCommandClass()`) |
| 18 | BH | Docblock de `Brand::create()` : « already normalized » alors qu'il normalise | low | `create()` appelle `normalizeName()` | patch (docblock) |
| 19 | ECH | Marking store : toute place inconnue devient `draft` en silence | low | ternaire sur `published` | patch (`EditorialStatus::from()`, une seule place) |
| 20 | BH, ECH | `updateEntity()` sans traitement d'erreur : `BrandNotFound` → 500 | low | EasyAdmin charge l'entité depuis la route avant l'action : une marque supprimée répond 404, l'erreur n'est atteignable que par une course dans la même requête ; le besoin réel viendra avec les règles de modification de 1.5 | defer |
| 21 | ECH | `BrandNotFound` sur Publier/Dépublier d'une marque supprimée → 500 | false | `brandOf()` lève une 404 quand EasyAdmin ne trouve pas l'entité | rejeté |
| 22 | BH, ECH | Présentation > 200 000 octets tronquée sans avertissement | low | environ 30 000 mots, improbable ; le correctif ajoute une validation | rejeté |
| 23 | BH | Recherche sensible aux accents | low | `LOWER() LIKE` d'EasyAdmin ; quelques dizaines de marques, le tri reste correct ; le correctif demande `unaccent` | rejeté |
| 24 | BH | `sprint-status.yaml` en `in-progress` alors que la spec est `in-review` | false | le workflow ne synchronise le sprint qu'à la fin de la revue | rejeté |
| 25 | BH | Test fonctionnel qui importe une doublure de `tests/Unit` | low | aucun dommage nommé | rejeté |
| 26 | BH | Colonne `status` sans `CHECK` | low | une valeur inconnue échoue bruyamment à l'hydratation de l'enum | rejeté |
| 27 | BH | `b`, `i`, `u`, `s` collés perdent leur mise en forme | false | Trix normalise le collage dans ses propres balises (`strong`, `em`, `del`) avant d'écrire le champ | rejeté |
| 28 | ECH | Course sur l'index unique du slug → 500 | low | carried : constat 9 | rejeté |
| 29 | ECH | `Origin` https derrière un proxy TLS sans `trusted_proxies` : toutes les actions en 403 | medium | même cause que le constat 16 de la 1.3 (`trusted_proxies` absent), différé à l'epic 6 | defer |
| 30 | ECH | Le badge affiche « Brouillon » pour tout statut non publié | false | `EditorialStatus` n'a que deux cas | rejeté |

## Design Notes

Workflow et domaine pur : un marking store maison lit `editorialStatus()` et, à l'écriture, appelle `publish($clock->now())` ou `unpublish()` de l'agrégat ; le workflow décide quelles transitions existent (place d'une future modération), le domaine garde ses invariants (`firstPublishedAt ??= now`). Les actions EasyAdmin en `<form method="POST">` n'ont pas de jeton : le cookie `SameSite=Lax` écarte un POST intersite, et le contrôle d'`Origin`/`Referer` écarte un sous-domaine du même site ; le refus du GET en est la condition.

## Verification

**Commands:**
- `docker compose exec -T app bin/console doctrine:migrations:migrate -n --env=test` puis `docker compose exec -T app vendor/bin/phpunit` -- vert
- `docker compose exec -T app bin/console doctrine:schema:validate --env=test` -- mapping et base en accord
- `docker compose exec -T app vendor/bin/phpstan analyse`, `vendor/bin/php-cs-fixer fix --dry-run`, `vendor/bin/deptrac analyse`, `composer audit` -- 0 erreur
