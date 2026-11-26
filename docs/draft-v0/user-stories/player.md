# User Stories — Player

> Persona : **Visiteur anonyme** — souhaite écouter les morceaux associés aux instruments sans quitter la plateforme.

---

## PLY-01 — Lancer la lecture d'un morceau

**En tant que** visiteur,  
**je veux** cliquer sur "Écouter" depuis une fiche instrument ou morceau,  
**afin d'** entendre le morceau sans quitter la page.

**Critères d'acceptance :**
- [ ] Le player apparaît en bas de l'écran (barre persistante, style Spotify)
- [ ] Il affiche : pochette du morceau, titre, artiste, boutons Play/Pause, barre de progression
- [ ] La lecture démarre sur YouTube en mode intégré (via `audioUrl` + `seekTo`)
- [ ] Si un morceau est déjà en lecture, il est remplacé par le nouveau

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/7

---

## PLY-02 — Contrôler la lecture (Play / Pause)

**En tant que** visiteur,  
**je veux** mettre en pause et reprendre la lecture,  
**afin de** contrôler mon expérience d'écoute.

**Critères d'acceptance :**
- [ ] Bouton Play/Pause fonctionnel dans la barre player
- [ ] L'état du bouton reflète l'état de lecture (icône play ↔ pause)
- [ ] La barre de progression se met à jour en temps réel

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/8

---

## PLY-03 — Continuer la lecture en naviguant

**En tant que** visiteur,  
**je veux** que la musique continue de jouer quand je navigue entre les pages,  
**afin de** ne pas interrompre mon écoute pendant ma découverte du catalogue.

**Critères d'acceptance :**
- [ ] La barre player reste visible et active lors de la navigation entre `/`, `/instruments/:id`, `/pieces`, `/pieces/:id`
- [ ] La lecture n'est pas interrompue lors d'un changement de route
- [ ] Le player est géré par un contexte React global (`PlayerContext`)

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/9

---

## PLY-04 — Voir la position de départ du morceau (seekTo)

**En tant que** visiteur,  
**je veux** que la lecture démarre au bon moment dans la vidéo YouTube,  
**afin d'** entendre directement la partie pertinente du morceau (ex. le solo de guitare).

**Critères d'acceptance :**
- [ ] La lecture YouTube démarre à la position définie par `seekTo` (en secondes)
- [ ] Si `seekTo` est `null` ou `0`, la lecture démarre depuis le début

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/10

---

## PLY-05 — Identifier l'instrument associé au morceau en cours

**En tant que** visiteur,  
**je veux** voir quel(s) instrument(s) iconique(s) sont liés au morceau en cours de lecture,  
**afin de** comprendre immédiatement le lien entre la musique et l'instrument et être invité à explorer la fiche.

**Critères d'acceptance :**
- [ ] La barre player affiche le ou les instruments associés au morceau (photo miniature + nom)
- [ ] Cliquer sur un instrument navigue vers sa fiche `/instruments/:id` sans interrompre la lecture
- [ ] Si plusieurs instruments sont liés, ils sont tous affichés (ex. liste horizontale scrollable)
- [ ] Si aucun instrument n'est associé, la zone est masquée

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/11

---

## PLY-06 — Fermer le player

**En tant que** visiteur,  
**je veux** pouvoir fermer le player,  
**afin de** stopper la lecture et libérer l'espace visuel.

**Critères d'acceptance :**
- [ ] Un bouton ✕ est présent dans la barre player
- [ ] Cliquer dessus stoppe la lecture et masque la barre
- [ ] La fermeture réinitialise l'état du `PlayerContext`

**Lien GitHub Issue :** https://github.com/jeanfrancois-morin/jimi-and-the-wolf-agentic/issues/12
