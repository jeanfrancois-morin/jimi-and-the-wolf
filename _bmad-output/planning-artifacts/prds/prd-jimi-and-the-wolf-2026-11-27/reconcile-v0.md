---
title: "Réconciliation : ébauche v0 → PRD Jimi and the Wolf"
created: 2026-11-27
entrée: docs/draft-v0/ (user-stories/catalog.md, user-stories/player.md, specs/project.md, specs/accessibility.md, adr/)
cible: prd.md, addendum.md (même dossier)
---

# Réconciliation de l'ébauche v0 avec le PRD

## Méthode

J'ai comparé chaque critère d'acceptation des stories CAT-01 à CAT-06 et PLY-01 à PLY-06, ainsi que les contraintes de `specs/project.md` et la règle A11Y-01, au PRD et à son addendum. Les ADR ont servi à repérer une contrainte produit disparue, et non à exiger leur reprise.

Une divergence tracée dans le `.memlog.md` et expliquée dans le PRD ou l'addendum n'est pas un écart. La liste des divergences tracées est en fin de document.

Les destinations possibles sont : **PRD** (comportement produit à ajouter ou préciser), **UX** (à transmettre à l'étape `bmad-ux`), **architecture** (à transmettre à `bmad-architecture`) et **à ignorer** (rendu caduc par le nouveau modèle).

## 1. Écarts à traiter

### E-1 : Pochettes des morceaux et portraits des musiciens et interprètes disparus

- **Source v0.** CAT-03 (« morceaux associés … avec leur pochette »), CAT-04 (« Chaque morceau affiche : pochette »), CAT-06 (« Affiche : pochette »), PLY-01 (« pochette du morceau » dans le lecteur), ADR 002 (images pour Artist, Instrument et MusicPiece : « pochettes de morceaux, portraits d'artistes »).
- **État dans le PRD.** FR-27 ne prévoit des images que pour les modèles et les marques. Aucune image n'est prévue pour les morceaux, les interprètes et les musiciens. FR-16 exige une « image » dans l'aperçu de lien d'une apparition sans dire laquelle. Le memlog ne trace aucune décision de retrait. La question ouverte 3 (droits des photos) peut l'expliquer, mais le PRD ne le dit pas.
- **Gravité.** Haute. L'identité visuelle « type streaming » repose sur les pochettes, et FR-16 dépend d'une image.
- **Destination.** PRD.
- **Correction.** Trancher et écrire la décision. Soit on étend FR-27 aux morceaux (pochette), aux interprètes et aux musiciens (portrait), avec crédit et licence. Soit on exclut explicitement ces images en §7.2 en citant les droits (pochettes sous copyright, portraits soumis au droit à l'image). Dans les deux cas, FR-16 doit préciser l'image de l'aperçu, par exemple « l'image du modèle ».

### E-2 : Contrainte de l'intégration YouTube sur la forme du lecteur

- **Source v0.** PLY-01 : « barre persistante, style Spotify », « La lecture démarre sur YouTube en mode intégré ». L'aspect « barre audio » est seul visible dans la v0. La vidéo n'y apparaît pas.
- **État dans le PRD.** §6 dit que « l'écoute passe par YouTube ». FR-14 décrit un lecteur persistant. Rien ne dit si la vidéo est visible. Or les conditions de l'API YouTube imposent un lecteur intégré visible, d'une taille minimale, et interdisent d'isoler l'audio de la vidéo. Un lecteur réduit à une barre audio les enfreindrait. Ces conditions sont à vérifier dans leur version en vigueur.
- **Gravité.** Haute. Cette contrainte peut invalider la forme du lecteur et le parcours mobile (NFR-3).
- **Destination.** PRD (une contrainte en une ligne), puis UX et architecture.
- **Correction.** Ajouter à FR-14 ou à §6 : « Le lecteur respecte les conditions d'utilisation de YouTube : la vidéo intégrée reste visible pendant la lecture. » Transmettre ensuite à l'UX la conception d'un lecteur persistant qui montre la vidéo, sur ordinateur comme sur mobile. Transmettre à l'architecture la vérification des conditions de l'API YouTube.

### E-3 : États de chargement, d'erreur et de page introuvable

- **Source v0.** CAT-01 et CAT-04 : « Un état de chargement (skeleton) est affiché », « Un message d'erreur est affiché si l'API est indisponible ».
- **État dans le PRD.** Seul l'échec de la vidéo est traité (FR-17, FR-19). Le PRD ne dit rien du site indisponible, d'une URL inexistante, ni d'un contenu dépublié ou supprimé. Ce dernier cas compte pourtant pour UJ-2 et UJ-4 : un lien d'apparition partagé, puis dépublié par l'auteur (FR-24), mène quelque part.
- **Gravité.** Moyenne.
- **Destination.** PRD pour le comportement, UX pour la forme (skeleton, illustrations, messages).
- **Correction.** Ajouter une exigence, par exemple FR-30 « États d'erreur » ou un point de FR-8. Une URL inexistante, ou celle d'un contenu brouillon, dépublié ou supprimé, affiche une page « introuvable » qui renvoie vers l'accueil et les listes. Une erreur du site affiche un message compréhensible. Le skeleton et la forme exacte des messages partent à l'UX. Avec le rendu serveur (NFR-1), « API indisponible » devient une erreur serveur, et ce point part à l'architecture.

### E-4 : Commandes et état du lecteur incomplets

- **Source v0.** PLY-01 : le lecteur affiche « boutons Play/Pause, barre de progression ». PLY-02 : « L'état du bouton reflète l'état de lecture », « La barre de progression se met à jour en temps réel ». PLY-06 : la fermeture « stoppe la lecture et masque la barre » et « réinitialise l'état ».
- **État dans le PRD.** FR-14 : « mettre en pause, reprendre et fermer ». Aucune progression n'est affichée. Le PRD ne dit pas que fermer arrête la lecture, ni ce que devient le lecteur après fermeture. Il ne dit pas non plus comment le lecteur se comporte quand la vidéo échoue en cours de lecture : FR-17 détecte l'échec, FR-19 ne traite que la page.
- **Gravité.** Moyenne.
- **Destination.** PRD pour le comportement, UX pour la présentation.
- **Correction.** Compléter FR-14 avec trois points. (a) Le lecteur montre l'état de lecture, en lecture ou en pause, et la progression dans le passage. (b) Fermer le lecteur arrête la lecture. Le lecteur ne réapparaît qu'à la prochaine écoute lancée par le visiteur. (c) Si la vidéo échoue à se charger, le lecteur affiche le message de FR-19. L'icône play/pause, la barre de progression et le comportement de la zone fermée partent à l'UX.

### E-5 : Informations affichées sur les fiches et dans les listes

- **Source v0.** CAT-01 : chaque instrument affiche « photo, nom, marque, modèle, année, type ». CAT-03 : « année », « description complète ». CAT-04 : « pochette, titre, artiste, genre ». CAT-06 : « année (si disponible) ». project.md : catalogue « classé par marque, modèle, époque » et morceaux « classé par genre, époque ».
- **État dans le PRD.** FR-1 : « description, marque, type, image ». L'année ou l'époque du modèle a disparu, et la « version » de l'apparition ne la remplace qu'en partie. FR-3 dit « les informations du morceau » sans les nommer : l'année n'y figure pas, et le genre n'est plus défini. Le retrait du filtre par genre est tracé. La conservation du genre comme information affichée ne l'est pas. FR-6 ne dit pas ce qu'affiche un élément de liste. Le classement par époque n'est ni repris ni exclu.
- **Gravité.** Moyenne.
- **Destination.** PRD pour les champs, UX pour la composition des cartes.
- **Correction.** Dans FR-1, ajouter l'époque ou les années de production du modèle. Dans FR-3, nommer les informations du morceau : au minimum le titre, l'interprète et l'année de sortie, et préciser si le genre est conservé comme simple libellé. Ajouter en §7.2 « classement ou filtre par époque » si on l'exclut, ou le reprendre dans FR-6. Le contenu des cartes de liste part à l'UX.

### E-6 : Esthétique sombre de type streaming

- **Source v0.** project.md §4 : « interface moderne type Spotify, Deezer, Qobuz », « couleurs sombres avec des accents de couleurs vives pour les éléments interactifs ».
- **État dans le PRD.** Le PRD et l'addendum n'en parlent pas. Le memlog ne trace aucune décision.
- **Gravité.** Moyenne. C'est une intention de marque assumée dans la v0, et elle risque de se perdre.
- **Destination.** UX.
- **Correction.** Noter dans l'addendum, section « pour l'UX », que la v0 visait une esthétique sombre de type streaming, à confirmer ou à revoir dans `DESIGN.md`. Une vigilance accompagne ce point : un thème sombre doit garder les contrastes RGAA (NFR-2).

### E-7 : Lecteur persistant et rendu serveur

- **Source v0.** PLY-03 : « La lecture n'est pas interrompue lors d'un changement de route », « contexte React global (`PlayerContext`) ».
- **État dans le PRD.** FR-14 (lecteur persistant) et NFR-1 (contenu rendu sans JavaScript côté robot) coexistent sans que leur tension soit relevée. Une navigation par rechargement complet couperait la lecture.
- **Gravité.** Moyenne.
- **Destination.** Architecture.
- **Correction.** Signaler à l'architecture le besoin d'un rendu serveur combiné à une navigation côté client qui conserve le lecteur, par hydratation ou par une coquille persistante. `PlayerContext` est un choix d'implémentation et n'a pas à être repris.

### E-8 : « Le ou les modèles » d'une apparition

- **Source v0.** PLY-05 : « Si plusieurs instruments sont liés, ils sont tous affichés (ex. liste horizontale scrollable) », « Si aucun instrument n'est associé, la zone est masquée ».
- **État dans le PRD.** Le lecteur joue une apparition, et une apparition a exactement un modèle (glossaire, addendum « n — 1 Modèle »). Les cas « plusieurs » et « aucun » de PLY-05 deviennent donc caducs. Pourtant FR-14 dit encore « le ou les modèles de l'apparition en cours », ce qui contredit le glossaire.
- **Gravité.** Basse.
- **Destination.** PRD pour la formulation. La liste horizontale et la zone masquée sont à ignorer.
- **Correction.** Dans FR-14, remplacer « le ou les modèles » par « le modèle ». Si l'on veut montrer les autres modèles du même morceau, en faire un choix UX explicite.

### E-9 : Timecode absent

- **Source v0.** PLY-04 : « Si `seekTo` est `null` ou `0`, la lecture démarre depuis le début ».
- **État dans le PRD.** FR-22 déduit le timecode du lien YouTube collé. Le cas d'un lien sans `?t=` n'est pas traité.
- **Gravité.** Basse.
- **Destination.** PRD.
- **Correction.** Ajouter à FR-22 : « Sans timecode dans le lien, le timecode vaut 0 et la lecture démarre au début. »

### E-10 : Navigation, bouton retour et détails d'interface

- **Source v0.** CAT-03 et CAT-06 : « Bouton retour vers la liste ». CAT-04 : liste accessible « via un onglet navigation ». CAT-03 : description en « markdown rendu en HTML ». PLY-05 : « photo miniature + nom » dans le lecteur.
- **État dans le PRD.** Le PRD ne prévoit aucune navigation globale vers les listes, aucun fil d'Ariane et aucun retour. Le format riche de l'anecdote et de la description n'est pas mentionné.
- **Gravité.** Basse.
- **Destination.** UX pour la navigation globale, le retour et la miniature dans le lecteur. Architecture pour le format de texte riche.
- **Correction.** Transmettre à l'UX une navigation principale vers les cinq listes et l'accueil, et un moyen de revenir à la liste d'origine, en conservant le filtre de FR-6. Transmettre à l'architecture le format de saisie de l'anecdote et de la description (Markdown ou autre), qui dépend du back-office (FR-21).

### E-11 : Standards de code, CI/CD et choix techniques de la v0

- **Source v0.** project.md §2 et §4 : Biome, PHPStan, PSR-12, CI/CD GitHub Actions vers un VPS, structure DDD. CAT-02 et CAT-05 : filtre « appliqué côté client ». ADR 001 à 004.
- **État dans le PRD.** Absents, ce qui est normal pour un PRD. NFR-6 et SM-4 (lisibilité du dépôt) en sont le pendant produit.
- **Gravité.** Basse.
- **Destination.** Architecture.
- **Correction.** Transmettre ces choix à l'architecture comme base, sans obligation de les reprendre. Rattacher les standards de code et la CI à SM-4 : un dépôt outillé et vérifié sert la lisibilité. Le filtrage côté client est caduc avec le rendu serveur et l'URL partageable : à ignorer.

### E-12 : Portée de A11Y-01

- **Source v0.** accessibility.md, A11Y-01 : « toutes les images de l'application » sont décoratives par défaut, et l'attribut `alt=""` « doit toujours être présent ».
- **État dans le PRD.** La règle est reprise dans NFR-2 et FR-27, mais FR-27 ne couvre que les images des modèles et des marques (voir E-1). Une image seule dans un lien, comme une carte cliquable, ne peut pas être décorative si le lien n'a pas d'autre intitulé.
- **Gravité.** Basse.
- **Destination.** UX, puis architecture.
- **Correction.** Si E-1 étend les images, étendre aussi le texte alternatif facultatif de FR-27. Signaler à l'UX que chaque carte cliquable doit avoir un intitulé textuel. La présence systématique de `alt` relève de l'implémentation et de l'audit RGAA.

## 2. Points couverts ou divergences tracées (pas d'écart)

| Source v0 | Traitement dans le PRD |
|---|---|
| CAT-02 : filtre par type, bouton « Tous », URL qui reflète le filtre | FR-6 (filtre dans l'URL partageable, réinitialisation en une action) |
| CAT-02 : valeurs de `InstrumentType` | Glossaire, « Type d'instrument » |
| CAT-01 : `/` redirige vers `/instruments` | Remplacé par la page d'accueil (FR-7, UJ-5). NFR-5 harmonise les URL |
| CAT-05 : filtre par genre | Retiré : FR-6, §7.2, addendum et memlog |
| CAT-03 : « artiste associé » sur la fiche instrument | Remplacé par les apparitions et la scission interprète/musicien (glossaire, memlog, addendum) |
| CAT-03 et CAT-06 : bouton « Écouter » | FR-1, FR-3, FR-5 et FR-12 |
| PLY-01 : un nouveau morceau remplace l'ancien | FR-12 |
| PLY-03 : lecture continue pendant la navigation | FR-14 (sauf la tension technique décrite en E-7) |
| PLY-04 : démarrage au `seekTo` | FR-12 et le glossaire « Timecode » (sauf le cas vide décrit en E-9) |
| PLY-05 : clic sur l'instrument sans couper la lecture | FR-14 (liens) et lecteur persistant |
| project.md : SSO, historique et reprise de lecture | Exclus en §7.2, tracés dans le memlog |
| project.md : contributions et commentaires | Exclus en §6 et §7.2 (prévus pour la v2) |
| project.md : secrets via `.env` | NFR-7 (« jamais versionnés »). Le mécanisme `.env` relève de l'architecture |
| project.md : Lighthouse > 90 | NFR-4, plus strict : mobile et quatre catégories |
| project.md : licence MIT, README, guide de contribution | NFR-6 |
| accessibility.md : WCAG 2.1 | NFR-2 (RGAA 4.1, équivalent WCAG 2.1 AA), tracé dans le memlog |
| accessibility.md : A11Y-01 et `altText` futur | NFR-2 et FR-27 (sauf la portée décrite en E-12) |
| ADR 001, 003 et 004 (DDD, API Platform, composants) | Choix techniques sans contrainte produit perdue |

## 3. Synthèse par destination

- **PRD** : E-1 (images des morceaux et des personnes, image de l'aperçu), E-2 (contrainte YouTube), E-3 (page introuvable et contenu dépublié), E-4 (progression, état de lecture, arrêt à la fermeture, échec dans le lecteur), E-5 (champs des fiches, époque, genre), E-8 (« le modèle »), E-9 (timecode absent).
- **UX** : E-2 (forme du lecteur avec la vidéo visible), E-3 (skeleton, messages), E-4 (présentation des commandes), E-5 (cartes de liste), E-6 (esthétique sombre et contrastes), E-10 (navigation globale, retour), E-12 (intitulés des cartes).
- **Architecture** : E-2 (conditions de l'API YouTube), E-3 (erreurs serveur), E-7 (rendu serveur et lecteur persistant), E-10 (format de texte riche), E-11 (standards de code, CI/CD, choix techniques de la v0).
- **À ignorer** : liste horizontale et zone masquée de PLY-05 (E-8), filtrage côté client (E-11), `PlayerContext` (E-7).
