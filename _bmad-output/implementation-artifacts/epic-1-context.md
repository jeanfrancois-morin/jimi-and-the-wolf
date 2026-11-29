# Epic 1 Context: Jef saisit son catalogue

<!-- Compiled from planning artifacts. Edit freely. Regenerate with compile-epic-context if planning docs change. -->

## Goal

Permettre à Jef, l'auteur, de se connecter à un back-office local qui lui est réservé et d'y saisir tout le catalogue (marques, modèles, artistes, morceaux, apparitions avec sources, vidéo YouTube « à partir de t » et images créditées), en brouillon ou publié, avec mise en vedette et renommage sans casser les liens. L'epic pose aussi le socle technique et open source du dépôt (starter, couches hexagonales, CI bloquante, documents publics) et isole le contenu éditorial réel dans une instance locale séparée, pour que Jef rédige pendant que les agents développent la suite sans risque de perte. C'est la condition de tout le reste : sans contenu saisi et sans socle propre, aucune page publique ne peut être construite.

## Stories

- Story 1.1 : Initialiser le dépôt applicatif et sa CI
- Story 1.2 : Protéger le contenu éditorial local
- Story 1.3 : Se connecter au back-office
- Story 1.4 : Gérer les marques et leur statut
- Story 1.5 : Gérer les modèles
- Story 1.6 : Gérer les artistes et les morceaux
- Story 1.7 : Saisir une apparition et sa vidéo
- Story 1.8 : Sourcer une apparition
- Story 1.9 : Créer à la volée un morceau ou un artiste
- Story 1.10 : Associer des images aux marques et aux modèles
- Story 1.11 : Mettre en vedette modèles et morceaux
- Story 1.12 : Renommer une fiche sans casser ses liens
- Story 1.13 : Disposer d'un jeu de démonstration

## Requirements & Constraints

- Seul l'auteur authentifié accède au back-office (`/admin`) et à la prévisualisation (`/apercu`).
- L'auteur crée, modifie et supprime marques, modèles, artistes, morceaux et apparitions ; depuis une apparition, il crée à la volée le morceau ou l'artiste manquant.
- Le collage d'un lien de partage YouTube remplit la vidéo et le timecode, tous deux corrigeables ; la vidéo est facultative.
- Une apparition a zéro, une ou plusieurs sources, gérées ligne par ligne.
- Marques, modèles et apparitions naissent en brouillon, puis sont publiés ou dépubliés.
- Modèles et morceaux peuvent être mis en vedette par un rang, ou en être retirés.
- Images sur modèles et marques uniquement, avec crédit, licence et texte alternatif facultatif ; une image sans crédit ou sans licence n'est jamais publiable.
- Les suppressions qui casseraient le maillage sont refusées avec un message explicite (marque avec modèles ; modèle, morceau ou artiste avec apparitions ; image référencée).
- Open source : `LICENSE` MIT, `README.md` (démarche BMAD, lien vers `_bmad-output/`), `CONTRIBUTING.md` ; dépendances compatibles MIT.
- Aucun secret versionné ; `.env` versionné sans secret ; configuration par variables d'environnement.
- Français uniquement ; tous les textes d'interface dans `translations/messages.fr.yaml`, jamais codés en dur.
- Rien ne doit empêcher plus tard plusieurs auteurs et une modération (voters, workflow, use cases).
- Contenu réel protégé : base `app_contenu` distincte de `app_dev` et `app_test`, jamais sélectionnée par un fichier versionné ; fixtures refusées sur une base qui ne finit ni par `_dev` ni par `_test` ; volumes `external` ; sauvegarde locale avant toute migration de l'instance de contenu ; règle d'interdiction inscrite dans `AGENTS.md`.

## Technical Decisions

- **Stack** : starter `symfony-docker` (FrankenPHP), PHP 8.5, Symfony 8.2, PostgreSQL 18 (volume sur `/var/lib/postgresql`, pas `…/data`), Doctrine ORM 3, EasyAdmin ^5.10, VichUploader + Flysystem (volume local), LiipImagine. Service `php` renommé `app` ; bloc de l'entrypoint qui migre au démarrage retiré. Hot reload en local seulement (`compose.override.yaml`).
- **Hexagonal léger** : modules `Catalog`, `Media`, `Feedback`, `Identity` en `Domain/Application/Infrastructure/UI`, plus `src/Shared/` (identifiants, horloge, bus). Domain ne dépend de rien ; Application de Domain ; Infrastructure de Domain, Application et bibliothèques ; UI d'Application et, côté Domain, seulement identifiants, objets-valeurs, enums et exceptions, jamais d'Infrastructure. Règles encodées dans deptrac ^4, bloquant en CI.
- **Domaine pur** : pas de Symfony ni Doctrine dans `Domain/`, mapping Doctrine XML dans `Infrastructure/`, aucun setter public, une interface `{Agrégat}Repository` par agrégat, implémentée par `Doctrine{Agrégat}Repository` et en mémoire dans `tests/`.
- **Agrégats** : Catalog = Brand, Model, Artist, Song, Appearance ; InstrumentType = liste de référence aux slugs constants versionnés par migration ; Appearance possède ses Sources et sa Video (objet-valeur, pas de table) ; Media = Image ; Identity = User (aucun lien avec Artist). Références entre agrégats et modules par identifiant uniquement. Brand et Model portent une liste ordonnée d'`ImageId` ; Image ne connaît pas ses sujets.
- **Artist unique** : rôles `performer`/`musician` jamais stockés, déduits des morceaux et des apparitions. Une liste « Artistes » unique au back-office, filtrable par rôle. Song et Artist n'ont ni statut ni image.
- **Une apparition, un modèle**, obligatoire.
- **Use cases** : toute mutation = commande `{Verbe}{Objet}` + `{Verbe}{Objet}Handler` sur `command.bus` (Messenger synchrone, middleware `doctrine_transaction`). Événements du domaine au passé, collectés par un seul middleware après la transaction et envoyés sur `event.bus` → transport Doctrine `async` (3 tentatives puis `failed`), insertion dans la même transaction ; handlers idempotents ; aucun handler ni listener Doctrine n'émet lui-même d'événement.
- **EasyAdmin = adaptateur** : contrôleurs dans `src/{Module}/Infrastructure/Admin/` ; index et détail lisent les entités ; `new`/`edit` utilisent un formulaire dont `data_class` est la commande ; `persistEntity()`, `updateEntity()`, `deleteEntity()` envoient la commande et ne font jamais `persist()` ni `flush()` ; actions personnalisées (publier, dépublier, renommer, vedette) envoient leur commande. Le formulaire d'apparition n'envoie jamais la disponibilité de la vidéo.
- **Statut** : composant Workflow sur Brand, Model, Appearance ; places `draft`/`published`, transitions `publish`/`unpublish` ; `firstPublishedAt` posé à la première publication, jamais effacé.
- **Authentification** : un pare-feu, `form_login` avec le template d'EasyAdmin habillé, `ROLE_AUTHOR` (seul rôle v1) sur `^/admin` et `^/apercu`, `login_throttling` 5 essais / 15 min par IP et identifiant ; toute décision d'accès par `isGranted()` et un voter.
- **Slugs** : un seul service de slug dans le domaine, unique par type ; collision → suffixe de l'interprète pour un morceau (`crossroads-cream`), numérique sinon ; un slug présent dans l'historique compte comme collision. `Rename{Fiche}` est le seul chemin qui régénère un slug ; si la fiche a un `firstPublishedAt`, l'ancien slug va dans une table d'historique commune (301), entrées existantes réécrites, jamais de chaîne. Le slug d'une apparition dérive du modèle et du morceau à sa création et ne change que par `RenameAppearance`. Supprimer une apparition laisse une trace (slug, `ModelId`, `SongId`, date).
- **Vidéo** : `Video::fromShareUrl()` dans le domaine, couvre `youtube.com/watch`, `m.youtube.com`, `youtu.be`, `/shorts/`, `/live/`, et `t=`, `start=`, `#t=` en secondes ou `[Nh][Nm][Ns]`, ignore `si=` ; timecode entier en secondes, affiché « à partir de m:ss » (« h:mm:ss » au-delà d'une heure).
- **Vedette** : `featuredRank` entier facultatif sur Model et Song, posé par `Feature{Fiche}`, retiré par `Unfeature{Fiche}`, sans borne à l'écriture.
- **Images** : `Image::isPublishable()` (crédit et licence) seule source de vérité ; image principale = première publiable de la liste ordonnée.
- **Conventions** : code, tables et routes internes en anglais ; UUID v7 typés par agrégat (`Symfony\Component\Uid`), jamais d'auto-incrément exposé ; dates en UTC (`DateTimeImmutable`), horloge `Psr\Clock\ClockInterface` injectée, jamais `new DateTime()` dans le domaine ; exceptions du domaine typées ; tri alphabétique en collation française insensible aux accents ; routes `admin_…`.
- **JS** : modules ES natifs servis par AssetMapper, sans build ni TypeScript, `// @ts-check` + JSDoc ; Stimulus en kebab-case, un contrôleur par responsabilité. Live Components autorisés au back-office.
- **Qualité bloquante en CI (GitHub Actions)** : PHPUnit, PHPStan niveau max, PHP-CS-Fixer (règles Symfony), deptrac, `tsc --noEmit --checkJs`, `composer audit`.
- **Tests** : unitaires du domaine et des use cases sur repositories en mémoire ; Foundry (factories dans `tests/Factory/`) pour les tests fonctionnels, chaque test repartant d'une base vide (`ResetDatabase`) ; `WebTestCase` pour les pages et codes HTTP ; un jeu de démonstration (`DemoStory`) chargé par l'unique classe de fixtures.

## UX & Interaction Patterns

- Back-office EasyAdmin habillé des jetons de DESIGN.md, déclarés une seule fois en variables CSS dans `assets/styles/tokens.css` (aucune couleur codée en dur ailleurs) ; mise en page propre à EasyAdmin ; conçu pour l'ordinateur, consultable sur téléphone ; thème clair uniquement.
- Tableau de bord avec raccourcis de création et menu latéral.
- `badge-status` « Brouillon » / « Publié » dans les listes.
- Fiche modèle : article, images avec crédit et licence, vedette, liste de ses apparitions et bouton « Ajouter une apparition » (modèle présélectionné).
- Formulaire d'apparition : collage du lien YouTube qui remplit vidéo et timecode modifiables, aperçu calé sur le timecode, message « Ce lien n'est pas un lien YouTube reconnu. Collez le lien de partage de la vidéo. » sans perte de saisie ; morceau et artistes en saisie prédictive avec « Créer “…” » ; sources ligne par ligne ; boutons « Enregistrer le brouillon », « Prévisualiser », « Publier » / « Dépublier » toujours visibles.
- Champs de formulaire : cadre `outline`, `on-surface` au focus, `error` avec message sous le champ.
- Voix : vouvoiement ou formes impersonnelles, phrases courtes, ni point d'exclamation ni emoji.

## Cross-Story Dependencies

- 1.1 est le socle de toutes les stories (starter, modules, bus, CI, `messages.fr.yaml`).
- 1.2 précède la saisie réelle par Jef ; son garde-fou sur les fixtures et son rangement des images par base sont repris par 1.10 et 1.13.
- 1.3 (authentification, jetons, thème EasyAdmin) précède toutes les stories de back-office 1.4 à 1.12.
- 1.4 → 1.5 : un modèle exige une marque ; le refus de supprimer une marque qui a des modèles est exposé en 1.4 et effectif en 1.5.
- 1.5 et 1.6 → 1.7 : une apparition exige un modèle, un morceau et un musicien ; 1.7 → 1.8 et 1.9.
- 1.10, 1.11, 1.12 s'appuient sur les fiches créées en 1.4 à 1.7 ; la table d'historique commune est partagée entre 1.7 (traces de suppression) et 1.12 (renommages).
- 1.13 exige les factories de tous les agrégats et sert de base aux pages publiques de l'Epic 2.
- La commande de sauvegarde locale de 1.2 est réutilisée au transfert du contenu en production (Epic 6).
