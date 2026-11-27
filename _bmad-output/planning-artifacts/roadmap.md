---
title: "Feuille de route BMAD : Jimi and the Wolf"
updated: 2026-11-27
---

# Feuille de route BMAD : Jimi and the Wolf

Ce document donne l'ordre des étapes du parcours BMAD, et la raison de cet ordre. Lance chaque étape dans une **nouvelle conversation**, puis coche-la quand le skill est terminé et commité (voir l'hygiène de commit dans `AGENTS.md`). À tout moment, `bmad-help` peut aussi déduire l'état du projet à partir des fichiers produits.

**Étape en cours : 2. PRD**

## Planification

- [x] **1. Product brief** (`bmad-product-brief`) — terminé le 2026-11-27.
  Le résultat est dans `briefs/brief-jimi-and-the-wolf-2026-11-26/` : `brief.md`, `addendum.md` et `.memlog.md`.

- [ ] **2. PRD** (`bmad-prd`, menu [PRD])
  - **Entrées** : le brief et l'addendum, ainsi que les user stories CAT/PLY de `docs/draft-v0/`, qui servent de base.
  - **Pourquoi maintenant** : le brief dit quoi et pour qui. Le PRD transforme ces intentions en exigences testables.
  - **Points à couvrir** : les apparitions, l'entrée par artiste, le lien partageable vers un passage, le back-office pour un auteur unique, le cas d'une vidéo indisponible et les contraintes de la v0 (Lighthouse, MIT, accessibilité, routes).

- [ ] **3. UX** (`bmad-ux`, menu [CU])
  - **Entrées** : le PRD.
  - **Pourquoi** : cette étape est vivement conseillée, car l'interface est au cœur du produit. Il faut concevoir le lecteur persistant, la triple entrée (instrument, morceau, artiste), le partage d'un passage et une fiche qui reste utile sans le son.

- [ ] **4. Architecture** (`bmad-architecture`, menu [CA])
  - **Entrées** : le PRD et l'UX, plus la stack et les ADR 001 à 004 de la v0.
  - **Pourquoi** : elle fige les décisions qui gardent les stories cohérentes, avant de les découper.
  - **À trancher** : l'outil de back-office (EasyAdmin, Sulu ou React Admin), le modèle de données des apparitions et l'atténuation du risque YouTube.

- [ ] **5. Epics et stories** (`bmad-create-epics-and-stories`, menu [CE])
  - **Entrées** : le PRD et l'architecture.

- [ ] **6. Sprint planning** (`bmad-sprint-planning`, menu [SP])
  - **Pourquoi** : il vérifie que la planification est assez complète (PASS, CONCERNS ou FAIL), puis génère le suivi de sprint.

## Implémentation

- [ ] **7. Build, story par story** (`bmad-build`), avec une branche par story et une PR. En option, `bmad-code-review`, `bmad-qa-generate-e2e-tests` et `bmad-retrospective` en fin d'epic.

## Options, à tout moment

- [ ] **Recherche concurrentielle** (`bmad-deep-recon`, type *competitive*). Elle lève la dernière hypothèse du brief en comparant Equipboard, Rig Rundown et les forums. C'est utile avant ou pendant le PRD.
- **Rafraîchir `AGENTS.md`** (`bmad-project-context`) une fois que le code existe : commandes vérifiées, conventions, pièges connus.

## Chantier éditorial, en parallèle du code

Le brief identifie les 50 apparitions comme le vrai chemin critique, plus que le code.

- [ ] Estimer le temps de rédaction d'une apparition.
- [ ] Réécrire l'article Les Paul en article de modèle (voir l'addendum).
- [ ] Clarifier les droits des photos avant toute publication.
