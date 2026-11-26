# ADR 004 — Architecture des composants frontend

**Statut :** Accepté  
**Date :** 2026-05-12  
**Contexte :** CAT-01 (liste des instruments)

---

## Contexte

Au démarrage du frontend, nous avons envisagé deux approches pour organiser les composants React :

1. **Atomic Design** (Brad Frost) — dossiers `atoms/`, `molecules/`, `organisms/`, `templates/`, `pages/`
2. **Domain-aligned** — dossiers calqués sur les bounded contexts du backend DDD

## Problème

L'Atomic Design classe les composants par **taille/complexité** (atome, molécule, organisme). Cette taxonomie biologique est difficile à communiquer dans un contexte professionnel et ne reflète pas la structure métier du projet. Elle crée aussi des ambiguïtés : un `InstrumentCard` est-il une molécule ou un organisme ?

## Décision

Adoption d'une **architecture domain-alignée** cohérente avec le DDD du backend :

```
assets/
  components/
    ui/            ← primitives génériques réutilisables (Badge, Image, Button…)
    catalog/       ← composants du domaine Catalog (InstrumentCard, InstrumentList…)
    player/        ← composants du domaine Player (à créer lors de PLY-01)
    pages/         ← composants de route (InstrumentsPage, InstrumentDetailPage…)
  api/             ← hooks TanStack Query par ressource (instruments.ts, pieces.ts…)
  types/           ← types TypeScript miroir des shapes API (instrument.ts, musicPiece.ts…)
  lib/             ← utilitaires partagés (uploadPaths.ts…)
```

## Conséquences

- ✅ La structure frontend reflète directement les bounded contexts du backend
- ✅ Facile à naviguer : on cherche par domaine métier, pas par taille
- ✅ Extensible : ajouter un domaine = créer un nouveau dossier `components/<domaine>/`
- ⚠️ Les composants purement génériques (boutons, inputs, badges) restent dans `ui/` — ne pas les "domainifier" prématurément
- ℹ️ Les noms Atomic Design (`atoms`, `molecules`, `organisms`) **ne sont plus utilisés** dans ce projet
