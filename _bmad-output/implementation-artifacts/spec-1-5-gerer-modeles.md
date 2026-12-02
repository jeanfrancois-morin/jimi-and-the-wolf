---
title: 'Story 1.5 : gérer les modèles'
type: 'feature'
created: '2026-12-02'
status: 'done'
baseline_commit: '6683f49f33d362bfbcfe704d0ec77fae542aa063'
route: 'dispatch'
review_loop_iteration: 0
story_key: '1-5-gérer-les-modèles'
context:
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Jef ne peut pas saisir les modèles (Les Paul, Precision Bass…), personnages centraux du site, et une marque qui a des modèles peut encore être supprimée (le port `BrandModels` répond toujours non).

**Approach:** Deuxième agrégat du Catalog, `Model`, sur le patron de `Brand` : liste de référence `InstrumentType` posée par migration, use cases `CreateModel`, `UpdateModel`, `PublishModel`, `UnpublishModel`, `DeleteModel`, CRUD EasyAdmin lié aux commandes, et fiche d'édition qui montre l'article, le statut et un emplacement « Apparitions ». `DoctrineBrandModels` interroge enfin la table `model`.

## Boundaries & Constraints

**Always:**
- Patron de 1.4 : `CommandCrudController`, commandes sur `CommandBus`, domaine pur, workflow `editorial_status` (ajouter `Model` à `supports`), actions POST Publier/Dépublier avec contrôle d'origine, pas de suppression groupée ni de page détail, liste triée par nom en collation `fr-x-icu`, `badge-status`, textes dans `messages.fr.yaml`.
- `InstrumentType` : six types aux slugs constants `guitare-electrique`, `guitare-acoustique`, `basse`, `batterie`, `clavier`, `autre`, dans cet ordre ; enum du domaine dont les valeurs sont ces slugs, table `instrument_type (slug, position)` remplie par la migration, clé étrangère depuis `model`. Libellés dans `messages.fr.yaml` (« Guitare électrique »…), hors du service de slug.
- `Model` référence sa marque par `BrandId` (AD-3) ; clé étrangère `model.brand_id → brand.id` sans cascade. Marque et type obligatoires ; la liste des marques du formulaire contient toutes les marques (brouillons compris), triées par nom.
- Nom : mêmes règles que la marque (nettoyage, `\p{C}` refusé, 150 caractères, une lettre ou un chiffre). La normalisation et ses quatre causes d'erreur sont mises en commun entre `Brand` et `Model`, ainsi que leur traduction en message sous le champ `name`.
- Nom figé (AD-10) : la modification porte la marque, le type, la période et l'article ; seul `RenameModel` (1.12) changera le nom et le slug.
- Article : même champ riche que la présentation de marque (Trix, `h2`/`h3`, `RichTextSanitizer`), facultatif, y compris pour publier.
- Suppression refusée si le modèle a des apparitions : port `ModelAppearances` (toujours faux jusqu'à 1.7), exception `ModelHasAppearances`, message flash traduit.
- Une commande de modification refusée par le domaine ne donne jamais une 500 : erreur sous le champ quand c'est possible, sinon message flash et retour au formulaire (clôt l'entrée de `deferred-work.md` issue de 1.4).
- Fiche (page d'édition) : badge de statut, actions Publier/Dépublier, formulaire, puis une section « Apparitions » avec « Aucune apparition pour l'instant ».
- Tableau de bord : raccourci « Créer un instrument » et menu « Instruments » (libellé de l'interface, UX).
- Décision (Jef) : Jef saisit le nom court (« Les Paul ») ; le nom affiché compose marque + nom (« Gibson Les Paul », dans la liste et le titre d'édition) et le slug est tiré de ce nom composé à la création (`gibson-les-paul`, collision → `-2`). Changer la marque ensuite ne change ni le nom ni le slug (AD-10).
- Décision (Jef) : période de production en années entières, début obligatoire, fin facultative (vide = toujours produit) ; années entre 1850 et l'année courante (horloge injectée), fin ≥ début ; libellé « depuis 1952 » ou « 1958–1960 » (même année : « 1958 »). Erreurs sous le champ concerné.

**Never:**
- Pas d'image (1.10), de vedette (1.11), de renommage (1.12), de bouton « Ajouter une apparition » (1.7), ni de page publique ou `/apercu`.
- Pas de Foundry (1.13) ni d'événement du domaine sans consommateur.
- Ne jamais viser `app_contenu`.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Création | « Les Paul », marque Gibson, type, 1952, article | modèle `draft`, slug `gibson-les-paul`, listé « Gibson Les Paul » | N/A |
| Collision de slug | `gibson-les-paul` déjà pris | `gibson-les-paul-2` | N/A |
| Période invalide | début vide, < 1850, > année courante, ou fin < début | rien n'est créé ni modifié | erreur sous le champ, saisie conservée |
| Nom invalide | vide, > 150, `!!!`, caractère invisible | rien n'est créé | message propre à la cause sous le champ, saisie conservée |
| Marque ou type absent | champ vide | rien n'est créé | erreur sous le champ |
| Marque disparue entre affichage et envoi | `BrandId` inconnu | rien n'est créé | erreur sous le champ marque |
| Publier, dépublier, republier | modèle publié le J1 | `firstPublishedAt` reste J1 | rejeu : flash traduit |
| Supprimer | modèle sans apparition | supprimé | N/A |
| Supprimer avec apparitions | `ModelAppearances` répond oui | rien n'est supprimé | flash traduit |
| Supprimer une marque | la marque a un modèle | rien n'est supprimé | flash « marque avec modèles » (de bout en bout, sans doublure) |
| Migration | base vide | six types, slugs et ordre ci-dessus | N/A |

</frozen-after-approval>

## Code Map

- Environnement (specs 1.2 à 1.4) : `composer`, `docker` et le réseau échouent dans le bac à sable, à lancer hors bac à sable ; outils PHP via `docker compose exec -T app …` ; `.env*` illisibles.
- `src/Catalog/Domain/Brand/*` -- patron à copier (constructeur privé, id en chaîne, `create()`, `publish()`/`unpublish()`, `assertCanBeDeleted(port)`, exceptions à fabriques). `Brand::normalizeName()` et `InvalidBrandName` (codes `EMPTY`…`NO_LETTER_OR_DIGIT`) : à mettre en commun.
- `src/Catalog/Domain/Slug/SlugScope.php` -- ajouter `Model` ; `DoctrineSlugRegistry` -- table `model`.
- `src/Catalog/Application/Brand/*` -- commandes `readonly` et handlers ; `CreateBrandHandler` convertit `UnsluggableText` en erreur de nom.
- `src/Catalog/Infrastructure/Admin/CommandCrudController.php` -- `addCommandErrorToForm()`, `commandErrorMessage()`, `runAction()` ; `updateEntity()` sans filet (à couvrir) ; `edit()` d'EasyAdmin appelle `updateEntity()` puis redirige.
- `src/Catalog/Infrastructure/Admin/BrandCrudController.php` -- champs, actions, config Trix `subheadingsConfig()` (à mettre en commun avec l'article), titre d'édition échappé.
- `src/Catalog/Infrastructure/Doctrine/DoctrineBrandModels.php` -- remplacer par une requête sur `model.brand_id`.
- `config/services.yaml` -- lier `ModelRepository`, `ModelAppearances` ; `config/packages/workflow.yaml` -- `supports`.
- `src/Catalog/Infrastructure/Doctrine/mapping/` -- `Model.Model.orm.xml` (nom `fr-x-icu`, slug 160 unique, `brandId` guid, `instrumentType` enum).
- `DashboardController.php`, `templates/admin/`, `translations/messages.fr.yaml` (`admin.brand.*` en modèle pour `admin.model.*`).
- `tests/Functional/Catalog/BrandAdminTest.php` -- précédent ; `testABrandWithModelsIsNotDeletedAndTheReasonIsShown` remplace `DoctrineBrandModels` par une doublure : le passer sur un vrai modèle.
- `tests/Unit/Catalog/Fixture/` -- dépôts en mémoire et doublures à compléter.

## Tasks & Acceptance

**Execution:**
- [x] `src/Catalog/Domain/` -- nom commun (`RecordName` + exception à codes) utilisé par `Brand` et `Model` ; `InstrumentType` ; `Model`, `ModelId`, `ModelRepository`, période de production (objet-valeur `ProductionPeriod`), port `ModelAppearances`, exceptions (`ModelNotFound`, `ModelHasAppearances`, marque inconnue) ; `SlugScope::Model`.
- [x] `src/Catalog/Application/Model/` -- cinq commandes et handlers ; création : marque existante vérifiée par `BrandRepository`, slug par `SlugService`.
- [x] `src/Catalog/Infrastructure/` -- `DoctrineModelRepository`, `DoctrineModelAppearances` (faux), `DoctrineBrandModels` réel, `DoctrineSlugRegistry`, mapping XML, workflow.
- [x] `src/Catalog/Infrastructure/Admin/` -- `ModelCrudController` (colonnes nom, marque, type, statut ; marque affichée par son nom), filet des modifications refusées dans `CommandCrudController`, config Trix partagée ; `DashboardController`.
- [x] `templates/admin/` -- section « Apparitions » de la page d'édition, badge de statut en tête.
- [x] `migrations/` -- `instrument_type` remplie, `model` avec ses clés étrangères.
- [x] `translations/messages.fr.yaml` -- libellés, types, erreurs.
- [x] Tests : unitaires (`RecordName`, période, `Model`, handlers en mémoire dont refus de suppression et marque inconnue) ; intégration (workflow sur `Model`, migration : six types) ; fonctionnels (créer, lister, publier/dépublier, modifier sans toucher au nom, supprimer, erreurs sous les champs, 405, 403, fiche avec « Aucune apparition pour l'instant », marque avec modèle non supprimable) ; non-régression de `BrandAdminTest`.

**Acceptance Criteria:**
- Given le tableau de bord, when Jef l'ouvre, then il voit « Créer un instrument » et le menu « Instruments ».
- Given la fiche d'un modèle, when Jef l'ouvre, then elle montre l'article, le statut et la section « Apparitions » vide.
- Given la CI, then PHPUnit, PHPStan max, PHP-CS-Fixer, deptrac et `composer audit` passent.

## Implementation Notes

- Implémenté directement dans la session (sans sous-agent), comme la 1.4.
- Nom commun : `Catalog/Domain/Naming/RecordName` et `InvalidRecordName` (ex-`InvalidBrandName`, déplacé) ; `Brand::normalizeName()` disparaît. `CommandCrudController` traduit l'erreur de nom par `translationPrefix()` (`admin.brand`, `admin.model`) et porte la config Trix partagée (`richTextEditorConfig()`).
- Modèle : `Model` stocke le nom court, la marque par `brandId`, le type (`InstrumentType`, enum aux slugs constants, `fromSlug()`), les années de production à plat (`ProductionPeriod` reconstruit à la lecture). `ModelBrands` (Application) traduit un identifiant invalide ou inconnu en `UnknownModelBrand`. Slug tiré de « marque + nom » par `CreateModelHandler`.
- Schéma : la table `instrument_type` et les clés étrangères `fk_model_brand`, `fk_model_instrument_type` sont ajoutées au schéma du mapping par l'écouteur `CatalogReferenceSchema` (`postGenerateSchema`, API d'éditeurs de DBAL 4.6 sans dépréciation), pour que `migrations:diff` et `schema:validate` restent d'accord avec la base ; les lignes de types sont écrites par la migration `Version20261202170929`. Les clés étrangères des agrégats suivants (1.7) s'ajouteront au même endroit.
- `DoctrineBrandModels` interroge `model.brand_id` ; `DoctrineModelAppearances` répond non jusqu'à 1.7.
- EasyAdmin : `updateEntity()` traduit un refus en erreur sous le champ (`EditRefused`, le formulaire est réaffiché en 422 avec la saisie) ou en flash (`CommandRefused`, retour à la page) ; `edit()` est surchargé en conséquence. L'entrée correspondante de `deferred-work.md` est retirée.
- Liste : colonnes Instrument (« Gibson Les Paul »), Type, Production (« depuis 1952 », « 1958–1960 »), Statut ; triée par nom de marque puis nom (jointure DQL sur `Brand`). EasyAdmin remplace un `Field` générique par le champ deviné et perd alors `formatValue()` : champs explicites ; la valeur formatée est rendue en HTML brut, donc échappée dans le contrôleur (test d'échappement). `BrandNames` (lecture DBAL, `ResetInterface`) fournit les choix de marques, homonymes distingués par leur slug.
- Fiche : `templates/admin/model/edit.html.twig` (badge de statut dans le titre, section « Apparitions » vide) ; badge factorisé dans `templates/admin/field/_status_badge.html.twig`.
- Instable, antérieur à la story : la suite complète a fini deux fois sur une quinzaine d'exécutions par `zend_mm_heap corrupted` (opcache et JIT désactivés en CLI), sans test identifié ; même symptôme que la fin prématurée notée en 1.4. Toutes les autres exécutions sont vertes.
- Migration jouée sur `app_dev` et `app_test` ; avant de la jouer sur l'instance de contenu, Jef fait sa sauvegarde (story 1.2).

## Spec Change Log

## Review Triage Log

Passe 1 de revue du code (Blind Hunter, Edge Case Hunter, Verification Gap).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | ECH | Nom sans translittération (`ー`) : slug réduit à la marque (`gibson`) | medium | `uniqueSlug()` reçoit « Gibson ー » ; le garde `UnsluggableText` ne joue que sur le texte entier | patch (`Slug::fromText($name)` d'abord, test) |
| 2 | VG | `CatalogReferenceSchema` jamais exercé : le test d'intégration ne lit que la base migrée | medium | neutraliser l'écouteur laisse les trois tests verts | patch (`SchemaInSyncTest` par l'application console, vérifié en échec sans l'écouteur) |
| 3 | VG | Remise à zéro de `BrandNames` entre requêtes du worker jamais testée | medium | `KernelBrowser` redémarre le noyau à chaque requête | patch (`BrandNamesTest` avec `services_resetter`) |
| 4 | VG | `END_OUT_OF_RANGE` jamais vérifié sous le champ de fin | low | aucun test ne soumet une fin hors bornes | patch (test) |
| 5 | VG | Libellé « 1958 » (même année) non testé | low | seuls « depuis 1952 » et « 1958–1960 » sont vérifiés | patch (test) |
| 6 | VG | Intertitres h2/h3 de l'article non testés | low | l'assertion n'existe que pour `Brand[presentation]` | patch (test) |
| 7 | VG | Test « marque supprimée » trop lâche | low | il passe par le refus de choix de Symfony, pas par `UnknownModelBrand` | patch (assertion sur « Le choix sélectionné est invalide. ») |
| 8 | BH | Accès anonyme à `/admin/model` non testé | low | `#[IsGranted]` est posé par contrôleur concret, aucun test ne le vérifie pour Model | patch (test) |
| 9 | BH, ECH | Docblock « never ends in a server error » trop large | low | une exception inconnue est relancée | patch (docblock) |
| 10 | BH | Années sans `max` dans le navigateur | low | seul `min` est posé | patch (`max` = année courante) |
| 11 | BH | Messages en « modèle » alors que l'interface dit « Instrument » | low | `admin.model.error.*`, aide de fin | patch (textes) |
| 12 | BH | Changer de marque garde l'adresse sans le dire | low | décision AD-10, rien dans le formulaire | patch (aide du champ marque en édition) |
| 13 | BH | Propreté : propriété `$slugs` éloignée, ligne vide doublée, docblock de `DoctrineBrandModels` | low | lecture du diff | patch |
| 14 | BH | Erreurs rendues une à une | low | les champs obligatoires portent `required` : le navigateur bloque l'envoi vide | rejeté |
| 15 | BH | Recherche sans la marque | low | quelques dizaines de modèles, le tri par marque suffit ; le correctif ajoute une requête | rejeté |
| 16 | BH | Ni tri ni filtre dans la liste | low | liste courte ; colonnes fusionnées par décision gelée | rejeté |
| 17 | BH, VG | Branche flash d'`edit()` sans usage, saisie perdue | low | aucune commande de modification ne la déclenche encore ; comportement documenté | rejeté |
| 18 | BH | Modèle publié sous une marque brouillon | false | la cascade de visibilité (AD-9) masque le modèle tant que la marque n'est pas visible | rejeté |
| 19 | BH | Message trompeur pour une marque supprimée ; `nameOf()` vide | false | la marque supprimée sort des choix (message de Symfony) ; la clé étrangère empêche un modèle sans marque | rejeté |
| 20 | BH | Colonne `position` sans lecteur | low | réservée à l'ordre du filtre public (2.7) ; le test d'intégration garde l'accord avec l'enum | rejeté |
| 21 | ECH | Marque de 150 caractères : slug sans le nom du modèle | low | improbable ; le correctif réserve de la longueur | rejeté |
| 22 | ECH | Courses (slug unique, clé étrangère, modèle supprimé pendant l'édition) → 500 | low | Jef saisit seul (cf. 1.3, constat 18 ; 1.4, constat 9) | rejeté |
| 23 | ECH | Libellé de marque homonyme égal à `Nom (slug)` d'une autre | low | improbable ; ajoute une branche | rejeté |
| 24 | ECH | Colonnes de la liste différentes de la tâche | false | la décision gelée fixe le nom composé dans la liste ; la colonne période est un ajout d'affichage | rejeté |

## Verification

**Commands:**
- `docker compose exec -T app bin/console doctrine:migrations:migrate -n --env=test` puis `docker compose exec -T app vendor/bin/phpunit` -- vert
- `docker compose exec -T app bin/console doctrine:schema:validate --env=test` -- mapping et base en accord
- `docker compose exec -T app vendor/bin/phpstan analyse`, `vendor/bin/php-cs-fixer fix --dry-run`, `vendor/bin/deptrac analyse`, `composer audit` -- 0 erreur
