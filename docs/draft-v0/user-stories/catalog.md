# User Stories — Catalog

> Persona : **Visiteur anonyme** — passionné de musique ou curieux souhaitant découvrir des instruments iconiques et les morceaux qui leur sont associés.

---

## CAT-01 — Parcourir la liste des instruments

**En tant que** visiteur,  
**je veux** voir la liste de tous les instruments disponibles,  
**afin de** découvrir la collection et choisir un instrument qui m'intéresse.

**Critères d'acceptance :**
- [ ] La liste est accessible depuis `/instruments` (la racine `/` redirige vers `/instruments`)
- [ ] Chaque instrument affiche : photo, nom, marque, modèle, année, type
- [ ] Un état de chargement (skeleton) est affiché pendant le fetch API
- [ ] Un message d'erreur est affiché si l'API est indisponible

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/1

---

## CAT-02 — Filtrer les instruments par type

**En tant que** visiteur,  
**je veux** filtrer les instruments par type (guitare électrique, acoustique, etc.),  
**afin de** trouver rapidement les instruments qui correspondent à mes goûts.

**Critères d'acceptance :**
- [ ] Un sélecteur de filtre est visible sur la page liste
- [ ] Les types disponibles correspondent aux valeurs de l'enum `InstrumentType` : `electric_guitar`, `acoustic_guitar`, `electric_bass`, `drum_kit`, `keyboard`, `other`
- [ ] Le filtre est appliqué côté client (pas de nouvel appel API)
- [ ] Un bouton "Tous" réinitialise le filtre
- [ ] L'URL reflète le filtre actif (ex. `/?type=electric_guitar`) pour pouvoir partager un lien

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/2

---

## CAT-03 — Consulter la fiche détaillée d'un instrument

**En tant que** visiteur,  
**je veux** cliquer sur un instrument pour voir sa fiche complète,  
**afin de** lire son histoire, ses caractéristiques et découvrir les morceaux associés.

**Critères d'acceptance :**
- [ ] La fiche est accessible à l'URL `/instruments/:id`
- [ ] Affiche : photo haute résolution, nom complet, marque, modèle, année, type, artiste associé, description complète (markdown rendu en HTML)
- [ ] La section "Morceaux associés" liste les morceaux liés avec leur pochette, titre et artiste
- [ ] Un bouton "Écouter" est présent sur chaque morceau associé (déclenche le player)
- [ ] Bouton retour vers la liste

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/3

---

## CAT-04 — Parcourir la liste des morceaux

**En tant que** visiteur,  
**je veux** voir la liste de tous les morceaux disponibles,  
**afin de** découvrir des morceaux célèbres et les instruments qui les ont rendus iconiques.

**Critères d'acceptance :**
- [ ] La liste est accessible depuis `/pieces` ou via un onglet navigation
- [ ] Chaque morceau affiche : pochette, titre, artiste, genre
- [ ] Un état de chargement est affiché pendant le fetch
- [ ] Un message d'erreur est affiché si l'API est indisponible

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/4

---

## CAT-05 — Filtrer les morceaux par genre

**En tant que** visiteur,  
**je veux** filtrer les morceaux par genre musical,  
**afin de** trouver des morceaux correspondant à mes goûts.

**Critères d'acceptance :**
- [ ] Un sélecteur de filtre est visible sur la page liste des morceaux
- [ ] Les genres disponibles correspondent aux valeurs de l'enum `Genre` : `rock`, `blues`, `jazz`, `pop`, `classical`, `country`, `folk`, `other`
- [ ] Le filtre est appliqué côté client
- [ ] Un bouton "Tous" réinitialise le filtre

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/5

---

## CAT-06 — Consulter la fiche détaillée d'un morceau

**En tant que** visiteur,  
**je veux** cliquer sur un morceau pour voir sa fiche complète,  
**afin de** découvrir l'histoire du morceau, l'instrument utilisé et pouvoir l'écouter.

**Critères d'acceptance :**
- [ ] La fiche est accessible à l'URL `/pieces/:id`
- [ ] Affiche : pochette, titre, artiste, genre, année (si disponible), instruments associés
- [ ] Un bouton "Écouter" déclenche le player avec le `audioUrl` et le `seekTo` corrects
- [ ] La section "Instruments associés" liste les instruments avec leur photo et nom
- [ ] Bouton retour vers la liste

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/6
