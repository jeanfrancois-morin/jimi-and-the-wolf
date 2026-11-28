---
name: Jimi and the Wolf
description: Le disquaire clair des instruments iconiques et des passages où on les entend.
title: "DESIGN — Jimi and the Wolf"
status: final
updated: 2026-11-28
sources:
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/prd.md
  - ../../prds/prd-jimi-and-the-wolf-2026-11-27/addendum.md
colors:
  background: '#EFEFEF'
  surface: '#FFFFFF'
  surface-sunken: '#E6E4E2'
  on-surface: '#120D11'
  on-surface-variant: '#5E5F60'
  outline: '#A4A3A3'
  outline-variant: '#D9D6D3'
  primary: '#BD3F30'
  primary-hover: '#A33526'
  on-primary: '#FFFFFF'
  focus-ring: '#120D11'
  card-aubergine: '#3F293B'
  on-card-aubergine: '#FFFFFF'
  card-sable: '#D3BAA8'
  on-card-sable: '#120D11'
  card-taupe: '#978670'
  on-card-taupe: '#120D11'
  success: '#1E6B3A'
  success-container: '#DCEFE2'
  error: '#A8261A'
  error-container: '#F8DAD5'
  video-backdrop: '#000000'
  scrim: 'rgba(18, 13, 17, 0.5)'
typography:
  display-lg:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 40px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.02em
  display-lg-mobile:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 30px
    fontWeight: '800'
    lineHeight: '1.15'
    letterSpacing: -0.01em
  headline-md:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 24px
    fontWeight: '700'
    lineHeight: '1.25'
  headline-sm:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 18px
    fontWeight: '700'
    lineHeight: '1.3'
  card-title:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 22px
    fontWeight: '800'
    lineHeight: '1.1'
    letterSpacing: -0.01em
  body-lg:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.65'
  body-md:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.55'
  label-md:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1.3'
  label-caps:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1.3'
    letterSpacing: 0.08em
  caption:
    fontFamily: Inter, system-ui, sans-serif
    fontSize: 13px
    fontWeight: '400'
    lineHeight: '1.4'
rounded:
  sm: 4px
  DEFAULT: 6px
  md: 8px
  lg: 12px
  full: 9999px
spacing:
  unit: 8px
  '1': 4px
  '2': 8px
  '3': 12px
  '4': 16px
  '6': 24px
  '8': 32px
  '12': 48px
  margin-mobile: 16px
  margin-desktop: 48px
  content-max: 1200px
  reading-max: 680px
  tap-min: 44px
components:
  header:
    background: '{colors.surface}'
    border-bottom: '{colors.outline-variant}'
    link: '{colors.on-surface-variant}'
    link-active: '{colors.on-surface}'
  tab-bar:
    background: '{colors.surface}'
    border-top: '{colors.outline-variant}'
    item: '{colors.on-surface-variant}'
    item-active: '{colors.primary}'
    min-height: '{spacing.tap-min}'
  footer:
    background: '{colors.surface}'
    border-top: '{colors.outline-variant}'
    link: '{colors.on-surface-variant}'
    typography: '{typography.caption}'
  button-primary:
    background: '{colors.primary}'
    background-hover: '{colors.primary-hover}'
    text: '{colors.on-primary}'
    rounded: '{rounded.DEFAULT}'
    typography: '{typography.label-md}'
  button-secondary:
    background: '{colors.surface}'
    border: '{colors.outline}'
    text: '{colors.on-surface}'
    rounded: '{rounded.DEFAULT}'
    typography: '{typography.label-md}'
  button-listen:
    background: '{colors.primary}'
    icon: '{colors.on-primary}'
    playing-indicator: '{colors.on-primary}'
    rounded: '{rounded.full}'
    size: '{spacing.tap-min}'
  link-report:
    text: '{colors.on-surface-variant}'
    typography: '{typography.caption}'
    decoration: underline
  focus-ring:
    color: '{colors.focus-ring}'
    width: 2px
    offset: 2px
  card-model:
    background: '{colors.surface}'
    image-rounded: '{rounded.md}'
    title: '{typography.headline-sm}'
    meta: '{typography.caption}'
    shadow-hover: '0 4px 12px rgba(18, 13, 17, 0.10)'
  card-typographic:
    rounded: '{rounded.md}'
    title: '{typography.card-title}'
    eyebrow: '{typography.label-caps}'
    palette: ['{colors.card-aubergine}', '{colors.card-sable}', '{colors.card-taupe}']
  photo-placeholder:
    background: '{colors.outline-variant}'
    text: '{colors.on-surface-variant}'
    rounded: '{rounded.md}'
  carousel-arrow:
    background: '{colors.surface}'
    border: '{colors.outline-variant}'
    icon: '{colors.on-surface}'
    rounded: '{rounded.full}'
    size: '{spacing.tap-min}'
  carousel-dots:
    dot: '{colors.outline-variant}'
    dot-active: '{colors.on-surface}'
    size: 8px
  chip-filter:
    background: '{colors.surface}'
    border: '{colors.outline}'
    text: '{colors.on-surface}'
    background-active: '{colors.on-surface}'
    text-active: '{colors.surface}'
    rounded: '{rounded.full}'
    typography: '{typography.label-md}'
    min-height: '{spacing.tap-min}'
  tracklist-row:
    background: '{colors.surface}'
    background-playing: '{colors.surface-sunken}'
    title-playing: '{colors.primary}'
    divider: '{colors.outline-variant}'
    title: '{typography.label-md}'
    meta: '{typography.caption}'
  footnote-ref:
    text: '{colors.primary}'
    typography: '{typography.caption}'
  unsourced-note:
    text: '{colors.on-surface-variant}'
    typography: '{typography.body-md}'
  see-also:
    background: '{colors.surface}'
    rounded: '{rounded.md}'
    eyebrow: '{typography.label-caps}'
    title: '{typography.label-md}'
    meta: '{typography.caption}'
  player-bar:
    background: '{colors.surface}'
    border-top: '{colors.outline-variant}'
    video-backdrop: '{colors.video-backdrop}'
    progress-track: '{colors.outline-variant}'
    progress-fill: '{colors.primary}'
    play-pause-background: '{colors.on-surface}'
    play-pause-icon: '{colors.surface}'
    play-pause-rounded: '{rounded.full}'
  player-mobile:
    background: '{colors.surface}'
    rounded: '{rounded.lg}'
    shadow: '0 8px 24px rgba(18, 13, 17, 0.18)'
  unavailable-visual:
    background: '{colors.surface-sunken}'
    text: '{colors.on-surface-variant}'
    rounded: '{rounded.md}'
  modal:
    background: '{colors.surface}'
    scrim: '{colors.scrim}'
    rounded: '{rounded.lg}'
    shadow: '0 8px 24px rgba(18, 13, 17, 0.18)'
  toast:
    background: '{colors.on-surface}'
    text: '{colors.surface}'
    rounded: '{rounded.DEFAULT}'
  skeleton:
    background: '{colors.surface-sunken}'
    rounded: '{rounded.md}'
  input:
    background: '{colors.surface}'
    border: '{colors.outline}'
    border-focus: '{colors.on-surface}'
    border-error: '{colors.error}'
    rounded: '{rounded.DEFAULT}'
  badge-status:
    background-draft: '{colors.surface-sunken}'
    text-draft: '{colors.on-surface}'
    background-published: '{colors.success-container}'
    text-published: '{colors.success}'
    rounded: '{rounded.sm}'
    typography: '{typography.caption}'
  preview-banner:
    background: '{colors.on-surface}'
    text: '{colors.surface}'
    typography: '{typography.label-md}'
  admin-alert:
    background: '{colors.error-container}'
    text: '{colors.error}'
    rounded: '{rounded.md}'
---

# DESIGN — Jimi and the Wolf

Ce document fixe l'apparence du site public et du back-office. Le comportement est décrit dans [EXPERIENCE.md](EXPERIENCE.md). Les maquettes du dossier `mockups/` illustrent ces choix ; en cas de conflit, ce document l'emporte.

**Vocabulaire.** La prose emploie les termes du glossaire du PRD (modèle, interprète, musicien). Les libellés affichés aux visiteurs sont entre guillemets : « Instrument » pour le modèle, « Artiste » pour l'interprète.

## Brand & Style

Jimi and the Wolf ressemble à un **disquaire en ligne, clair et net**, inspiré du shot *Mp3million: Home Page* de Flatstudio (Dribbble). La musique est au centre et chaque contenu a sa place dans une grille ordonnée. On y retrouve les codes d'une plateforme de streaming (Spotify, Qobuz) : des grilles de cartes, un carrousel en tête d'accueil et un lecteur toujours présent en bas d'écran.

La différence tient au sujet. Les personnages sont les **instruments**, comme dans *Pierre et le Loup*. Les photos des modèles, et celles des marques, sont donc les seules images du site : les morceaux, les interprètes et les musiciens n'ont ni pochette ni portrait en v1. Ils prennent la forme de **cartes typographiques**, avec un titre en grand sur un aplat de couleur, comme une pochette graphique.

Le registre est sobre et précis, celui d'un musicien qui parle à d'autres musiciens. Le site n'a ni dégradé tape-à-l'œil, ni animation gratuite, ni bouton d'achat : il est non commercial, et c'est un gage de neutralité.

Le site existe **uniquement en thème clair**. Il n'y a pas de mode sombre, ni au choix du visiteur ni selon le réglage du système. Ce choix remplace l'indication « couleurs sombres » de l'addendum du PRD.

## Colors

La palette est celle de la piste A, « Disquaire clair », reprise du shot Mp3million. Elle est présentée, avec les quatre pistes écartées, dans [mockups/color-themes-1.html](mockups/color-themes-1.html).

- **Fond `{colors.background}` (#EFEFEF)** : le gris très clair de la page, sur lequel les cartes blanches se détachent.
- **Surface `{colors.surface}` (#FFFFFF)** : cartes, en-tête, lecteur, modales.
- **Encre `{colors.on-surface}` (#120D11)** : le texte, les titres et le bouton lecture/pause du lecteur. C'est un quasi-noir, légèrement aubergine.
- **Secondaire `{colors.on-surface-variant}` (#5E5F60)** : les métadonnées (interprète, année, version) et les liens inactifs de la navigation.
- **Rouge brique `{colors.primary}` (#BD3F30)** : la seule couleur d'action. On la trouve sur le bouton d'écoute, le bouton principal, la progression du lecteur, les appels de note, l'onglet actif et le titre de la ligne en cours de lecture. Elle n'est jamais décorative, et jamais utilisée pour du texte courant.
- **Aplats des cartes typographiques** : aubergine `{colors.card-aubergine}`, sable `{colors.card-sable}` et taupe `{colors.card-taupe}`, chacun avec sa couleur de texte (`on-card-*`). Le rouge brique n'en fait pas partie.
- **Succès `{colors.success}` sur `{colors.success-container}`** : uniquement pour l'état « Publié » du back-office. Aucune couleur ne distingue une apparition sourcée d'une apparition non sourcée (voir `unsourced-note`).
- **Erreur `{colors.error}` sur `{colors.error-container}`** : uniquement pour les erreurs de formulaire et les alertes du back-office.

**Contrastes vérifiés (WCAG 2.1 AA)** :

| Combinaison | Ratio approximatif |
|---|---|
| `on-surface` sur `background` | > 17:1 |
| `on-surface-variant` sur `background` | 5,7:1 |
| `primary` sur `surface` (texte, appels de note) | 5,4:1 |
| `on-primary` sur `primary` | 5,4:1 |
| `primary` sur `background` | 4,7:1 |
| `on-card-aubergine` sur `card-aubergine` | > 12:1 |
| `on-card-sable` sur `card-sable` | ≈ 10:1 |
| `on-card-taupe` sur `card-taupe` | ≈ 5,4:1 |
| `success` sur `success-container` | ≈ 5,5:1 |
| `error` sur `error-container` | ≈ 5,4:1 |

## Typography

Le site utilise **une seule famille sans-serif**, comme Mp3million. La hiérarchie passe par la graisse et la taille, jamais par un changement de famille.

- `{typography.display-lg}` : le titre de la page (nom du modèle, du morceau, du musicien), ramené à `{typography.display-lg-mobile}` sur mobile.
- `{typography.headline-md}` : les titres de section (« Apparitions », « Instruments en vedette »).
- `{typography.headline-sm}` : le nom du modèle sur sa carte.
- `{typography.card-title}` : le titre des cartes typographiques. Il est très gras, avec un interlignage serré, et peut aller jusqu'à trois lignes avant troncature.
- `{typography.body-lg}` : l'anecdote et l'article du modèle, dans une colonne de lecture large d'au plus `{spacing.reading-max}`.
- `{typography.body-md}` : le texte d'interface courant.
- `{typography.label-md}` : les boutons, les puces de filtre et le titre des lignes de tracklist.
- `{typography.label-caps}` : les surtitres (« Gibson · Guitare électrique · depuis 1952 »).
- `{typography.caption}` : les métadonnées, les badges du back-office, les crédits photo et les sources.

Les titres de morceaux et d'albums s'affichent en italique dans le texte courant, selon l'usage typographique français. Ils restent en romain dans les titres et les cartes.

`[ASSUMPTION]` La famille est Inter, auto-hébergée, avec la pile système en repli. Ce choix reste à confirmer selon deux critères : une licence libre et un poids réduit (NFR-4).

## Layout & Spacing

Ce document nomme trois paliers, dont les seuils sont fixés dans EXPERIENCE.md (Responsive & Platform) : **ordinateur** (1024 px et plus), **tablette** (768 à 1023 px) et **mobile** (moins de 768 px).

La grille de base est de `{spacing.unit}`. Le contenu tient dans `{spacing.content-max}`, centré, avec des marges de `{spacing.margin-desktop}` sur ordinateur et de `{spacing.margin-mobile}` sur mobile.

- **Grilles de cartes** : 5 à 6 colonnes sur ordinateur, 3 sur tablette. Sur mobile, les rangées de l'accueil défilent horizontalement avec 2,5 cartes visibles, et les pages de liste passent à 2 colonnes.
- **Pages de liste** : le titre, un compteur, la rangée de puces de filtre (liste des modèles seulement), puis la grille de cartes.
- **Pages de détail** (modèle, morceau, interprète, musicien, apparition) : un bandeau de tête avec la photo ou la carte typographique à gauche et le titre à droite, puis le texte éditorial dans une colonne de lecture, puis la tracklist pleine largeur. Sur la page d'une apparition, l'encart `see-also` occupe une colonne à droite du texte.
- **Lecteur** : le bas de la page réserve la hauteur du lecteur quand il est ouvert, pour que rien ne passe dessous. Sur ordinateur, la barre est volontairement **plus haute qu'une barre de streaming classique**, car elle porte une vraie fenêtre vidéo : c'est une signature assumée du site. Sa hauteur exacte sera fixée dans l'architecture, selon la taille minimale du lecteur imposée par YouTube.
- **Pied de page** : une bande pleine largeur sous le contenu, au-dessus de l'espace réservé au lecteur.

## Elevation & Depth

La profondeur vient d'abord des tons : des surfaces blanches posées sur le fond gris. Les filets `{colors.outline-variant}` séparent l'en-tête, la barre d'onglets, le pied de page et le lecteur.

Il y a trois ombres, toutes définies dans les jetons des composants :
- **La vignette vidéo flottante sur mobile** (`player-mobile.shadow`), pour qu'elle se détache du contenu qui défile dessous.
- **Les modales** (`modal.shadow`), posées sur le voile `{colors.scrim}`.
- **Les cartes modèle au survol**, sur ordinateur (`card-model.shadow-hover`), avec une translation de 2 px vers le haut. Au repos, les cartes n'ont pas d'ombre.

## Shapes

Les arrondis sont doux. Seuls les boutons ronds et les puces de filtre vont jusqu'à la pilule.
- `{rounded.md}` (8 px) : les cartes, les images, `photo-placeholder`, `unavailable-visual` et `skeleton`.
- `{rounded.DEFAULT}` (6 px) : les boutons, les champs et les toasts.
- `{rounded.sm}` (4 px) : les badges du back-office.
- `{rounded.lg}` (12 px) : les modales et le lecteur flottant mobile.
- `{rounded.full}` : les boutons ronds (écoute, lecture/pause, flèches du carrousel) et les puces de filtre.

## Components

| Maquette | Composants illustrés |
|---|---|
| [key-apparition-desktop](mockups/key-apparition-desktop.html) | `footnote-ref`, `link-report`, `see-also`, `player-bar` |
| [key-apparition-mobile](mockups/key-apparition-mobile.html) | `tab-bar`, `player-mobile` réduit et déplié |
| [key-accueil](mockups/key-accueil.html) | `carousel-arrow`, `carousel-dots`, `card-model`, `card-typographic`, `photo-placeholder`, `footer` |
| [key-liste-instruments](mockups/key-liste-instruments.html) | `chip-filter` |
| [key-musicien](mockups/key-musicien.html), [key-artiste](mockups/key-artiste.html) | `tracklist-row` et ses états |

### Navigation

- **En-tête (`header`)** : sur ordinateur, le logo à gauche et les cinq entrées en ligne (« Instruments », « Marques », « Morceaux », « Artistes », « Musiciens »). L'entrée active est en `{colors.on-surface}` et en gras, les autres en `{colors.on-surface-variant}`.
- **Barre d'onglets (`tab-bar`)** : sur mobile, cinq onglets, chacun avec une icône et son libellé. L'onglet actif, icône et libellé, est en `{colors.primary}`. Chaque cible fait au moins `{spacing.tap-min}`.
- **Pied de page (`footer`)** : une bande `{colors.surface}` avec des liens en `{typography.caption}`.

### Boutons et liens

- **Bouton principal (`button-primary`)** : un aplat `{colors.primary}` avec un texte `{colors.on-primary}`. Il sert aux actions principales hors lecture : « Découvrir… » sur l'accueil, « Voir tous les instruments » quand une liste filtrée est vide, « Envoyer » dans la modale.
- **Bouton secondaire (`button-secondary`)** : fond `{colors.surface}`, cadre `{colors.outline}`. C'est la forme du bouton « Partager », et des actions secondaires comme « Tous les instruments » à côté du bouton principal de l'accueil, ou « Annuler ».
- **Bouton d'écoute (`button-listen`)** : un rond `{colors.primary}` de `{spacing.tap-min}`, avec un triangle blanc. Pendant la lecture, le triangle laisse place à l'indicateur de lecture en cours : trois barres verticales blanches sur le même rond.
- **Lien « Apporter une précision » (`link-report`)** : un simple lien texte, souligné, en `{colors.on-surface-variant}`, placé sous la liste des sources. Ce n'est jamais un bouton : l'action principale de la page reste l'écoute, puis « Partager ».
- **Anneau de focus (`focus-ring`)** : un trait de 2 px en `{colors.focus-ring}`, décalé de 2 px de l'élément, sur tous les éléments interactifs.

### Cartes

- **Carte modèle (`card-model`)** : la photo du modèle au format portrait 3:4, puis le nom en `{typography.headline-sm}`, puis la marque et le type en `{typography.caption}`.
- **Carte typographique (`card-typographic`)** : un carré avec un aplat tiré de la palette des cartes et le titre en `{typography.card-title}`, aligné en bas à gauche. Un surtitre en `{typography.label-caps}` indique la nature du contenu (« Morceau », « Artiste », « Musicien »). Les cartes de marque utilisent le logo ou la photo de la marque quand les droits le permettent, sinon une carte typographique.
- **Visuel neutre de photo (`photo-placeholder`)** : un aplat `{colors.outline-variant}` au format de la photo qu'il remplace, avec la mention « Visuel neutre » centrée. Il s'affiche quand une photo n'a pas de crédit ou de licence (FR-27).
- **Carrousel** : des flèches `carousel-arrow` (ronds blancs cerclés) de chaque côté, et des points `carousel-dots` centrés sous le contenu.

### Tracklist et sources

- **Ligne de tracklist (`tracklist-row`)** : de gauche à droite, le bouton d'écoute, trois colonnes de contenu, puis un chevron vers la page de l'apparition. Le titre est en `{typography.label-md}`, les métadonnées en `{typography.caption}`. Quand une colonne affiche un modèle, une miniature de sa photo précède son nom. La ligne en cours de lecture prend le fond `{colors.surface-sunken}` et son titre passe en `{colors.primary}`. Le contenu des colonnes selon la page est fixé dans EXPERIENCE.md. La tracklist n'a **pas de colonne « Sources »**.
- **Appel de note (`footnote-ref`)** : un chiffre en exposant entre crochets, en `{colors.primary}`, qui renvoie vers la liste des sources en bas de l'anecdote.
- **Mention d'absence de source (`unsourced-note`)** : pour une apparition sans source, une phrase en `{typography.body-md}` et `{colors.on-surface-variant}` à l'emplacement de la liste des sources, sans badge ni couleur d'alerte. Elle est suivie de `link-report`.
- **Encart « Voir aussi » (`see-also`)** : un bloc blanc avec un surtitre, puis une ligne par entité liée. Chaque ligne porte une miniature de 44 px (photo pour le modèle, carte typographique réduite pour les autres), un titre et une ligne de métadonnées.

### Lecteur

- **Lecteur, ordinateur (`player-bar`)** : une barre pleine largeur, ancrée en bas. De gauche à droite : la fenêtre vidéo YouTube sur fond `{colors.video-backdrop}` ; la miniature du ou des modèles, avec leur nom ; le titre du morceau, puis l'interprète et les modèles en liens ; la barre de progression avec les temps écoulé et total ; le bouton « Partager » ; le bouton lecture/pause, rond et en `{colors.on-surface}` ; le bouton de fermeture.
- **Lecteur, mobile (`player-mobile`)** : à l'état réduit, une vignette vidéo collée à une mini-barre (titre, miniature du modèle, lecture/pause, fermeture), avec une fine progression entre les deux. À l'état déplié, un panneau plein écran : vidéo agrandie, titre, interprète, progression, contrôles centrés, puis les modèles en lignes avec leur photo. La taille de la vignette sera fixée dans l'architecture.
- **Visuel de remplacement de la vidéo (`unavailable-visual`)** : un aplat `{colors.surface-sunken}` au format de la fenêtre vidéo, avec une icône de note de musique barrée et le message de FR-19 en `{typography.body-md}`.

### Superpositions

- **Modale (`modal`)** : centrée sur ordinateur, sur le voile `{colors.scrim}`. Sur mobile, elle prend la forme d'une feuille qui monte du bas.
- **Toast (`toast`)** : un bandeau sombre, affiché brièvement en bas de l'écran, au-dessus du lecteur.
- **Squelette de chargement (`skeleton`)** : des blocs `{colors.surface-sunken}` qui reprennent la forme des cartes et des lignes de tracklist.

### Formulaires et back-office

- **Champs (`input`)** : un cadre `{colors.outline}`, qui passe en `{colors.on-surface}` au focus et en `{colors.error}` en cas d'erreur, avec le message sous le champ.
- **Puces de filtre (`chip-filter`)** : des pilules à cadre `{colors.outline}`. La puce active est pleine, en `{colors.on-surface}` avec un texte blanc.
- **Back-office** : il reprend la même charte (fond, surfaces, typographie, boutons, champs). Les alertes de vidéos indisponibles et de nouveaux signalements utilisent `admin-alert`. Les états de publication utilisent `badge-status`. La prévisualisation d'un brouillon affiche `preview-banner`, un bandeau sombre fixé en haut de la page.

## Do's and Don'ts

| À faire | À éviter |
|---|---|
| Réserver le rouge brique aux actions, à l'onglet actif et à la lecture en cours. | Utiliser le rouge pour décorer, y compris comme aplat de carte. |
| Dire l'absence de source par une phrase calme, sur la page de l'apparition. | Répéter « Non sourcée » dans les listes, ou le mettre en couleur. |
| Limiter les images aux photos des modèles et des marques. | Ajouter des pochettes, des portraits ou des visuels d'illustration aux morceaux, aux interprètes et aux musiciens. |
| Garder une couleur d'aplat stable pour chaque carte typographique. | Tirer la couleur au hasard à chaque affichage. |
| Toujours montrer la fenêtre vidéo quand le lecteur est ouvert. | Masquer la vidéo derrière une barre purement audio (FR-14). |
| Afficher le crédit et la licence sous chaque photo. | Publier une photo sans crédit ou sans licence : `photo-placeholder` la remplace. |
| Garder le thème clair partout. | Proposer un mode sombre, même automatique. |
| Garder des boutons d'action sobres et pleins. | Ajouter des boutons d'achat, des logos de marchands ou des bandeaux sponsorisés. |
