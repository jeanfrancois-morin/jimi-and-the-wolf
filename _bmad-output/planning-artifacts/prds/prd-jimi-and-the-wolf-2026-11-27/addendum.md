---
title: "Addendum au PRD : Jimi and the Wolf"
status: final
created: 2026-11-27
updated: 2026-11-27
---

# Addendum au PRD : Jimi and the Wolf

Ce que le [PRD](prd.md) ne porte pas, classé par lecteur :

- **Pour l'architecture** : l'esquisse du modèle de domaine et les points d'attention.
- **Pour l'UX** : les points d'interface hérités de la v0.
- **Pour les epics et stories** : les écarts avec la v0.
- **Pour l'auteur** : les idées pour la v2.
- **Pour tous** : la synthèse de la recherche concurrentielle.

Les identifiants CAT-xx et PLY-xx renvoient aux stories de la v0, dans `docs/draft-v0/user-stories/`. Le détail des écarts est dans [reconcile-v0.md](reconcile-v0.md).

## Pour l'architecture

### Modèle de domaine

Ces entités découlent du glossaire du PRD (§3). Elles sont à confirmer en architecture. Principe : un morceau est identifié indépendamment de toute vidéo YouTube, puisque la vidéo n'est qu'un moyen d'écouter une apparition.

| Entité | Attributs | Relations | Statut propre |
| --- | --- | --- | --- |
| Marque | présentation, images | 1 — n Modèle | brouillon ou publiée |
| Type d'instrument | libellé | 1 — n Modèle | non |
| Modèle | article, période de production, images, vedette | n — 1 Marque, n — 1 Type d'instrument, 1 — n Apparition | brouillon ou publié |
| Interprète | nom | 1 — n Morceau | non : visible dès une apparition publiée (FR-8) |
| Morceau | titre, année, album, vedette | n — 1 Interprète, 1 — n Apparition | non : visible dès une apparition publiée |
| Musicien | nom | 1 — n Apparition | non : visible dès une apparition publiée |
| Apparition | anecdote, version, enregistrement (facultatif) | n — 1 Modèle, n — 1 Morceau, n — 1 Musicien, 0..1 Vidéo, 0..n Source | brouillon ou publiée |
| Vidéo | identifiant YouTube, timecode, état de disponibilité, date de dernière vérification | 1 — 1 Apparition | non |
| Source | référence (lien, interview, documentaire, biographie) | n — 1 Apparition | non |
| Signalement (FR-28) | message, adresse mail facultative, date | n — 1 Apparition | non : durée de conservation à fixer (RGPD) |

**À trancher en architecture :**

- **Lien entre interprète et musicien.** Un musicien peut appartenir à plusieurs interprètes. Faut-il une relation explicite, ou la déduire des apparitions ?
- **L'artiste solo**, à la fois interprète et musicien. Faut-il une entité commune « personne ou groupe » avec deux rôles, ou deux entités liées ? Jef note que la distinction entre interprète et musicien ajoute des entités, dans le système comme en base, alors que la v0 n'avait qu'un « Artist ».

### Points d'attention

- **Conditions d'utilisation de l'API YouTube.** Vérifier la taille minimale du lecteur intégré et l'interdiction de séparer l'audio de la vidéo. Ces règles contraignent le lecteur persistant (FR-14).
- **Vidéo bloquée dans la région d'un visiteur.** La vérification côté serveur (FR-17) ne détecte pas ce blocage. Un échec côté lecteur ne doit donc pas marquer la vidéo indisponible pour tout le monde sans vérification côté serveur.
- **Redirections définitives des URL modifiées** (NFR-5) : il faut garder l'historique des anciennes URL.
- **Archivage des sources citées**, une piste issue de la recherche concurrentielle.

## Pour l'UX

Points d'interface relevés en confrontant le PRD à la v0 :

- **Esthétique** : celle d'une plateforme de streaming comme Spotify, Deezer ou Qobuz. Couleurs sombres, accents vifs pour les éléments interactifs.
- **États de chargement** des listes et des pages (squelette de chargement, ou skeleton, dans CAT-01).
- **Lecteur** : une fenêtre vidéo visible (FR-14) et un visuel neutre à la place des pochettes. Quand une apparition compte plusieurs modèles, ils s'affichent en liste horizontale (PLY-05). S'il n'y en a aucun, la zone des modèles est masquée.
- **Retour à la liste** depuis une fiche (CAT-03, CAT-06).
- **Forme de l'accès direct à une apparition** : c'est la question ouverte 1 du PRD (§10).

## Pour les epics et stories : écarts avec la v0

- CAT-05 (filtre des morceaux par genre) est retiré de la v1.
- Les stories CAT et PLY de la v0 restent une base. Il faut les compléter pour les marques, les interprètes, les musiciens, les apparitions, le partage, le back-office et les vidéos indisponibles.

## Pour l'auteur : idées pour la v2

- **Affiliation** : un lien pour acheter l'instrument. Cette idée entre en tension avec le projet : le brief le pose comme non commercial, et la recherche y voit un atout distinctif. Le passage au commercial alourdirait aussi la question des droits des images, que le caractère non commercial ne règle déjà pas.
- **Appel à précisions** : voir le PRD, §7.2.

## Recherche concurrentielle

Le rapport complet est dans [research-competitive.md](research-competitive.md). En résumé :

- Aucun site étudié ne réunit l'apparition, la source et l'écoute au timecode.
- Le détail au niveau du passage existe déjà, mais en prose : Gilmourish, Killer Guitar Rigs.
- L'écoute d'un passage au timecode via YouTube existe déjà pour les samples : c'est WhoSampled, racheté par Spotify en novembre 2025.
- Tous les sites comparables consacrés au matériel vivent de l'affiliation ou du sponsoring.
- Limites de l'étude : Reddit et WhoSampled n'ont pas pu être consultés directement (erreur 403).

Piste de la recherche non retenue pour la v1 : une source typée (primaire, secondaire, déduction) avec un niveau de certitude. La v1 se limite à distinguer les apparitions sourcées des apparitions non sourcées.
