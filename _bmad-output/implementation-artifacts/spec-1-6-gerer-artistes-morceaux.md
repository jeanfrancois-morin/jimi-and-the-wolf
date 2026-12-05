---
title: 'Story 1.6 : gérer les artistes et les morceaux'
type: 'feature'
created: '2026-12-05'
status: 'done'
baseline_commit: '6a67a251715d006b23bf1eac932ae2bd565d9356'
route: 'dispatch'
review_loop_iteration: 0
story_key: '1-6-gérer-les-artistes-et-les-morceaux'
context:
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Jef ne peut saisir ni les artistes (groupes ou personnes) ni les morceaux qu'ils signent. Or une apparition (1.7) exige un morceau et un musicien.

**Approach:** Deux nouveaux agrégats du Catalog, `Artist` et `Song`, sur le patron de 1.4 et 1.5, mais **sans statut ni image** (AD-8, AD-16). Use cases `CreateArtist`, `DeleteArtist`, `CreateSong`, `UpdateSong`, `DeleteSong`. Deux CRUD EasyAdmin, « Artistes » et « Morceaux », liés aux commandes.

## Boundaries & Constraints

**Always:**
- Patron de 1.5 : `CommandCrudController`, `CommandBus`, domaine pur, mapping XML, `RecordName` pour le nom de l'artiste et le titre du morceau, liste triée en collation `fr-x-icu`, pas de suppression groupée ni de page détail, textes dans `messages.fr.yaml`, `#[IsGranted]` sur chaque contrôleur.
- `Artist` : identifiant, nom, slug unique (collision → `-2`). Aucun rôle stocké (AD-4), aucun type personne ou groupe, aucun lien avec `User`.
- `Song` : titre, interprète par `ArtistId` (AD-3, clé étrangère `song.performer_id → artist.id` sans cascade), année, album. `CreateSong` refuse un interprète inconnu (erreur sous le champ). La liste des interprètes du formulaire contient tous les artistes, triés par nom.
- Slug d'un morceau, tiré du titre à la création : s'il est libre, `crossroads` ; sinon titre + interprète, `crossroads-cream` ; sinon un suffixe numérique, `crossroads-cream-2`. La règle vit dans `SlugService` (AD-10).
- Décision (Jef) : l'année et l'album d'un morceau sont facultatifs. L'année, quand elle est saisie, est un entier entre 1850 et l'année courante (horloge injectée), avec l'erreur sous le champ. L'album, quand il est saisi, suit les règles de `RecordName`. Un champ vide est stocké `null`.
- Nom et titre figés (AD-10) : `UpdateSong` porte l'interprète, l'année et l'album, et ne touche jamais au slug. Un artiste n'a rien d'autre que son nom : pas de page d'édition en 1.6, le renommage vient en 1.12.
- Suppressions : un morceau qui a des apparitions est refusé (port `SongAppearances`) ; un artiste qui joue dans des apparitions (port `ArtistAppearances`) ou qui signe des morceaux (port `ArtistSongs`, réel) est refusé, avec un flash traduit qui donne la raison. Les deux ports d'apparitions répondent non jusqu'à 1.7.
- Menu « Artistes » (une liste unique, pas « Interprètes » ni « Musiciens ») et « Morceaux ». Raccourcis « Créer un morceau » et « Créer un artiste » au tableau de bord.
- Colonnes des listes : Artistes = nom ; Morceaux = titre, interprète, année, album.

**Never:**
- Pas de statut, de workflow, d'image, de vedette (1.11), de renommage (1.12), de création à la volée (1.9) ni de page publique.
- Pas de filtre par rôle dans la liste des artistes : les rôles se déduisent des apparitions, qui arrivent en 1.7.
- Pas de Foundry (1.13), pas d'événement du domaine sans consommateur, jamais `app_contenu`.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Créer un artiste | « Cream » | artiste, slug `cream` | N/A |
| Homonyme | `cream` déjà pris | `cream-2` | N/A |
| Créer un morceau | « Crossroads », Cream, 1968, *Wheels of Fire* | morceau, slug `crossroads` | N/A |
| Collision de titre | `crossroads` pris | `crossroads-cream`, puis `crossroads-cream-2` | N/A |
| Morceau sans année ni album | titre et interprète seuls | morceau créé, année et album vides | N/A |
| Année hors bornes | 1849, ou l'année courante + 1 | rien n'est créé | erreur sous le champ année |
| Interprète inconnu | `ArtistId` absent ou disparu | rien n'est créé | erreur sous le champ interprète |
| Titre ou nom invalide | vide, > 150 caractères, `!!!`, caractère invisible | rien n'est créé | message propre à la cause, saisie conservée |
| Modifier un morceau | nouvel interprète, année, album | titre et slug inchangés | N/A |
| Supprimer un artiste qui signe un morceau | `ArtistSongs` répond oui | rien n'est supprimé | flash traduit |
| Supprimer avec apparitions | port d'apparitions répond oui | rien n'est supprimé | flash traduit |

</frozen-after-approval>

## Code Map

- Lancer hors du bac à sable : `docker`, `composer` et le réseau. Les outils PHP passent par `docker compose exec -T app …`. Les fichiers `.env*` sont illisibles.
- `src/Catalog/Domain/Model/*` et `Brand/*` : le patron (constructeur privé, id en chaîne, `create()`, `assertCanBeDeleted(port)`, exceptions à fabriques). Ne pas reprendre `publish`/`unpublish` ni `EditorialStatus`.
- `src/Catalog/Domain/Naming/RecordName.php` : à réutiliser tel quel. `Domain/Model/ProductionPeriod.php` : le patron des bornes d'année, horloge injectée.
- `src/Catalog/Domain/Slug/SlugService.php` : ajouter la règle du morceau, par exemple `uniqueSongSlug(title, performerName)`. `SlugScope` : ajouter `Artist` et `Song`. `Infrastructure/Doctrine/DoctrineSlugRegistry.php` : ajouter les tables `artist` et `song`.
- `src/Catalog/Application/Model/CreateModelHandler.php` et `ModelBrands.php` : le patron pour résoudre l'interprète (`SongPerformers` → `UnknownSongPerformer`) et pour transformer `UnsluggableText` en erreur de nom.
- `src/Catalog/Infrastructure/Doctrine/CatalogReferenceSchema.php` : ajouter `fk_song_performer`. Garder la garde de la méthode (`hasTable('instrument_type')`) correcte pour les trois tables.
- `src/Catalog/Infrastructure/Admin/ModelCrudController.php` : le patron du contrôleur (champs explicites, valeur formatée échappée, `BrandNames` pour les choix). Il faut un équivalent `ArtistNames`, qui implémente `ResetInterface` et distingue les homonymes par leur slug. Ne pas reprendre les actions Publier/Dépublier.
- `src/Catalog/Infrastructure/Admin/DashboardController.php` : le menu et les raccourcis.
- `config/services.yaml` : lier `ArtistRepository`, `SongRepository` et les trois ports. Ne pas toucher à `workflow.yaml`.
- `migrations/` : une migration générée par `migrations:diff`, pour les tables `artist` et `song`, leurs index et la clé étrangère.
- `tests/Unit/Catalog/Fixture/` : les dépôts en mémoire et les doublures. `tests/Functional/Catalog/ModelAdminTest.php` et `tests/Integration/Catalog/SchemaInSyncTest.php` : les précédents.

## Tasks & Acceptance

**Execution:**
- [x] `src/Catalog/Domain/Artist/` et `Domain/Song/` : agrégats, ids, dépôts, ports `ArtistSongs`, `ArtistAppearances`, `SongAppearances`, exceptions ; `SlugScope` et `SlugService` (règle du morceau).
- [x] `src/Catalog/Application/Artist/` et `Application/Song/` : les cinq commandes et leurs handlers, plus la résolution de l'interprète.
- [x] `src/Catalog/Infrastructure/Doctrine/` : les dépôts, `DoctrineArtistSongs` (réel), les deux ports d'apparitions (faux), le mapping XML, la clé étrangère, le registre de slugs.
- [x] `src/Catalog/Infrastructure/Admin/` : `ArtistCrudController` (sans édition), `SongCrudController`, `ArtistNames`, le tableau de bord ; `config/services.yaml`.
- [x] `migrations/` et `translations/messages.fr.yaml`.
- [x] Tests unitaires : agrégats, règle du slug de morceau, handlers en mémoire avec les refus. Test d'intégration : schéma en accord. Tests fonctionnels : créer et lister les deux, modifier un morceau sans toucher au titre, erreurs sous les champs, refus de suppression de bout en bout pour un artiste qui signe un morceau, accès anonyme refusé, menu « Artistes » et pas « Interprètes ».

**Acceptance Criteria:**
- Given le menu du back-office, when Jef l'ouvre, then il voit « Artistes » et « Morceaux », et ni « Interprètes » ni « Musiciens ».
- Given un artiste ou un morceau, then aucun badge de statut ni action Publier n'apparaît.
- Given la CI, then PHPUnit, PHPStan au niveau max, PHP-CS-Fixer, deptrac, `composer audit` et `doctrine:schema:validate` passent.

## Implementation Notes

- `SongYear` (bornes 1850 → année de l'horloge) et `InvalidSongYear` dans `Domain/Song/`. L'album passe par `Song::normalizeAlbum()` : vide ou blanc → `null`, sinon `RecordName`, dont l'erreur devient `InvalidSongAlbum` avec le même code, pour viser le champ album et non le titre.
- `CommandCrudController::recordNameField()` (défaut `name`) : le contrôleur des morceaux le fixe à `title`, pour que les erreurs de `RecordName` tombent sous le champ titre.
- `ArtistCrudController` désactive `EDIT` : `/admin/artist/{id}/edit` répond 403.
- `CatalogReferenceSchema` complète chaque partie une seule fois : modèle (si `model` et `brand` sont là et `instrument_type` absente), morceau (si `song` et `artist` sont là et `fk_song_performer` absente).
- `phpunit.dist.xml` : `memory_limit` à 512M. Avec les nouveaux tests fonctionnels, la suite dépassait les 128M de l'image (pic mesuré à 125 Mo).

## Spec Change Log

## Review Triage Log

Passe 1 de la revue du code, par trois relecteurs : Blind Hunter (BH), Edge Case Hunter (ECH) et Verification Gap (VG).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | VG, BH | Remise à zéro de `ArtistNames` entre les requêtes du worker jamais testée | medium | `KernelBrowser` redémarre le noyau à chaque requête ; `BrandNames` a son test, pas `ArtistNames` | patch (`ArtistNamesTest`) |
| 2 | VG | Préremplissage de l'année et de l'album à l'édition jamais vérifié | medium | chaque test d'édition écrase les deux champs ; un `updateCommandFor` fautif effacerait les données sans faire échouer de test | patch (test d'édition qui ne change que l'interprète) |
| 3 | BH | Interprète disparu entre l'affichage et l'envoi : aucun test | low | seul le choix vide est testé ; la ligne du tableau parle d'« absent ou disparu » | patch (test, erreur de choix de Symfony sous le champ, comme en 1.5) |
| 4 | BH | Commentaire du mapping `Song` incomplet sur la clé étrangère | low | la clé est aussi ajoutée au schéma par `CatalogReferenceSchema` | patch (commentaire) |
| 5 | VG, ECH, BH | Titre proche de 150 caractères : l'interprète est tronqué ou disparaît du slug | low | improbable ; même arbitrage qu'en 1.5 (constat 21) ; le correctif ajoute une règle de troncature | rejeté |
| 6 | ECH, BH | Courses (clé étrangère à la suppression, index unique du slug) → 500 | low | Jef saisit seul (1.3, constat 18 ; 1.4, constat 9 ; 1.5, constat 22) | rejeté |
| 7 | ECH, BH | Libellé d'homonyme égal au nom d'un autre artiste : un choix disparaît | low | improbable ; même arbitrage qu'en 1.5 (constat 23) | rejeté |
| 8 | BH | La liste des morceaux charge tous les artistes | low | quelques centaines d'artistes au plus ; même patron que `BrandNames` | rejeté |
| 9 | BH | La recherche des morceaux ignore l'interprète | low | même arbitrage qu'en 1.5 (constat 15) ; ajoute une jointure | rejeté |
| 10 | BH | Erreurs rendues une à une | low | même arbitrage qu'en 1.5 (constat 14) | rejeté |
| 11 | BH | Branches de `CatalogReferenceSchema` non testées séparément | low | le schéma de l'application contient toujours les deux parties ; `SchemaInSyncTest` couvre le cas réel | rejeté |
| 12 | BH | Statuts divergents entre `sprint-status.yaml` et la spec | false | l'étape de présentation du workflow synchronise le statut du suivi de sprint | rejeté |
| 13 | BH | `memory_limit` à 512M masque une fuite probable | maybe-false | pic mesuré à 125 Mo, sous la limite de 128 Mo ; la croissance par test reste à mesurer | différé |
| 14 | BH | Pas de `CHECK` sur l'année en base | low | domaine pur : la règle vit dans `SongYear`, comme la période de production des modèles | rejeté |

## Verification

**Commands:**
- `docker compose exec -T app bin/console doctrine:migrations:migrate -n --env=test` puis `docker compose exec -T app vendor/bin/phpunit` : tout est vert.
- `docker compose exec -T app bin/console doctrine:schema:validate --env=test` : le mapping et la base sont en accord.
- `docker compose exec -T app vendor/bin/phpstan analyse`, `vendor/bin/php-cs-fixer fix --dry-run`, `vendor/bin/deptrac analyse`, `composer audit` : 0 erreur.
