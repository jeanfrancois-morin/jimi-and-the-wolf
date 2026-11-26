# Ébauche v0 — matière première

Copie des documents de la première ébauche du projet (approche spec-driven), issue de `../Jimi-and-the-wolf-agentic/docs/`.

Ces documents servent **d'inspiration** pour redémarrer le projet avec BMAD. Ils ne font pas foi : le brief, le PRD et l'architecture produits dans `_bmad-output/` les remplacent.

| Dossier | Contenu |
|---------|---------|
| [specs/](specs/) | Vision, stack, MVP, architecture, roadmap ; règles d'accessibilité |
| [user-stories/](user-stories/) | CAT-01..06 (catalogue), PLY-01..06 (lecteur) |
| [adr/](adr/) | ADR 001–004 (DDD, VichUploader, API Platform, composants front) |

Points ouverts relevés à la reprise :
- La vision prévoit contributions communautaires, SSO et historique par utilisateur, absents des user stories (toutes en visiteur anonyme).
- Source audio via YouTube intégré (`audioUrl` + `seekTo`) : à valider (droits, expérience).
- Contraintes performance / open source seulement esquissées.
- Incohérence de route : CAT-01 sur `/instruments`, CAT-02 filtre via `/?type=…`.
