---
title: "Réconciliation : product brief → PRD"
created: 2026-11-27
entrée: _bmad-output/planning-artifacts/briefs/brief-jimi-and-the-wolf-2026-11-26/ (brief.md, addendum.md, .memlog.md)
cible: prd.md, addendum.md (lus avec le .memlog.md du PRD)
---

# Réconciliation : product brief → PRD

Ce document liste ce que le brief contient et que le PRD et son addendum perdent ou déforment. Les divergences tracées dans le memlog du PRD et expliquées dans le PRD ne sont pas comptées comme des écarts : une seule vidéo par apparition (§7.2), la distinction entre interprète et musicien (§3), l'ajout de la marque (FR-2), le retrait du filtre par genre (FR-6, addendum), et cinq entrées au lieu de trois (§1).

## Synthèse

| # | Écart | Gravité |
|---|-------|---------|
| 1 | La ligne éditoriale (ton, voix, corriger les légendes) n'a aucune exigence | Haute |
| 2 | Aucune section risques. La charge éditoriale, chemin critique, disparaît | Haute |
| 3 | L'article de modèle, qui cite les versions jouées avec leur époque et leur album, devient une simple « description » | Moyenne |
| 4 | Droits photo : la contrainte n'est pas posée, et l'addendum déforme l'argument du « non commercial » | Moyenne |
| 5 | La vision à long terme et le public des futurs contributeurs disparaissent | Moyenne |
| 6 | Le critère portfolio (SM-4) n'est validé que par la licence et le README | Basse |
| 7 | Le problème et l'origine du projet (nom, Guitar Shop, vitrine) sont absents | Basse |
| 8 | Le §0 annonce des choix techniques dans l'addendum, qui n'en contient pas | Basse |
| 9 | SM-2 « extérieurs au cercle » n'est pas observable tel que FR-28 est spécifié | Basse |

## Détail des écarts

### 1. Ligne éditoriale, ton et voix éditoriale : haute

**Brief.**
- § Ligne éditoriale : « Le ton est celui d'un musicien qui parle à d'autres musiciens. » et « on corrige les légendes plutôt que de les répéter ».
- § Ce qui le distingue : « Le détail qui surprend. La ligne éditoriale privilégie ce qui nuance ou corrige l'idée reçue. » et « La valeur tient au contenu et à la voix éditoriale. »
- Même section : « Il n'existe pas de barrière technique à l'imitation. »

**PRD.** Le §1 garde « le détail qui corrige l'idée reçue » et « le regard d'un musicien professionnel ». Il réduit « au contenu et à la voix éditoriale » à « La valeur tient au contenu ». Le PRD ne dit rien du ton ni du registre, ni de la règle « corriger les légendes plutôt que les répéter ». L'idée que le contenu est la seule défense, faute de barrière technique, disparaît aussi. Aucune FR, NFR ou section ne porte la ligne éditoriale. Les FR-9 et FR-10 ne couvrent que la structure et les sources. Or c'est le différenciateur du produit. Sans exigence, l'UX (microcopie, pages, accueil) et les stories de contenu n'en hériteront pas.

**Correction proposée.** Ajouter au PRD une section courte « Ligne éditoriale », hors FR, qui serve de référence pour l'UX et la rédaction des 50 apparitions. Elle reprendrait les quatre règles du brief : versions nommées avec année et contexte, affirmations sourcées autant que possible, anecdote qui surprend et légendes corrigées, ton d'un musicien qui parle à des musiciens. Rétablir « et à la voix éditoriale » au §1. Envisager un critère contre-indicateur : une apparition qui ne fait que répéter l'idée reçue ne justifie pas sa place.

### 2. Risques absents, charge éditoriale perdue : haute

**Brief.** § Risques et questions ouvertes :
- « Charge éditoriale. Les 50 apparitions restent à écrire : c'est le chemin critique, plus que le code. Le temps nécessaire par apparition n'est pas encore estimé. »
- « Dépendance à YouTube. Ce risque est accepté et traité par atténuation. »

**PRD.** Le PRD n'a pas de section risques.
- La dépendance à YouTube est traitée par ses mitigations (FR-17 à FR-19, FR-25). Le PRD ne dit pas explicitement que le risque est accepté.
- La charge éditoriale n'apparaît nulle part. SM-3 (50 apparitions) et SM-C2 en parlent indirectement, sans dire que c'est le chemin critique ni que l'effort n'est pas estimé.
- Cette perte a des conséquences en aval. Le sprint planning et le découpage en epics risquent de traiter le contenu comme un détail de fin de projet. Le back-office (UJ-3) n'a aucune exigence d'efficacité de saisie liée à ce volume.

**Correction proposée.** Ajouter une section « Risques ». Elle couvrirait la dépendance à YouTube (acceptée, atténuée par FR-17 à FR-19 et FR-25), la charge éditoriale (chemin critique, effort par apparition à estimer, par exemple en chronométrant les cinq premières) et les droits photo (voir l'écart 4). Le PRD pourrait aussi demander que le contenu soit planifié comme un chantier à part entière, avec un suivi des 50 apparitions, en parallèle du code.

### 3. Article de modèle et versions jouées : moyenne

**Brief.**
- § La solution : « Un article par modèle d'instrument […] Il décrit le modèle et cite les versions précises jouées par les musiciens. »
- § Ligne éditoriale : « Chaque article de modèle nomme les versions réellement jouées, avec leur année et leur contexte (époque, album). »
- Addendum, § Matière éditoriale existante : le brouillon Les Paul est à réécrire en article de modèle qui cite la « Number One » '59 de Page, *Pearly Gates*, la Derrig de Slash et la Goldtop de Gilmour, faits à sourcer.

**PRD.** La FR-1 parle d'une « description ». Le glossaire définit la version (année, finition, exemplaire), mais rattachée à l'apparition. Le contexte (époque, album) n'est pas exigé. La question ouverte 2 (enregistrement studio ou live) n'en couvre qu'une partie. Le brouillon Les Paul et sa réécriture ne sont pas repris.

**Correction proposée.**
- Préciser la FR-1 : la page modèle est un article rédigé qui présente le modèle et met en perspective les versions jouées, avec leur année et leur contexte. Les apparitions listées complètent l'article.
- Rattacher la question ouverte 2 à cette exigence : l'époque et l'album font partie du contexte attendu.
- Mentionner le brouillon Les Paul dans l'addendum comme premier contenu à réécrire, et comme cas test pour l'UX.

### 4. Droits des photos : moyenne

**Brief.**
- § Risques : la piste envisagée (copyright et mention des marques) « ne couvre pas les droits du photographe, que le caractère non commercial ne lève pas ».
- Addendum : trois options sûres (photos personnelles, licence libre type Wikimedia Commons, visuels autorisés par écrit).

**PRD.**
- La FR-27 impose un crédit et une licence affichés, ce qui est bien.
- La question 3 renvoie à l'addendum du brief.
- Le PRD ne contient aucune règle bloquante. Une image sans droits vérifiés peut être publiée. Elle sert pourtant à la page modèle (FR-1) et à l'aperçu de lien (FR-16), qui la diffuse hors du site.
- L'addendum du PRD, § Idées pour la v2, écrit que le brief pose le projet comme non commercial « en partie pour les droits des photos ». Cela déforme le brief, qui dit justement que le caractère non commercial ne protège pas des droits du photographe. Seul l'argument sur les marques en dépend.

**Correction proposée.**
- Ajouter à la FR-27 une règle : seules les images d'une des trois origines sûres sont publiables. Le back-office demande l'origine et refuse la publication d'une image sans crédit ni licence.
- Prévoir l'état « modèle sans image ».
- Reformuler la phrase de l'addendum : le non-commercial sert l'argument des marques, pas celui des photos.

### 5. Vision à long terme et futurs contributeurs : moyenne

**Brief.**
- § Vision : ouverture aux amis musiciens, puis à tous les instruments, avec des comptes contributeurs sous modération et des commentaires. « À terme, Jimi and the Wolf devient la référence qu'on cite quand quelqu'un demande "sur quoi il joue, là ?" »
- § Pour qui : « Plus tard, des contributeurs ».

**PRD.**
- Le §1, intitulé « Vision », décrit le produit v1 et non l'ambition.
- La question « sur quoi il joue, là ? », moteur du brief, disparaît.
- Les contributeurs ne figurent pas dans les utilisateurs. Le §7.2 renvoie à la v2 les comptes et la modération, sans dire que c'est la trajectoire visée.
- L'architecture perd ainsi une contrainte implicite : ne pas fermer la porte au multi-auteur ni à la modération (auteur sur les apparitions, statuts extensibles).

**Correction proposée.**
- Ajouter au §1 deux phrases de vision à long terme, avec la question « sur quoi il joue, là ? ».
- Ajouter au §2.1 les contributeurs futurs (hors v1).
- Noter dans l'addendum, pour l'architecture, qu'il faut prévoir l'évolution vers plusieurs auteurs et un circuit de modération (feuille de route reportée du brief).

### 6. Critère portfolio, SM-4 : basse

**Brief.** § Critères : « le dépôt et la démarche BMAD sont lisibles en quelques minutes ». § En bref : « une vitrine : un produit livré de bout en bout et piloté avec une méthode spec-driven ».

**PRD.** SM-4 est validé par NFR-6 seulement (MIT, README, guide de contribution). Rien n'exige que le README présente la démarche BMAD et donne accès aux artefacts de planification, ni que le produit soit livré de bout en bout (en ligne).

**Correction proposée.** Compléter NFR-6. Le README présente le projet et la démarche spec-driven, et renvoie aux artefacts (`_bmad-output/`) et à la feuille de route. Le site v1 est déployé et accessible publiquement.

### 7. Problème et origine du projet : basse

**Brief.**
- § Le problème : les réponses sont « éparpillées », « rarement sourcées et toujours séparées du son », et « les légendes circulent ».
- § En bref : le clin d'œil à *Pierre et le Loup*, le prolongement de *Guitar Shop*, et le profil de l'auteur (guitariste professionnel et formateur).

**PRD.** Le PRD n'énonce pas le problème. Le nom et son sens ne sont pas expliqués, alors qu'ils peuvent servir à la présentation de l'accueil (FR-7) et à l'UX.

**Correction proposée.** Ajouter au §1 une phrase sur le problème et une sur l'origine du nom. Le §0 peut aussi renvoyer au brief pour le contexte.

### 8. Le §0 annonce des choix techniques absents : basse

**Brief.** Son addendum contient la stack v0 (Symfony 8, API Platform, React 19…), les ADR et les pistes pour le back-office (EasyAdmin, Sulu, React Admin).

**PRD.** Le §0 dit : « Les choix techniques, la recherche concurrentielle et les idées pour la v2 sont dans l'addendum ». L'addendum du PRD ne contient aucun choix technique. La matière reste dans l'addendum du brief, ce qui suffit, mais le renvoi est faux.

**Correction proposée.** Corriger le §0 pour qu'il renvoie à l'addendum du brief pour le contexte technique v0 et les pistes du back-office. Une autre option est d'ajouter ce renvoi à l'addendum du PRD.

### 9. SM-2 « extérieurs au cercle de l'auteur » : basse

**Brief.** § Critères : « Des musiciens extérieurs au cercle de l'auteur signalent des corrections ou des ajouts. »

**PRD.** SM-2 reprend la formule. La FR-28 rend l'adresse mail facultative, et rien ne permet de distinguer un signalement venu de l'extérieur. Le critère n'est donc pas observable tel quel.

**Correction proposée.** Accepter une appréciation manuelle par l'auteur, à écrire dans SM-2. Une autre option est d'ajouter à la FR-28 un champ facultatif « comment avez-vous connu le site ».

## Points vérifiés sans écart

- **Publics.** Les musiciens, les professeurs, les mélomanes et les lecteurs du dépôt sont repris au §2.1. Les recruteurs, retirés dans le brief, restent absents.
- **Écoute.** Le lecteur persistant, le timecode, le lien partageable et la fiche lisible sans vidéo sont repris dans FR-11 à FR-19.
- **Hors v1.** Les comptes, les commentaires, le SSO, l'historique, l'hébergement audio et la promesse de rythme sont exclus (§6, §7.2).
- **Sources.** La règle « autant que possible » devient FR-10, avec l'état non sourcé, et SM-C2 la contrebalance.
- **Lancement et audience.** Les 50 apparitions, guitares surtout, et l'absence d'objectif d'audience sont repris dans SM-3 et SM-C1.
- **Points v0 hérités.** Lighthouse, MIT, A11Y-01 et l'harmonisation des routes sont repris dans les NFR.
- **Paysage concurrent.** L'hypothèse du brief est levée par la recherche concurrentielle (addendum du PRD).
- **Plusieurs vidéos par passage.** Le brief en prévoyait plusieurs. La correction est tracée dans le memlog et expliquée au §7.2.
