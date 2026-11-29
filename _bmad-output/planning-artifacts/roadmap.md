---
title: "Feuille de route BMAD : Jimi and the Wolf"
updated: 2026-11-29
---

# Feuille de route BMAD : Jimi and the Wolf

Ce document donne l'ordre des étapes du parcours BMAD, et la raison de cet ordre. Lance chaque étape dans une **nouvelle conversation**, puis coche-la quand le skill est terminé et commité (voir l'hygiène de commit dans `AGENTS.md`). À tout moment, `bmad-help` peut aussi déduire l'état du projet à partir des fichiers produits.

**Étape en cours : 7. Build, story par story** (première story : 1.1)

## Planification

- [x] **1. Product brief** (`bmad-product-brief`) — terminé le 2026-11-27.
  Le résultat est dans `briefs/brief-jimi-and-the-wolf-2026-11-26/` : `brief.md`, `addendum.md` et `.memlog.md`.

- [x] **2. PRD** (`bmad-prd`) — terminé le 2026-11-27.
  Le résultat est dans `prds/prd-jimi-and-the-wolf-2026-11-27/` : `prd.md`, `addendum.md`, `.memlog.md`, la recherche concurrentielle (`research-competitive.md`, ce qui coche aussi l'option ci-dessous), les réconciliations et la revue.

- [x] **3. UX** (`bmad-ux`) — terminé le 2026-11-28.
  Le résultat est dans `ux-designs/ux-jimi-and-the-wolf-2026-11-27/` : `DESIGN.md` (l'apparence), `EXPERIENCE.md` (le comportement), `.memlog.md` et les maquettes HTML dans `mockups/`. Principales décisions : thème clair uniquement, sur le modèle du shot Mp3million ; lecteur en barre haute sur ordinateur et en vignette flottante sur mobile ; une page propre pour chaque apparition (question ouverte 1 du PRD tranchée) ; les libellés « Artistes » et « Musiciens » dans l'interface ; pas de sources dans les listes. La relecture prose et structure (`bmad-review`) a été appliquée ; la revue multi-lentilles n'a pas été lancée.

- [x] **4. Architecture** (`bmad-architecture`) — terminé le 2026-11-28.
  Le résultat est dans `architecture/architecture-jimi-and-the-wolf-2026-11-28/` : `ARCHITECTURE-SPINE.md` (22 décisions, AD-1 à AD-22), `upstream-deltas.md` (écarts à reporter dans le PRD et l'UX), `.memlog.md`, les relectures dans `reviews/` et la vitrine `vitrine.html`. Principales décisions : hexagonal léger dans un monolithe Symfony 8.2 vérifié par deptrac ; lecteur persistant hors d'un `turbo-frame#content` (spike en première story front) ; EasyAdmin comme adaptateur remplaçable ; un seul Artiste aux rôles déduits ; un modèle par apparition ; fenêtre YouTube de 356 × 200 px (200 × 200 px sur mobile) ; disponibilité des vidéos tranchée par le serveur ; Umami auto-hébergé ; VPS sous Docker Compose (comparatif Hetzner, OVH, Scaleway à faire). Les écarts amont restent à reporter par une branche `docs/…`.

- [x] **5. Epics et stories** (`bmad-create-epics-and-stories`) — terminé le 2026-11-29.
  Le résultat est `epics.md` : 6 epics et 50 stories, avec critères d'acceptation. L'ordre : (1) Jef saisit son catalogue, (2) le visiteur parcourt le catalogue, en commençant par le spike du layout et du lecteur, (3) l'écoute et le partage, (4) les vidéos disparues, (5) les précisions et la mesure, (6) la mise en ligne. Principales décisions : la mise en ligne vient en dernier ; Jef saisit son contenu dans une instance locale séparée (`app_contenu`) pendant que les agents développent, puis le transfère une fois en production ; Ember s'ajoute à la supervision comme outil de diagnostic. Trois écarts sont ajoutés à `upstream-deltas.md` (AD-19, AD-21, vitrine), à reporter par une branche `docs/architecture-…`.

- [x] **6. Sprint planning** (`bmad-sprint-planning`) — terminé le 2026-11-29.
  La porte de readiness donne **PASS** : chaque FR est couverte, les dépendances entre stories vont toutes vers l'arrière, et les décisions encore ouvertes (spike de la story 2.1, hébergeur et services en 6.1, questions du lancement en 6.8) sont consignées dans des stories. Le suivi est dans `_bmad-output/implementation-artifacts/sprint-status.yaml` : 6 epics, 50 stories, toutes en `backlog`, et une rétrospective facultative par epic. Les écarts de `upstream-deltas.md` restent à reporter en amont ; ils ne bloquent pas le build, car `epics.md` fait primer l'architecture.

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
