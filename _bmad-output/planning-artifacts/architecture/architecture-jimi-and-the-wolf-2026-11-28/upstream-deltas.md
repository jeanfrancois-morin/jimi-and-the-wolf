---
title: "Écarts à reporter en amont : architecture Jimi and the Wolf"
created: 2026-11-28
updated: 2026-11-29
companion-of: ARCHITECTURE-SPINE.md
---

# Écarts à reporter en amont

La spine d'architecture contredit ou précise sur quelques points le PRD et l'UX, qui sont déjà figés. Ce run ne modifie pas ces artefacts. Chaque écart est à reporter par une branche `docs/<artefact>-<motif>` et une PR (voir AGENTS.md, « Révision d'un artefact déjà figé »).

## PRD (`prds/prd-jimi-and-the-wolf-2026-11-27/`)

| Où | Écart | Décision |
| --- | --- | --- |
| FR-14, addendum (Pour l'UX, PLY-05) | « le ou les modèles » de l'apparition devient **un** modèle. La liste horizontale de modèles disparaît. | AD-5 |
| Glossaire, FR-21, addendum (modèle de domaine) | Interprète et musicien deviennent deux **rôles** d'une même entité Artiste. Le back-office gère des artistes. | AD-4 |
| FR-8 | La visibilité est en cascade : une apparition publiée reste invisible tant que son modèle, ou la marque de ce modèle, est en brouillon. | AD-9 |
| FR-11 | Une apparition qui a été visible et ne l'est plus répond en 410. Le comportement visible ne change pas. | AD-10 |
| NFR-7 | « La seule saisie publique » devient « la seule saisie de texte libre ». Le signal d'échec du lecteur et la collecte d'Umami sont deux saisies sans texte. | AD-17 |
| FR-16 | En v1, l'image des aperçus de lien est un visuel par défaut, jusqu'à ce que la question ouverte 2 soit tranchée. | AD-18 |

## EXPERIENCE.md (`ux-designs/ux-jimi-and-the-wolf-2026-11-27/`)

| Où | Écart | Décision |
| --- | --- | --- |
| Le lecteur | Un seul modèle est affiché. Les tailles de la fenêtre vidéo sont fixées. | AD-5, AD-12 |
| Open Items | L'item 1 est fermé par AD-12. L'item 2 l'est par AD-1 et AD-11, sous réserve du spike. L'item 3 l'est par AD-6 : EasyAdmin reprend les jetons de DESIGN.md mais garde sa propre mise en page (écart de charte accepté). L'item 4 l'est par AD-4. | — |
| IA du back-office | Une liste unique « Artistes », avec un filtre par rôle, remplace les listes « Interprètes » et « Musiciens ». | AD-4 |
| State Patterns (Chargement) | La barre de progression de Turbo remplace les squelettes de chargement. | AD-1 |
| Modale « Apporter une précision » | La modale ne recouvre jamais le lecteur : son voile s'arrête au bord du lecteur. | AD-12 |

## DESIGN.md

| Où | Écart | Décision |
| --- | --- | --- |
| `player-bar`, `player-mobile` | Un seul modèle. La fenêtre fait 356 × 200 px sur ordinateur (barre d'environ 232 px de haut), 200 × 200 px dans la vignette mobile. | AD-5, AD-12 |
| `scrim` (superpositions) | Le voile n'atteint pas le lecteur. | AD-12 |
| `skeleton` | Il n'est plus utilisé pour les transitions entre pages. | AD-1 |

## Spine d'architecture et vitrine (`ARCHITECTURE-SPINE.md`, `vitrine.html`)

Ces écarts viennent du découpage en epics et stories (`epics.md`, 2026-11-29). Ils précisent la spine sans contredire ses décisions.

| Où | Écart | Story |
| --- | --- | --- |
| AD-19 (poste local) | L'auteur saisit son contenu réel dans une instance de contenu séparée : un dossier à lui qui suit `main`, son propre projet Compose (nom, ports, conteneurs, volumes `external`), la base `app_contenu` distincte de `app_dev` (démonstration, par défaut) et `app_test`. Un garde-fou refuse les fixtures hors des bases `_dev` et `_test`, les images sont rangées par base, la mise à jour sauvegarde avant de migrer, et `AGENTS.md` interdit aux agents de toucher à cette instance. | 1.2, 1.13 |
| AD-19 (mise en ligne) | Le contenu local est transféré une seule fois en production par un script SSH (`ops/transfer-content.sh`), qui refuse d'écraser une production qui a déjà du contenu. Ensuite, la production est la référence. Le sens inverse (production vers local, par la restauration restic) est une piste après la v1. | 6.8 |
| AD-21 (supervision) | Ember (FrankenPHP) s'ajoute comme outil de diagnostic ponctuel par SSH (`docker compose exec app ember`, commande à vérifier), sans port exposé. Il ne remplace ni la sonde ni les heartbeats. | 6.7 |
| `vitrine.html` | Mentionner cette configuration : l'auteur saisit son contenu pendant que le projet évolue, sans interférence avec le travail des agents. | — |
