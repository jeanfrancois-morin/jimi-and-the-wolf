# Glossaire produit

Les acronymes du parcours BMAD et du projet Jimi and the Wolf, dans l'ordre où ils apparaissent. Ce glossaire se complète au fil des étapes.

## La chaîne de traçabilité

Les **UJ** font émerger les **FR** et les **NFR**. Les FR sont découpées en **epics** puis en **US**, chacune avec ses **AC**. Chaque US est livrée dans une **PR**, puis vérifiée par des tests **E2E** qui rejouent les UJ. Après le lancement, les **SM** mesurent la réussite.

## Planification (brief, PRD, UX)

| Acronyme | Anglais | Français | Rôle |
|---|---|---|---|
| **PRD** | Product Requirements Document | Document d'exigences produit | Ce que le produit doit faire, et pourquoi |
| **UJ** | User Journey | Parcours utilisateur | Récit de bout en bout avec un personnage, qui fait émerger les besoins |
| **FR** | Functional Requirement | Exigence fonctionnelle | Ce que le site *fait*, de façon testable (FR-1, FR-2…) |
| **NFR** | Non-Functional Requirement | Exigence non fonctionnelle | La qualité attendue de l'ensemble : performance, accessibilité, sécurité… |
| **SM** | Success Metric | Critère de réussite | Signal observable qui dit si la v1 a atteint son but |
| **SM-C** | Counter-metric | Contre-métrique | Garde-fou : on n'atteint pas un SM au détriment d'autre chose |
| **MVP** | Minimum Viable Product | Produit minimum viable | La plus petite version qui apporte déjà de la valeur |
| **JTBD** | Jobs To Be Done | Tâches à accomplir | Approche centrée sur le « travail » que l'utilisateur confie au produit |
| **PRFAQ** | Press Release + FAQ | Communiqué de presse et FAQ | Méthode Amazon *Working Backwards* : on écrit l'annonce avant de construire |
| **UX** | User Experience | Expérience utilisateur | Comportement et parcours de l'interface |
| **UI** | User Interface | Interface utilisateur | L'aspect visuel, les écrans |

## Architecture et découpage

| Acronyme | Anglais | Français | Rôle |
|---|---|---|---|
| **ADR** | Architecture Decision Record | Fiche de décision d'architecture | Une décision technique, son contexte et ses alternatives |
| **DDD** | Domain-Driven Design | Conception pilotée par le domaine | Le code reflète le vocabulaire métier (modèle, apparition…) |
| **US** | User Story | Récit utilisateur | « En tant que… je veux… afin de… » : une tranche livrable |
| **AC** | Acceptance Criteria | Critères d'acceptation | Les conditions vérifiables pour qu'une story soit terminée |
| **DoD** | Definition of Done | Définition de « terminé » | Critères communs à toutes les stories : tests, revue, Lighthouse… |
| **SM** *(agile)* | Scrum Master | Scrum Master | Rôle agile. À ne pas confondre avec *Success Metric* dans le PRD |
| **PM** | Product Manager | Chef de produit | Le rôle qui porte le PRD (agent BMAD « John ») |
| **PO** | Product Owner | Responsable produit | Rôle Scrum qui priorise le backlog |

## Implémentation et qualité

| Acronyme | Anglais | Français | Rôle |
|---|---|---|---|
| **PR** | Pull Request | Demande de fusion | Une PR par story vers `main` (voir `AGENTS.md`) |
| **CI/CD** | Continuous Integration / Delivery | Intégration et déploiement continus | Tests automatiques, puis déploiement (GitHub Actions) |
| **E2E** | End-to-End (tests) | Tests de bout en bout | Simulent un parcours réel, typiquement un UJ |
| **QA** | Quality Assurance | Assurance qualité | Vérification de la qualité, dont les tests E2E |
| **Retro** | Retrospective | Rétrospective | Le bilan en fin d'epic |

## Contraintes propres au projet

| Acronyme | Signification | Dans le PRD |
|---|---|---|
| **SEO** | Search Engine Optimization : le référencement | NFR-1 |
| **SSR** | Server-Side Rendering : le rendu côté serveur | Conséquence probable de NFR-1, à trancher en architecture |
| **SPA** | Single Page Application : une application web en une seule page | Le modèle React de la v0, en tension avec le SSR |
| **RGAA** | Référentiel général d'amélioration de l'accessibilité | NFR-2 |
| **WCAG** | Web Content Accessibility Guidelines | NFR-2 ; le RGAA 4.1 équivaut à peu près au niveau AA |
| **A11Y** | *Accessibility* (« a », 11 lettres, « y ») | Règle A11Y-01 |
| **RGPD** | Règlement général sur la protection des données | NFR-8 |
| **MIT** | Licence open source permissive, issue du Massachusetts Institute of Technology | NFR-6 |
