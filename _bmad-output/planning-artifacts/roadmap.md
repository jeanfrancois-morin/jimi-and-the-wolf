---
title: "Feuille de route BMAD : Jimi and the Wolf"
updated: 2026-11-27
---

# Feuille de route BMAD : Jimi and the Wolf

Ce document donne l'ordre des étapes du parcours BMAD, et la raison de cet ordre. Lance chaque étape dans une **nouvelle conversation**, puis coche-la quand le skill est terminé et commité (voir l'hygiène de commit dans `AGENTS.md`). À tout moment, `bmad-help` peut aussi déduire l'état du projet à partir des fichiers produits.

**Étape en cours : 3. UX**

## Planification

- [x] **1. Product brief** (`bmad-product-brief`) — terminé le 2026-11-27.
  Le résultat est dans `briefs/brief-jimi-and-the-wolf-2026-11-26/` : `brief.md`, `addendum.md` et `.memlog.md`.

- [x] **2. PRD** (`bmad-prd`) — terminé le 2026-11-27.
  Le résultat est dans `prds/prd-jimi-and-the-wolf-2026-11-27/` : `prd.md`, `addendum.md`, `.memlog.md`, la recherche concurrentielle (`research-competitive.md`, ce qui coche aussi l'option ci-dessous), les réconciliations et la revue.

- [ ] **3. UX** (`bmad-ux`, menu [CU])
  - **Entrées** : le PRD et son addendum (section « Pour l'UX »).
  - **Pourquoi** : cette étape est vivement conseillée, car l'interface est au cœur du produit. Il faut concevoir le lecteur persistant avec une fenêtre vidéo visible (FR-14), les cinq entrées (modèle, marque, morceau, interprète, musicien), le partage et l'aperçu d'un lien, et une page qui reste utile sans le son.
  - **À trancher** : la forme de l'accès direct à une apparition (question ouverte 1 du PRD).

- [ ] **4. Architecture** (`bmad-architecture`, menu [CA])
  - **Entrées** : le PRD et l'UX, plus la stack et les ADR 001 à 004 de la v0.
  - **Pourquoi** : elle fige les décisions qui gardent les stories cohérentes, avant de les découper.
  - **À trancher** : l'outil de back-office (EasyAdmin, Sulu ou React Admin), le modèle de domaine (voir l'addendum du PRD, dont interprète et musicien), le rendu côté serveur exigé par le référencement (NFR-1) alors que la v0 partait sur une SPA, et les conditions d'utilisation de YouTube pour le lecteur persistant.

- [ ] **5. Epics et stories** (`bmad-create-epics-and-stories`, menu [CE])
  - **Entrées** : le PRD et l'architecture.

- [ ] **6. Sprint planning** (`bmad-sprint-planning`, menu [SP])
  - **Pourquoi** : il vérifie que la planification est assez complète (PASS, CONCERNS ou FAIL), puis génère le suivi de sprint.

## Implémentation

- [ ] **7. Build, story par story** (`bmad-build`), avec une branche par story et une PR. En option, `bmad-code-review`, `bmad-qa-generate-e2e-tests` et `bmad-retrospective` en fin d'epic.

## Options, à tout moment

- [x] **Recherche concurrentielle** — faite pendant le PRD (`prds/prd-jimi-and-the-wolf-2026-11-27/research-competitive.md`). L'hypothèse du brief est nuancée mais plutôt confirmée. Reddit et WhoSampled n'ont pas pu être consultés : un complément avec `bmad-deep-recon` reste possible.
- **Rafraîchir `AGENTS.md`** (`bmad-project-context`) une fois que le code existe : commandes vérifiées, conventions, pièges connus.

## Chantier éditorial, en parallèle du code

Le brief identifie les 50 apparitions comme le vrai chemin critique, plus que le code.

- [ ] Estimer le temps de rédaction d'une apparition.
- [ ] Réécrire l'article Les Paul en article de modèle (voir l'addendum).
- [ ] Clarifier les droits des photos avant toute publication (question ouverte 2 du PRD, à la charge de Jef avant le lancement).
