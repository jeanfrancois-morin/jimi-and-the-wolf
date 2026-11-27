---
title: "Addendum : Jimi and the Wolf"
status: final
created: 2026-11-26
updated: 2026-11-27
---

# Addendum : Jimi and the Wolf

Contenu utile aux documents suivants (PRD, architecture) qui n'a pas sa place dans le brief.

## Feuille de route reportée (après v1)

- **Comptes contributeurs** : des musiciens invités se créent un compte et rédigent eux-mêmes leurs fiches. Ouverture prévue à tous les instruments, au-delà de la guitare.
- **Modération** : circuit de relecture et de validation avant publication.
- **Commentaires communautaires** : les membres apportent des précisions ou des corrections aux anecdotes.
- **Hérité de la v0, non confirmé** : SSO (Google, Spotify, Qobuz), historique de lecture par utilisateur, reprise de la lecture.

## Contexte technique hérité de la v0

Le dossier `docs/draft-v0/` contient une stack déjà choisie, quatre ADR et des règles d'accessibilité. Ces éléments serviront de matière à l'architecture, sans faire foi.

- **Stack** : Symfony 8, API Platform, PostgreSQL, FrankenPHP. Front en React 19, TypeScript, Tailwind et Vite.
- **ADR** : architecture DDD, VichUploader, API Platform, composants front.
- **Lecture audio** : YouTube intégré via `audioUrl` et `seekTo`.

## Points de la v0 à reprendre dans le PRD

- **Contraintes esquissées** : un score Lighthouse supérieur à 90, une licence open source (MIT), un README et un guide de contribution.
- **Accessibilité** : la règle A11Y-01 (images décoratives avec `alt=""` par défaut, `altText` en base pour les images informatives), dans `docs/draft-v0/specs/accessibility.md`.
- **Routes** : CAT-01 utilise `/instruments` alors que CAT-02 filtre via `/?type=…`. Il faut harmoniser, et ajouter l'entrée par artiste et le lien partageable vers une apparition.
- **User stories** : CAT-01 à 06 et PLY-01 à 06 restent valables comme base. Il faut les compléter pour les apparitions, les artistes, le partage, le back-office et les vidéos indisponibles.

## Pistes pour le back-office (à trancher en architecture)

- **EasyAdmin** : le choix le plus naturel avec Symfony, et le plus rapide pour un auteur unique.
- **Sulu** : un CMS complet, probablement surdimensionné pour 50 fiches.
- **React Admin** : cohérent avec le front React, mais à brancher sur API Platform.

## Droits des photos : options sûres (à vérifier)

La mention des marques couvre les noms et les logos, pas les droits du photographe. Un projet non commercial n'en est pas exempté.

- **Photos personnelles** : prises par l'auteur ou par des amis musiciens, avec leur accord.
- **Licence libre** : Wikimedia Commons, par exemple, en respectant le crédit et la licence de chaque image.
- **Visuels avec autorisation** : kits presse des fabricants ou photographes, sur accord écrit.

## Matière éditoriale existante

- Brouillon d'article sur la Les Paul : `Jimi-and-the-wolf-agentic/src/DataFixtures/data/instrument_articles_markdown/gibson_les_paul_1975.md`. Le titre « 1975 » vient de l'image d'illustration. Il faudra le réécrire en article de modèle qui cite les versions jouées et leur époque : la « Number One » '59 de Page pendant la période Led Zeppelin, *Pearly Gates* de Gibbons, la Derrig de Slash, la Goldtop de Gilmour sur le solo de *The Wall*. Ces faits sont à sourcer.
