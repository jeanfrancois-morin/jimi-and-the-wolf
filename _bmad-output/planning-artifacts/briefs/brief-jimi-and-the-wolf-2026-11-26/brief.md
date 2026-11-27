---
title: "Product Brief : Jimi and the Wolf"
status: final
created: 2026-11-26
updated: 2026-11-27
---

# Product Brief : Jimi and the Wolf

## En bref

Jimi and the Wolf relie des instruments iconiques aux passages de morceaux célèbres où on les entend. Le nom est un clin d'œil à *Pierre et le Loup* de Prokofiev, où chaque personnage est un instrument. Ici, chaque instrument raconte les morceaux qu'il a marqués. Le visiteur entre par un instrument, un morceau ou un artiste. Il lit une anecdote sourcée, puis écoute le passage au moment exact où l'instrument sonne.

C'est un projet passion porté par un guitariste professionnel et formateur en développement web. Il prolonge *Guitar Shop*, le fil rouge de live coding Symfony nommé d'après l'album de Jeff Beck. C'est aussi une vitrine : un produit livré de bout en bout et piloté avec une méthode spec-driven (BMAD).

## Le problème

Entre musiciens, une question revient sans cesse : « sur quoi il joue, là ? » Les réponses existent, mais elles sont éparpillées entre forums, interviews, vidéos de matériel et bases d'équipement. Elles sont rarement sourcées et toujours séparées du son : on lit le nom d'une guitare sans pouvoir entendre le passage. Les légendes circulent, et les détails qui intéressent vraiment un musicien se perdent.

Exemple type : on attend une Stratocaster sur *Another Brick in the Wall pt. 2*, et Gilmour l'utilise effectivement sur le reste du morceau. Le solo, lui, a été enregistré sur une Les Paul.

`[HYPOTHÈSE]` Aucune analyse des sites existants (Equipboard, Rig Rundown, forums) n'a été menée. L'affirmation « aucun ne relie le matériel au passage écouté » reste à vérifier.

## La solution

- **Un article par modèle d'instrument** (par exemple la Gibson Les Paul). Il décrit le modèle et cite les versions précises jouées par les musiciens. Un article par modèle évite les répétitions et reste maintenable.
- **Des apparitions.** Une apparition relie un modèle à un passage précis d'un morceau : l'artiste, la version exacte de l'instrument, le timecode et la source. C'est elle qui porte l'anecdote.
- **Trois entrées dans le catalogue** : par instrument, par morceau ou par artiste.
- **Une écoute au bon moment.** Un lecteur YouTube intégré démarre au timecode du passage. Il reste actif pendant la navigation, pour qu'on continue d'écouter en explorant.
- **Un lien partageable vers un passage**, pour montrer un solo à un autre musicien ou à un élève.
- **Un back-office d'édition** pour l'auteur : saisie, sources, médias, publication.

## Ce qui le distingue

- **La preuve sonore.** On entend le passage exact au lieu de seulement lire le nom de l'instrument.
- **Le détail qui surprend.** La ligne éditoriale privilégie ce qui nuance ou corrige l'idée reçue.
- **Un regard de musicien professionnel**, sources à l'appui.

Il n'existe pas de barrière technique à l'imitation. La valeur tient au contenu et à la voix éditoriale.

## Pour qui

- **Les musiciens curieux du matériel**, guitaristes en premier. Ils cherchent le son d'un morceau qu'ils travaillent, ou veulent comprendre comment un son a été obtenu.
- **Les professeurs de musique**, qui veulent montrer un passage précis à un élève.
- **Les mélomanes curieux** de l'histoire des instruments.
- **Plus tard, des contributeurs** : des amis musiciens, qui couvriront tous les instruments.
- **Pour le volet portfolio, des responsables techniques, des collègues et des apprenants**, qui liront le dépôt et la démarche, et y découvriront une approche spec-driven pilotée avec un framework comme BMAD.

## Ligne éditoriale

- Chaque article de modèle nomme les versions réellement jouées, avec leur année et leur contexte (époque, album).
- Toute affirmation sur qui a joué quoi, et sur quel enregistrement, est sourcée autant que possible : un lien, ou une référence à un documentaire, une biographie, une interview.
- On privilégie l'anecdote qui surprend, et on corrige les légendes plutôt que de les répéter.
- Le ton est celui d'un musicien qui parle à d'autres musiciens.

## Critères de réussite

Il n'y a pas d'objectif d'audience : le projet ne cherche pas à faire le buzz. La réussite se lit à des signaux observables.

- Des musiciens et des élèves partagent spontanément des liens vers des passages.
- Des musiciens extérieurs au cercle de l'auteur signalent des corrections ou des ajouts.
- Côté portfolio, le dépôt et la démarche BMAD sont lisibles en quelques minutes par un responsable technique, un collègue ou un apprenant.
- Le lancement a lieu avec **50 apparitions publiées**, guitares surtout.

## Périmètre de la v1

**Inclus**
- Le catalogue des modèles, des morceaux et des artistes, avec leurs fiches et leurs filtres.
- Le lecteur persistant qui démarre au timecode.
- Le lien partageable vers un passage.
- Le back-office pour un auteur unique.
- Une fiche qui reste utile si la vidéo est indisponible.
- 50 apparitions, rédigées et publiées par l'auteur.

**Exclu**
- Les comptes publics, les contributions et la modération.
- Les commentaires.
- Le SSO et l'historique de lecture.
- L'hébergement de fichiers audio.
- Une promesse de publication régulière : le rythme sera irrégulier.

## Risques et questions ouvertes

- **Dépendance à YouTube.** Ce risque est accepté et traité par atténuation : détection des vidéos devenues indisponibles, plusieurs sources possibles par passage, fiche lisible même sans le son.
- **Charge éditoriale.** Les 50 apparitions restent à écrire : c'est le chemin critique, plus que le code. Le temps nécessaire par apparition n'est pas encore estimé.
- **Droits des photos d'instruments.** Le projet est non commercial, sans modèle économique. La piste envisagée, une mention de copyright et des marques, est à vérifier : elle ne couvre pas les droits du photographe, que le caractère non commercial ne lève pas. Options sûres dans l'addendum.
- **Paysage concurrent.** Il n'a pas encore été étudié (voir le problème).

## Vision

Si la collection prend, elle s'ouvre aux amis musiciens, puis à tous les instruments. Les contributeurs disposent de comptes et rédigent de façon autonome, sous modération. Les membres enrichissent les fiches par leurs commentaires. À terme, Jimi and the Wolf devient la référence qu'on cite quand quelqu'un demande « sur quoi il joue, là ? », et dont on partage le lien.
