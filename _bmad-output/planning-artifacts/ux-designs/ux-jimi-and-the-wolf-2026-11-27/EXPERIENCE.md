---
title: "EXPERIENCE — Jimi and the Wolf"
status: final
updated: 2026-11-28
design: ./DESIGN.md
sources:
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/prd.md
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/addendum.md
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/research-competitive.md
  - ../../briefs/brief-jimi-and-the-wolf-2026-11-26/brief.md
---

# EXPERIENCE — Jimi and the Wolf

Ce document décrit le comportement du site : son organisation, ses états, ses interactions et ses parcours. L'apparence est dans [DESIGN.md](DESIGN.md), dont les jetons sont cités sous la forme `{chemin.du.jeton}`. Les termes du domaine (modèle, apparition, passage, timecode…) sont ceux du glossaire du PRD (§3). En cas de conflit avec une maquette, ce document l'emporte.

## Foundation

- **Surfaces** : un site web responsive, avec deux cibles de même priorité, l'ordinateur et le téléphone. Il n'y a pas d'application native.
- **Système d'interface** : aucun n'est imposé. Les composants sont propres au projet et suivent DESIGN.md. Le choix technique (framework, rendu côté serveur pour NFR-1) revient à l'architecture.
- **Thème** : uniquement clair (voir DESIGN.md, Brand & Style).
- **Langue** : le français seul (NFR-10).
- **Back-office** : il fait partie de cette spécification, pour son parcours comme pour son apparence. Il reprend la charte du site public. Si l'outil retenu en architecture (EasyAdmin, Sulu ou React Admin) ne permet pas cette charte, l'écart est à arbitrer à ce moment-là.

## Information Architecture

### Site public

| Surface | On y arrive par | Rôle |
|---|---|---|
| Accueil | Logo, URL racine, publication sur un réseau social | Présenter le projet, les modèles en vedette (carrousel), les morceaux en vedette et les marques (FR-7) |
| Liste des modèles | Navigation « Instruments » | Toutes les fiches modèles en grille, filtrables par type d'instrument (FR-6) |
| Liste des marques | Navigation « Marques » | Toutes les marques publiées |
| Liste des morceaux | Navigation « Morceaux » | Les morceaux qui ont au moins une apparition publiée (FR-8) |
| Liste des interprètes | Navigation « Artistes » | Idem, pour les interprètes |
| Liste des musiciens | Navigation « Musiciens » | Idem, pour les musiciens |
| Page modèle (« instrument ») | Liste, carte, lecteur, tracklist | Article du modèle, puis tracklist de ses apparitions (FR-1) |
| Page marque | Liste, page modèle | Présentation de la marque et grille de ses modèles (FR-2) |
| Page morceau | Liste, tracklist, lecteur | Les anecdotes et les modèles d'abord, puis l'interprète, l'année et l'album (FR-3) |
| Page interprète | Liste, page morceau, lecteur | Ses morceaux, ses musiciens, et les modèles déduits (FR-4) |
| Page musicien | Liste, tracklist, moteur de recherche | Ses apparitions en tracklist, et les modèles qu'il joue (FR-5) |
| **Page apparition** | Lien partagé, chevron d'une ligne de tracklist | L'accès direct à une apparition (FR-11), décrit ci-dessous |
| Apparition retirée | Lien vers une apparition dépubliée ou supprimée | « Cette apparition n'est plus disponible », avec des liens vers le modèle et le morceau s'ils restent visibles (FR-11) |
| Introuvable | URL inconnue | Retour à l'accueil et aux listes (NFR-9) |
| Erreur temporaire | Indisponibilité du site | Message explicite, jamais de page blanche (NFR-9) |
| Apporter une précision | Lien discret sous les sources de la page apparition | Modale de signalement (FR-28) |
| Lecteur | Toute action d'écoute | Persistant, par-dessus toutes les pages (FR-14) |

**Question ouverte 1 du PRD, tranchée.** Le lien d'une apparition mène à une **page propre**. Elle montre, dans cet ordre :
1. le surtitre « Apparition », le modèle et sa photo, le titre du morceau, l'interprète et le musicien ;
2. le bouton d'écoute (ou le visuel de remplacement, FR-19), avec le timecode affiché (« à partir de 3:12 ») ;
3. la version, puis l'enregistrement s'il est renseigné ;
4. l'anecdote, avec ses appels de note ;
5. les sources numérotées, ou la mention de FR-10 ;
6. l'action « Partager », mise en avant à côté du bouton d'écoute ; le lien discret « Apporter une précision » se trouve sous les sources ;
7. un encart « Voir aussi », avec des liens vers le modèle, le morceau, l'interprète et le musicien.

→ Références visuelles : [key-apparition-desktop](mockups/key-apparition-desktop.html), [key-apparition-mobile](mockups/key-apparition-mobile.html), [key-accueil](mockups/key-accueil.html), [key-liste-instruments](mockups/key-liste-instruments.html), [key-musicien](mockups/key-musicien.html) et [key-artiste](mockups/key-artiste.html). Ce document l'emporte en cas de conflit.

**Pages musicien et artiste.** La page musicien porte une ligne « Joue pour », qui renvoie vers les artistes (groupes ou solo) qui signent ses morceaux, déduits de ses apparitions. Viennent ensuite la tracklist de ses apparitions, puis la grille « Instruments joués ». La page artiste montre la tracklist « Apparitions dans ses morceaux », avec une colonne « Musicien » à la place de la colonne « Artiste », puis les musiciens en cartes typographiques, puis la grille « Instruments entendus », déduits des apparitions (FR-4).

Toutes les pages publiques partagent un pied de page : à propos du projet, code source, vie privée, crédits photos.

**Navigation.**
- **Ordinateur** : une barre horizontale en haut, avec le logo (qui ramène à l'accueil) et les cinq entrées, Instruments, Marques, Morceaux, Artistes et Musiciens.
- **Mobile** : un en-tête réduit au logo, et une barre d'onglets fixe en bas, avec les cinq mêmes entrées. Le lecteur flottant se place juste au-dessus des onglets.
- **Retour à la liste** (CAT-03, CAT-06) : chaque page de détail porte, au-dessus du titre, un lien vers sa liste (« ← Instruments »). Si le visiteur venait d'une liste filtrée, ce lien la rouvre avec le même filtre.
- **Recherche dans le site** : exclue de la v1 (PRD §7.2).

Les modales ne s'empilent jamais : une seule à la fois.

### Back-office

| Surface | On y arrive par | Rôle |
|---|---|---|
| Connexion | URL du back-office | Accès réservé à l'auteur (FR-20) |
| Tableau de bord | Après connexion | Alertes de vidéos indisponibles (FR-18), signalements non lus (FR-28), chiffres d'audience clés (FR-29), raccourcis de création |
| Listes par entité | Menu latéral | Modèles, marques, morceaux, interprètes, musiciens, apparitions : recherche, statut, actions |
| Fiche modèle | Liste des modèles | L'article, les images avec leur crédit et leur licence, la mise en vedette, et la liste de ses apparitions avec un bouton « Ajouter une apparition » |
| Formulaire d'apparition | Fiche modèle, liste des apparitions, alerte vidéo | Le morceau, l'interprète et le musicien (avec création à la volée), la version, l'enregistrement, l'anecdote, le lien YouTube et le timecode, les sources, le statut |
| Prévisualisation | Bouton « Prévisualiser » | La page publique telle que les visiteurs la verront, avec un bandeau « Prévisualisation — brouillon » (FR-24) |
| Signalements | Tableau de bord, menu | La liste des signalements, chacun avec un lien vers l'apparition concernée |

## Voice and Tone

C'est la voix de l'interface. La voix éditoriale est dans DESIGN.md (Brand & Style) et dans la ligne éditoriale du PRD.

- **Le site vouvoie le visiteur**, ou emploie des formes impersonnelles pour les libellés de boutons.
- Les phrases sont courtes et complètes, sans point d'exclamation ni emoji.
- Le vocabulaire est celui du glossaire du PRD, avec deux libellés propres à l'interface : « instrument » pour le modèle, et « artiste » pour l'interprète (le groupe ou l'artiste solo qui signe le morceau, par exemple Pink Floyd). « Musicien » désigne toujours la personne qui tient l'instrument dans l'apparition, par exemple David Gilmour. Pour un artiste solo, les deux pages existent et se renvoient l'une à l'autre.

| À dire | À éviter |
|---|---|
| « Écouter le passage » | « Play ! 🎸 » |
| « À partir de 3:12 » | « Timecode : 192 s » |
| « Attribution de l'auteur, d'après son expérience de musicien. » | « Non sourcée », « Info non vérifiée !! » |
| « Lien copié » | « Le lien a été copié dans le presse-papiers avec succès » |
| « Contenu non disponible, une mise à jour est en cours » (FR-19) | « Erreur YouTube 150 » |
| « Écoute bientôt disponible » (FR-19) | « Pas de vidéo » |
| « Aucune apparition pour l'instant » (FR-8) | « Liste vide » |
| « Apportez une correction ou une précision. Votre adresse mail est facultative. » | « Contactez-nous » |
| « Merci. Votre précision a bien été envoyée. » | « Formulaire soumis » |
| « Cette apparition n'est plus disponible » (FR-11) | « 404 » |

Dans le back-office, la voix est la même, mais elle s'adresse à l'auteur : « Vidéo indisponible depuis le 12 mars : *Another Brick in the Wall pt. 2* — Gibson Les Paul. Remplacer le lien. »

## Component Patterns

C'est le comportement de chaque composant. Leur apparence est dans DESIGN.md (Components).

| Composant | Où | Règles de comportement |
|---|---|---|
| `header` | Ordinateur, toutes les pages | Il reste fixe en haut. L'entrée active reflète la section de la page courante (une page modèle active « Instruments »). |
| `tab-bar` | Mobile, toutes les pages | Elle reste fixe en bas. Toucher l'onglet actif ramène en haut de sa liste. |
| `button-listen` | Tracklist, page apparition | Il lance l'écoute de cette apparition au timecode (FR-12) et remplace l'écoute en cours. Sur l'apparition en cours, il devient pause/reprise. Il est absent si l'écoute est impossible : `unavailable-visual` prend sa place sur la page apparition, et un libellé « Écoute bientôt disponible » ou « Contenu non disponible » sur la ligne de tracklist. |
| `tracklist-row` | Pages modèle, morceau, interprète, musicien | Le bouton d'écoute joue sans quitter la page. Le titre et le chevron ouvrent la page apparition. Les noms (morceau, artiste, musicien, modèle) sont des liens distincts. La ligne en cours de lecture est signalée par l'indicateur « en cours ». Pas de colonne Sources : qu'une apparition soit sourcée ou non ne se lit que sur sa page, pour qu'une page de musicien rare ne ressemble pas à un brouillon. |
| `card-model` | Accueil, listes, page marque | Toute la carte est un seul lien vers la page modèle. Aucune action d'écoute sur la carte. |
| `card-typographic` | Listes des morceaux, interprètes et musiciens ; rangée « Morceaux en vedette » | Toute la carte est un seul lien. L'aplat est déterminé par l'identifiant du contenu : il est stable d'une visite à l'autre. |
| Carrousel des modèles en vedette | Accueil | Il défile **uniquement à la main**, avec les flèches, le balayage ou le clavier. Il ne défile jamais tout seul. Il montre de 5 à 10 modèles, avec la présentation du projet à côté (au-dessus sur mobile). Le bouton principal de la présentation ouvre le modèle affiché, et des points indiquent la position. |
| Encart « Voir aussi » | Page apparition | Une ligne par entité liée (modèle avec sa photo, puis morceau, interprète et musicien en cartes typographiques réduites). Chaque ligne est un lien unique. |
| Filtre par type d'instrument | Liste des modèles | Des puces à choix unique : « Tous », « Guitare électrique », « Guitare acoustique », « Basse », « Batterie », « Clavier », « Autre ». Le filtre actif est écrit dans l'URL (FR-6). « Tous » réinitialise en une action. Un compteur sous le titre reprend le filtre (« 5 basses »). Sur mobile, la rangée de puces défile horizontalement : « Tous » reste en premier, et la puce active vient juste après. |
| `footnote-ref` | Anecdote de la page apparition | Il fait défiler la page jusqu'à la source correspondante et lui donne le focus. Chaque source porte un lien « ↑ » qui ramène à l'appel de note. |
| `player-bar` (ordinateur) | Toutes les pages, dès la première écoute | Voir « Le lecteur » ci-dessous. |
| `player-mobile` | Toutes les pages, dès la première écoute | Voir « Le lecteur » ci-dessous. |
| Bouton « Partager » | Page apparition, ligne en cours du lecteur | Sur mobile, il ouvre la feuille de partage native du système. Sur ordinateur, ou si le partage natif est absent, il copie le lien et affiche le toast « Lien copié ». Le lien porte le marqueur non personnel de FR-29. |
| `modal` « Apporter une précision » | Page apparition | Elle s'ouvre par-dessus la page, et la lecture continue. Le formulaire est prérempli avec l'apparition, qui est affichée en tête et n'est pas modifiable. Il contient un message (obligatoire), une adresse mail (facultative), la finalité et la durée de conservation (NFR-8). L'envoi ferme la modale et affiche le toast de confirmation. Échap ou « Annuler » ferment sans envoyer. |
| `toast` | Global | Il reste affiché 4 s et est annoncé aux lecteurs d'écran. Un seul toast à la fois. |
| Lien de retour à la liste | Pages de détail | Voir « Navigation ». |
| Formulaire d'apparition (back-office) | Back-office | Coller un lien de partage YouTube « à partir de t » remplit la vidéo et le timecode, qui restent modifiables (FR-22). Un aperçu de la vidéo se cale sur le timecode pour vérification. Le morceau, l'interprète et le musicien se choisissent dans une liste à saisie prédictive, avec l'option « Créer “…” » quand le nom n'existe pas (FR-21). Les sources s'ajoutent et se retirent ligne par ligne (FR-23). Les boutons « Enregistrer le brouillon », « Prévisualiser » et « Publier » ou « Dépublier » (FR-24) sont toujours visibles. |
| `admin-alert` | Tableau de bord, fiche apparition | Une alerte par vidéo devenue indisponible, avec l'action « Remplacer le lien » qui ouvre le formulaire de l'apparition sur le champ vidéo (FR-25). L'alerte disparaît quand la nouvelle vidéo est disponible. |

### Le lecteur

C'est le cœur de l'interface (FR-12 à FR-14).

- **Rien ne démarre seul** (FR-13). Le lecteur YouTube n'est chargé qu'à la première action d'écoute (NFR-4). Avant cela, le lecteur n'existe pas à l'écran.
- **À la première écoute**, le lecteur apparaît et la vidéo se charge, puis démarre au timecode. Pendant le chargement, le bouton lecture/pause montre un indicateur de chargement.
- **Ce qu'il affiche** : la fenêtre vidéo, toujours visible (FR-14) ; la miniature du ou des modèles, en liste horizontale s'il y en a plusieurs, et masquée s'il n'y en a aucun (PLY-05) ; le titre du morceau ; l'interprète ; la barre de progression en temps réel ; lecture/pause ; la fermeture. Le morceau, l'interprète et chaque modèle sont des liens qui naviguent **sans interrompre la lecture**.
- **Une nouvelle écoute remplace l'écoute en cours** (FR-12), sans confirmation.
- **La fermeture** arrête la lecture et retire le lecteur (FR-14). L'espace qu'il réservait en bas de page est libéré.
- **La navigation** entre les pages du site ne recharge jamais le lecteur. La lecture continue.
- **Sur ordinateur**, c'est une barre haute ancrée en bas (`player-bar`). Elle n'est ni réductible ni masquable tant qu'elle joue : seule la fermeture la retire.
- **Sur mobile**, c'est une vignette vidéo flottante collée à une mini-barre (`player-mobile`), comme le mini-lecteur de l'application YouTube. Un toucher sur la mini-barre déplie un panneau complet : vidéo agrandie, morceau, interprète, modèles avec liens, progression et contrôles. Un balayage vers le bas, ou le bouton « Réduire », revient à la vignette. La vidéo reste visible dans les deux états.
- **La taille de la fenêtre vidéo** dépend de la taille minimale exigée par YouTube (de l'ordre de 200 × 200 px, à confirmer). La forme exacte (carrée ou 16:9) sur ordinateur et sur mobile est **fixée en architecture**. L'intention UX est une barre haute sur ordinateur et une vignette flottante sur mobile.
- **Échec de chargement** : le lecteur remplace la vidéo par `unavailable-visual` et le message « Contenu non disponible, une mise à jour est en cours » (FR-14, FR-19), et l'échec est remonté pour détection (FR-17). Un échec côté lecteur peut venir d'un blocage régional : il ne marque pas la vidéo indisponible pour tout le monde (voir l'addendum du PRD).

## State Patterns

| État | Surface | Traitement |
|---|---|---|
| Chargement | Listes, pages de détail | Des squelettes de chargement (skeleton) qui reprennent la forme des cartes et des lignes de tracklist (CAT-01). Le contenu principal est rendu côté serveur (NFR-1), donc les squelettes ne servent qu'aux transitions entre pages. |
| Modèle sans apparition | Page modèle | « Aucune apparition pour l'instant » à la place de la tracklist (FR-8). |
| Liste filtrée vide | Liste des modèles | « Aucun instrument de ce type pour l'instant », avec un bouton « Voir tous les instruments ». |
| Apparition sans vidéo | Page apparition, tracklist | `unavailable-visual` et « Écoute bientôt disponible » (FR-19). Tout le reste de la page est lisible. |
| Vidéo indisponible | Page apparition, tracklist, lecteur | `unavailable-visual` et « Contenu non disponible, une mise à jour est en cours » (FR-19). |
| Apparition non sourcée | Page apparition | À la place de la liste des sources, la mention `unsourced-note` : « Attribution de l'auteur, d'après son expérience de musicien. Vous avez une source ? Apportez-la. », suivie du lien « Apporter une précision » (FR-10). Aucune trace dans les tracklists, ni badge ni colonne. |
| Image sans crédit | Cartes, pages modèle et marque | Le visuel neutre remplace l'image (FR-27). |
| Apparition retirée | Page apparition | « Cette apparition n'est plus disponible », avec des liens vers le modèle et le morceau s'ils restent visibles (FR-11). |
| Lien partagé ouvert | Page apparition | La page s'affiche, avec l'apparition identifiée tout de suite (modèle, morceau, interprète en tête). Aucune lecture ne démarre (FR-13). Le bouton d'écoute est l'action principale visible sans défilement, sur mobile comme sur ordinateur. |
| Lecture en cours | Ligne de tracklist et bouton d'écoute de l'apparition qui joue | Indicateur « en cours » à la place du triangle. Sur les autres pages, aucune trace. |
| Envoi d'un signalement | Modale | Pendant l'envoi, le bouton est désactivé avec « Envoi… ». En cas de succès, la modale se ferme et le toast s'affiche. En cas d'échec, un message apparaît dans la modale, et le texte saisi est conservé. |
| Trop d'envois | Modale | « Vous avez envoyé plusieurs précisions à la suite. Réessayez dans quelques minutes. » (NFR-7). |
| Introuvable | Toute URL inconnue | « Cette page n'existe pas », avec des liens vers l'accueil et les cinq listes (NFR-9). Le lecteur continue s'il jouait. |
| Erreur temporaire | Global | « Le site rencontre un problème. Réessayez dans un instant. », avec un bouton « Réessayer ». |
| Brouillon | Back-office | Badge « Brouillon ». En prévisualisation, un bandeau permanent « Prévisualisation — brouillon, invisible des visiteurs ». |
| Vidéo indisponible | Back-office | `admin-alert` sur le tableau de bord et sur la fiche de l'apparition, jusqu'au remplacement. |
| Focus | Partout | Un anneau `{colors.focus-ring}` de 2 px, décalé de 2 px, toujours visible au clavier. |

## Interaction Primitives

- **Clic ou toucher pour agir.** Pas de double-clic, pas d'appui long.
- **Le balayage** ne sert qu'à faire défiler le carrousel de l'accueil et les rangées de cartes sur mobile, et à réduire le panneau du lecteur mobile.
- **Au clavier** : la touche Espace met en lecture ou en pause quand le focus est sur le lecteur, et Échap ferme la modale ou réduit le panneau du lecteur mobile. Pas de raccourcis globaux en v1.
- **La navigation** se fait par liens, et chaque page a sa propre URL (NFR-5). Le bouton « Précédent » du navigateur fonctionne partout, et ne coupe pas la lecture.
- **Interdits** : la lecture automatique, sous quelque forme que ce soit ; le défilement automatique d'un carrousel ; le défilement infini (les listes sont courtes en v1) ; les fenêtres surgissantes non sollicitées ; le bandeau de cookies (NFR-8) ; les CAPTCHA visuels (FR-28) ; deux modales empilées.

## Accessibility Floor

C'est le comportement attendu. Les contrastes sont dans DESIGN.md (Colors).

- **La cible** est le RGAA 4.1, soit l'équivalent de WCAG 2.1 AA (NFR-2).
- **Aucune lecture automatique** (FR-13), et aucun défilement automatique.
- **Un lien d'évitement** « Aller au contenu » est le premier élément focalisable de chaque page. Un second lien, « Aller au lecteur », est présent quand le lecteur est ouvert.
- **Le lecteur** est un `region` nommé « Lecteur ». Le bouton lecture/pause a un nom qui change avec l'état (« Lire » / « Mettre en pause »). La progression est exposée en valeur et en texte (« 1:04 sur 4:20 »). L'iframe YouTube porte un titre (« Vidéo : *Another Brick in the Wall pt. 2*, Pink Floyd »).
- **Le bouton d'écoute** de chaque ligne porte le nom complet de l'apparition (« Écouter *Another Brick in the Wall pt. 2* sur Gibson Les Paul, à partir de 3:12 »).
- **Les modales** capturent le focus, le placent sur leur premier champ, se ferment avec Échap et rendent le focus au bouton qui les a ouvertes.
- **Les toasts** sont annoncés dans une région `aria-live="polite"`.
- **Les images** sont décoratives (`alt=""`) par défaut, et informatives quand l'auteur renseigne un texte alternatif (A11Y-01, FR-27). Les cartes typographiques sont du texte réel, jamais une image de texte.
- **Les appels de note** sont des liens nommés « Source 1 », et non « [1] » seul.
- **Les cibles tactiles** font au moins 44 × 44 px (`{spacing.tap-min}`).
- **Moins de mouvement** : si le visiteur l'a demandé (`prefers-reduced-motion`), l'indicateur « en cours » est figé, les cartes ne se soulèvent plus au survol, et le panneau du lecteur mobile s'ouvre sans animation.
- **L'ordre du focus** suit l'ordre de lecture. Le lecteur vient après le contenu principal.

## Responsive & Platform

| Largeur | Comportement |
|---|---|
| ≥ 1024 px | En-tête horizontal avec les cinq entrées. Grilles de 5 à 6 colonnes. Lecteur en barre haute ancrée en bas. Pages de détail sur deux colonnes (visuel à gauche, titre à droite). |
| 768 à 1023 px | En-tête horizontal. Grilles de 3 colonnes. Lecteur en barre haute. |
| < 768 px | En-tête réduit au logo. Barre d'onglets en bas. Rangées de cartes en défilement horizontal. Pages de détail sur une colonne. Lecteur en vignette flottante au-dessus des onglets. |

Le back-office est conçu pour l'ordinateur. Il reste consultable sur téléphone, sans plus.

## Inspiration & Anti-patterns

- **Repris de Mp3million (Flatstudio, Dribbble)** : le registre clair, la palette, la barre de navigation haute, le carrousel en tête d'accueil et les grilles de cartes.
- **Repris de Spotify** : le lecteur persistant en bas d'écran, qui suit la navigation.
- **Repris de l'application YouTube** : la vignette vidéo flottante sur mobile, qui se déplie en panneau.
- **Repris de WhoSampled** : l'ouverture directe au moment du passage, et le lien partageable vers un passage précis.
- **Repris de Wikipédia** : les appels de note numérotés vers les sources.
- **Rejeté, la page centrée sur le produit à acheter (Equipboard)** : le site n'a ni bouton d'achat ni lien marchand.
- **Rejeté, le conditionnel et l'absence de source** : une apparition non sourcée le dit clairement (FR-10), au lieu de se cacher derrière un « probablement ».
- **Rejeté, le lien YouTube externe sans lecteur ni timecode (forums, Equipboard)** : l'écoute se fait dans le site, au bon moment.
- **Rejeté, la prose sans maillage (GroundGuitar, Gilmourish)** : chaque nom est un lien vers sa page.
- **Rejeté, la barre purement audio** : la vidéo reste visible (FR-14).

## Key Flows

Les parcours reprennent ceux du PRD (§2.2), avec les mêmes protagonistes.

### UJ-1 : Du musicien au modèle, puis de modèle en modèle (Léa, guitariste amatrice, en train de travailler Pink Floyd)

1. Léa cherche « David Gilmour » et arrive sur la **page musicien** de Gilmour, depuis un moteur de recherche.
2. Elle voit la tracklist de ses apparitions. Elle touche le bouton d'écoute d'une ligne : le lecteur apparaît et la lecture démarre au timecode, sans qu'elle quitte la page.
3. Elle ouvre *Another Brick in the Wall pt. 2* par son titre. La **page morceau** montre d'abord l'anecdote et le modèle associé.
4. Elle lance l'écoute du solo depuis la tracklist du morceau. La nouvelle écoute remplace la précédente.
5. Elle lit que le solo a été joué sur une Les Paul, pas sur une Strat. Dans le lecteur, elle clique sur la miniature de la Les Paul.
6. **Climax** : la **page modèle** Les Paul s'ouvre et le solo continue de jouer dans le lecteur. Pendant qu'elle lit l'article, elle entend la preuve. La tracklist propose Jimmy Page, Slash et Billy Gibbons.
7. Elle en écoute une directement, puis rebondit vers un autre musicien. Elle finit par ouvrir la page de l'apparition du solo et touche « Partager ».

Échec : la vidéo du solo ne se charge pas. Le lecteur affiche « Contenu non disponible, une mise à jour est en cours », et la page modèle reste entièrement lisible.

### UJ-2 : Un prof envoie un solo à son élève (Marc, professeur de guitare, et Inès, 16 ans)

1. En préparant son cours sur son ordinateur, Marc ouvre la page de l'apparition de la Les Paul dans le solo d'*Another Brick in the Wall pt. 2*.
2. Il clique sur « Partager ». Le lien est copié, et le toast « Lien copié » s'affiche.
3. Il colle le lien dans la messagerie d'Inès. L'aperçu montre la photo de la Les Paul, le titre du morceau et Pink Floyd (FR-16).
4. Inès ouvre le lien sur son téléphone. La page apparition affiche en tête « Gibson Les Paul — *Another Brick in the Wall pt. 2* — Pink Floyd », puis le bouton « Écouter le passage, à partir de 3:12 ». Rien ne joue.
5. **Climax** : Inès touche le bouton. La vignette flottante apparaît au-dessus des onglets, et le solo démarre pile au bon moment. Elle entend ce dont Marc parlait, sans chercher.
6. Elle lit l'anecdote et ses sources, puis touche la Les Paul et explore comme Léa. La vignette la suit de page en page.

Échec : l'apparition a été dépubliée. Inès voit « Cette apparition n'est plus disponible », avec des liens vers la Les Paul et le morceau.

### UJ-3 : Jef saisit une apparition (Jef, guitariste professionnel, seul auteur)

1. Jef se connecte au back-office. Le tableau de bord montre ses alertes et ses signalements.
2. Il ouvre la fiche modèle Les Paul, ou la crée, puis clique sur « Ajouter une apparition ».
3. Dans le champ « Morceau », il tape « Another Brick ». Le morceau n'existe pas : il choisit « Créer “Another Brick in the Wall pt. 2” » et renseigne l'interprète Pink Floyd, créé à la volée lui aussi. Il fait de même pour le musicien, David Gilmour.
4. Il colle le lien de partage YouTube « à partir de t ». La vidéo et le timecode se remplissent, et l'aperçu se cale sur le solo.
5. Il saisit la version, l'enregistrement et l'anecdote, puis ajoute deux sources.
6. Il enregistre le brouillon et clique sur « Prévisualiser ».
7. **Climax** : la page apparition s'affiche exactement comme les visiteurs la verront, sous le bandeau de prévisualisation, avec le bouton d'écoute qui marche. Il clique sur « Publier ». L'apparition apparaît sur les pages du modèle, du morceau, de l'interprète et du musicien.

Échec : le lien collé n'est pas un lien YouTube reconnu. Le champ affiche « Ce lien n'est pas un lien YouTube reconnu. Collez le lien de partage de la vidéo. », et le reste de la saisie est conservé.

### UJ-4 : La vidéo a disparu (Inès, six mois plus tard, et Jef)

1. La vérification quotidienne détecte que la vidéo a été retirée. Jef reçoit un mail, et une alerte apparaît sur son tableau de bord.
2. Inès rouvre le lien de Marc. La page apparition est entièrement lisible : l'anecdote, le modèle, le morceau, le musicien et les sources.
3. À la place du bouton d'écoute, elle voit le visuel de remplacement et « Contenu non disponible, une mise à jour est en cours ».
4. Jef clique sur « Remplacer le lien » dans l'alerte. Le formulaire s'ouvre sur le champ vidéo, et il colle un nouveau lien.
5. **Climax** : l'alerte disparaît du tableau de bord. Quand Inès revient, le bouton d'écoute est de retour et le solo joue.

### UJ-5 : Découvrir le site depuis l'accueil (Thomas, bassiste, arrivé par une publication de Jef)

1. Thomas arrive sur l'**accueil**. Une courte présentation explique le projet, à côté du carrousel des modèles en vedette.
2. Il fait défiler le carrousel avec les flèches, puis descend jusqu'aux morceaux en vedette et aux marques.
3. Il clique sur Fender. La **page marque** présente Fender et la grille de ses modèles.
4. Il ouvre la liste des instruments et choisit le filtre « Basse ». L'URL change, et la grille ne montre plus que les basses.
5. **Climax** : il ouvre une basse qui l'intrigue, lance une écoute dans sa tracklist, et entend pour la première fois la ligne de basse qu'il connaissait sans savoir sur quoi elle était jouée. Il enchaîne comme Léa.

Échec : aucun modèle de ce type n'est publié. La liste affiche « Aucun instrument de ce type pour l'instant » et un bouton « Voir tous les instruments ».

### Flux 6 : Apporter une précision (un musicien inconnu de Jef, SM-2)

1. Un visiteur lit une apparition et connaît une meilleure source.
2. Sous les sources, il clique sur le lien « Apporter une précision ». La modale s'ouvre, préremplie avec l'apparition, et la lecture continue.
3. Il écrit son message et laisse son adresse mail, qui est facultative.
4. **Climax** : il envoie. La modale se ferme, et le toast « Merci. Votre précision a bien été envoyée. » s'affiche. Jef le retrouve sur son tableau de bord et dans un mail.

Échec : trop d'envois successifs. Le message de NFR-7 s'affiche, et le texte saisi est conservé.

## Open Items

- `[ASSUMPTION]` La famille typographique, Inter, est à confirmer (voir DESIGN.md, Typography).
- `[NOTE FOR ARCHITECTURE]` La taille et la forme de la fenêtre vidéo, sur ordinateur et sur mobile, dépendent des conditions d'utilisation de YouTube.
- `[NOTE FOR ARCHITECTURE]` L'outil de back-office doit pouvoir reprendre la charte de DESIGN.md. Sinon, l'écart est à arbitrer.
- `[NOTE FOR ARCHITECTURE]` Le lecteur persistant suppose que la navigation ne recharge pas le lecteur, alors que les pages doivent être rendues côté serveur (NFR-1).
