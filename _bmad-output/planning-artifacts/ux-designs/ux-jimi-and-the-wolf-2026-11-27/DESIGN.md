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
  card-brique: '#BD3F30'
  on-card-brique: '#FFFFFF'
  success: '#1E6B3A'
  success-container: '#DCEFE2'
  error: '#A8261A'
  error-container: '#F8DAD5'
  video-backdrop: '#000000'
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
    icon-active: '{colors.primary}'
    icon: '{colors.on-surface-variant}'
    min-height: '{spacing.tap-min}'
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
  button-listen:
    background: '{colors.primary}'
    icon: '{colors.on-primary}'
    rounded: '{rounded.full}'
    size: '{spacing.tap-min}'
  card-model:
    background: '{colors.surface}'
    image-rounded: '{rounded.md}'
    title: '{typography.headline-sm}'
    meta: '{typography.caption}'
  card-typographic:
    rounded: '{rounded.md}'
    title: '{typography.card-title}'
    palette: ['{colors.card-aubergine}', '{colors.card-sable}', '{colors.card-taupe}', '{colors.card-brique}']
  tracklist-row:
    background: '{colors.surface}'
    background-hover: '{colors.surface-sunken}'
    divider: '{colors.outline-variant}'
    title: '{typography.label-md}'
    meta: '{typography.caption}'
  unsourced-note:
    text: '{colors.on-surface-variant}'
    typography: '{typography.body-md}'
  badge-status:
    background-draft: '{colors.surface-sunken}'
    background-published: '{colors.success-container}'
    text-published: '{colors.success}'
    rounded: '{rounded.sm}'
    typography: '{typography.caption}'
  footnote-ref:
    text: '{colors.primary}'
    typography: '{typography.caption}'
  player-bar:
    background: '{colors.surface}'
    border-top: '{colors.outline-variant}'
    video-backdrop: '{colors.video-backdrop}'
    progress-track: '{colors.outline-variant}'
    progress-fill: '{colors.primary}'
    play-pause-background: '{colors.on-surface}'
    play-pause-icon: '{colors.surface}'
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
    scrim: 'rgba(18, 13, 17, 0.5)'
    rounded: '{rounded.lg}'
  toast:
    background: '{colors.on-surface}'
    text: '{colors.surface}'
    rounded: '{rounded.DEFAULT}'
  carousel-arrow:
    background: '{colors.surface}'
    border: '{colors.outline-variant}'
    icon: '{colors.on-surface}'
    rounded: '{rounded.full}'
    size: '{spacing.tap-min}'
  input:
    background: '{colors.surface}'
    border: '{colors.outline}'
    border-focus: '{colors.on-surface}'
    border-error: '{colors.error}'
    rounded: '{rounded.DEFAULT}'
  admin-alert:
    background: '{colors.error-container}'
    text: '{colors.error}'
    rounded: '{rounded.md}'
---

# DESIGN — Jimi and the Wolf

Ce document fixe l'apparence du site public et du back-office. Le comportement est décrit dans [EXPERIENCE.md](EXPERIENCE.md). Les maquettes du dossier `mockups/` illustrent ces choix ; en cas de conflit, ce document l'emporte.

## Brand & Style

Jimi and the Wolf ressemble à un **disquaire en ligne, clair et net**, sur le modèle du shot *Mp3million: Home Page* de Flatstudio (Dribbble). La musique est au centre et chaque contenu a sa place dans une grille ordonnée. On y retrouve les codes d'une plateforme de streaming (Spotify, Qobuz) : des grilles de cartes, un carrousel en tête d'accueil et un lecteur toujours présent en bas d'écran.

La différence tient au sujet. Les personnages sont les **instruments**, comme dans *Pierre et le Loup*. La photo de l'instrument est donc la seule image du site : les morceaux, les interprètes et les musiciens n'ont pas de pochette ni de portrait en v1. Ils prennent la forme de **cartes typographiques**, avec un titre en grand sur un aplat de la palette, comme une pochette graphique.

Le registre est sobre et précis, celui d'un musicien qui parle à d'autres musiciens. Le site n'a ni dégradé tape-à-l'œil, ni animation gratuite, ni bouton d'achat : il est non commercial, et c'est un gage de neutralité.

Le site existe **uniquement en thème clair**. Il n'y a pas de mode sombre, ni au choix du visiteur ni selon le réglage du système. Ce choix remplace l'indication « couleurs sombres » de l'addendum du PRD.

## Colors

La palette est celle de la piste A, « Disquaire clair », reprise du shot Mp3million. Elle est rendue, à côté des quatre pistes écartées, dans [mockups/color-themes-1.html](mockups/color-themes-1.html).

- **Fond `{colors.background}` (#EFEFEF)** : le gris très clair de la page, sur lequel les cartes blanches se détachent.
- **Surface `{colors.surface}` (#FFFFFF)** : cartes, en-tête, lecteur, modales.
- **Encre `{colors.on-surface}` (#120D11)** : le texte, les titres et le bouton lecture/pause du lecteur. C'est un quasi-noir, légèrement aubergine.
- **Secondaire `{colors.on-surface-variant}` (#5E5F60)** : les métadonnées (interprète, année, version) et les liens inactifs de la navigation.
- **Rouge brique `{colors.primary}` (#BD3F30)** : la seule couleur d'action. On la trouve sur le bouton d'écoute, le bouton principal, la progression du lecteur, les appels de note et l'onglet actif. Elle n'est jamais décorative, et jamais utilisée pour du texte courant.
- **Aplats des cartes typographiques** : aubergine `{colors.card-aubergine}`, sable `{colors.card-sable}`, taupe `{colors.card-taupe}` et brique `{colors.card-brique}`, chacun avec la couleur de texte qui lui est associée (`on-card-*`). L'aplat est attribué de façon stable à partir de l'identifiant du contenu : une même carte garde toujours la même couleur.
- **Succès `{colors.success}` sur `{colors.success-container}`** : uniquement pour l'état « Publié » du back-office. Le site public n'a pas de couleur pour distinguer une apparition sourcée d'une apparition non sourcée : la différence se lit dans le texte, sur la page de l'apparition, jamais dans les listes.
- **Erreur `{colors.error}`** : uniquement pour les erreurs de formulaire et les alertes du back-office (vidéo indisponible).

**Contrastes vérifiés (WCAG 2.1 AA)** :

| Combinaison | Ratio approx. |
|---|---|
| `on-surface` sur `background` | > 17:1 |
| `on-surface-variant` sur `background` | 5,7:1 |
| `primary` sur `surface` (texte, appels de note) | 5,4:1 |
| `on-primary` sur `primary` | 5,4:1 |
| `primary` sur `background` | 4,7:1 |
| `on-card-taupe` sur `card-taupe` | ≈ 5,4:1 |
| `on-card-aubergine` sur `card-aubergine` | > 12:1 |

## Typography

Le site utilise **une seule famille sans-serif**, comme Mp3million. La hiérarchie passe par la graisse et la taille, jamais par un changement de famille. `[ASSUMPTION]` La famille est Inter, auto-hébergée, avec la pile système en repli : le choix exact reste à confirmer (licence libre, poids réduit pour NFR-4).

- `{typography.display-lg}` : le titre de la page (nom du modèle, du morceau, du musicien), ramené à `{typography.display-lg-mobile}` sur téléphone.
- `{typography.headline-md}` : les titres de section (« Apparitions », « Modèles en vedette »).
- `{typography.card-title}` : le titre des cartes typographiques. Il est très gras, avec un interlignage serré, et peut aller jusqu'à trois lignes avant troncature.
- `{typography.body-lg}` : l'anecdote et l'article du modèle, sur une colonne de lecture d'au plus `{spacing.reading-max}`.
- `{typography.body-md}` : le texte d'interface courant.
- `{typography.label-caps}` : les surtitres (« Gibson · Guitare électrique · depuis 1952 »).
- `{typography.caption}` : les métadonnées, les badges du back-office, les crédits photo et les sources.

Les titres de morceaux et d'albums s'affichent en italique dans le texte courant, selon l'usage typographique français. Ils restent en romain dans les titres et les cartes.

## Layout & Spacing

La grille de base est de `{spacing.unit}`. Le contenu tient dans `{spacing.content-max}`, centré, avec des marges de `{spacing.margin-desktop}` sur ordinateur et de `{spacing.margin-mobile}` sur téléphone.

- **Grilles de cartes** : 5 à 6 colonnes sur grand écran, 3 sur tablette, et un défilement horizontal de cartes à 2,5 colonnes visibles sur téléphone.
- **Pages de détail** (modèle, morceau, apparition) : un en-tête avec l'image ou la carte typographique à gauche et le titre à droite, puis le texte éditorial dans une colonne de lecture, puis la tracklist pleine largeur.
- **Lecteur** : le bas de la page réserve toujours la hauteur du lecteur quand il est ouvert, pour que rien ne passe dessous. Sur ordinateur, la barre est volontairement **plus haute qu'une barre de streaming classique**, car elle porte une vraie fenêtre vidéo : c'est une signature assumée du site. La hauteur exacte dépend de la taille minimale imposée par YouTube, fixée en architecture.

## Elevation & Depth

La profondeur vient d'abord des tons : des surfaces blanches posées sur le fond gris. Les filets `{colors.outline-variant}` séparent l'en-tête, la barre d'onglets et le lecteur.

Il n'y a que deux ombres :
- **La vignette vidéo flottante sur mobile** : `0 8px 24px rgba(18, 13, 17, 0.18)`, pour qu'elle se détache du contenu qui défile dessous.
- **Les modales** : une ombre équivalente, avec un voile `rgba(18, 13, 17, 0.5)`.

Les cartes n'ont pas d'ombre au repos. Au survol, sur ordinateur, elles se soulèvent légèrement (ombre faible et translation de 2 px).

## Shapes

Les arrondis sont doux, sans aller jusqu'à la pilule.
- `{rounded.md}` (8 px) : les cartes, les images et le visuel de remplacement.
- `{rounded.DEFAULT}` (6 px) : les boutons et les champs.
- `{rounded.sm}` (4 px) : les badges du back-office.
- `{rounded.lg}` (12 px) : les modales et le lecteur flottant mobile.
- `{rounded.full}` : uniquement pour les boutons ronds (écoute, lecture/pause, flèches du carrousel).

## Components

Références visuelles : [mockups/key-apparition-desktop.html](mockups/key-apparition-desktop.html) (page apparition et `player-bar`), [mockups/key-apparition-mobile.html](mockups/key-apparition-mobile.html) (`tab-bar` et `player-mobile`, réduit puis déplié), [mockups/key-accueil.html](mockups/key-accueil.html) (carrousel, `card-model`, `card-typographic`), [mockups/key-liste-instruments.html](mockups/key-liste-instruments.html) (filtre en puces), [mockups/key-musicien.html](mockups/key-musicien.html) et [mockups/key-artiste.html](mockups/key-artiste.html) (`tracklist-row` et ses états).

- **En-tête (`header`)** : sur ordinateur, le logo à gauche et les cinq entrées en ligne (Instruments, Marques, Morceaux, Artistes, Musiciens). L'entrée active est en `{colors.on-surface}` et en gras, les autres en `{colors.on-surface-variant}`.
- **Barre d'onglets (`tab-bar`)** : sur mobile, cinq onglets fixes en bas, chacun avec une icône et son libellé. L'onglet actif est en `{colors.primary}`. Chaque cible fait au moins `{spacing.tap-min}`.
- **Bouton d'écoute (`button-listen`)** : un rond en `{colors.primary}` avec un triangle blanc, de `{spacing.tap-min}`. Il apparaît sur chaque ligne de tracklist et sur la page d'apparition. Pendant que l'apparition joue, il devient un indicateur « en cours » (trois barres animées, figées si le visiteur a demandé moins de mouvement).
- **Carte modèle (`card-model`)** : la photo de l'instrument au format portrait 3:4, puis le nom en `{typography.headline-sm}` et la marque et le type en `{typography.caption}`. Si la photo n'a pas de crédit ou de licence renseignés, un visuel neutre la remplace (FR-27).
- **Carte typographique (`card-typographic`)** : un carré, avec un aplat tiré de la palette des cartes et le titre en `{typography.card-title}` aligné en bas à gauche. Un surtitre `{typography.label-caps}` indique la nature du contenu (« Morceau », « Artiste », « Musicien »). Les cartes de marque utilisent le logo ou la photo de la marque quand les droits le permettent, sinon une carte typographique.
- **Ligne de tracklist (`tracklist-row`)** : de gauche à droite, le bouton d'écoute, le titre du morceau, la ligne « artiste · musicien · version », puis un chevron vers la page d'apparition. Sur la page d'un morceau, la colonne « morceau » est remplacée par le modèle. La tracklist n'a **pas de colonne Sources** : les sources se lisent sur la page de l'apparition.
- **Mention d'attribution (`unsourced-note`)** : pour une apparition sans source, à l'emplacement de la liste des sources, une phrase en `{typography.body-md}` et `{colors.on-surface-variant}`, sans badge ni couleur d'alerte. Le lien « Apporter une précision » la suit.
- **Badge d'état (`badge-status`)** : dans le back-office uniquement, « Brouillon » ou « Publié ».
- **Appel de note (`footnote-ref`)** : un chiffre en exposant entre crochets, en `{colors.primary}`, qui renvoie vers la liste des sources en bas de l'anecdote.
- **Lecteur, ordinateur (`player-bar`)** : une barre pleine largeur, ancrée en bas. Elle contient, de gauche à droite : la fenêtre vidéo YouTube, sur fond `{colors.video-backdrop}` ; la miniature de l'instrument (ou des instruments, en liste horizontale) ; le titre du morceau, l'interprète et les modèles, chacun cliquable ; la barre de progression ; le bouton lecture/pause en `{colors.on-surface}` ; le bouton de fermeture.
- **Lecteur, mobile (`player-mobile`)** : une vignette vidéo flottante collée à une mini-barre (titre, miniature de l'instrument, lecture/pause, fermeture), posée au-dessus de la barre d'onglets. Un toucher la déplie en panneau complet. La taille de la vignette est fixée en architecture (contrainte YouTube).
- **Visuel de remplacement (`unavailable-visual`)** : un aplat `{colors.surface-sunken}` au format de la fenêtre vidéo, avec une icône de note barrée et le message de FR-19 en `{typography.body-md}`.
- **Modale (`modal`)** : utilisée pour « Apporter une précision ». Elle est centrée sur ordinateur et prend la forme d'une feuille montant du bas sur mobile.
- **Lien « Apporter une précision »** : un simple lien texte en `{typography.caption}`, couleur `{colors.on-surface-variant}`, souligné, placé sous la liste des sources. Ce n'est jamais un bouton : l'action principale de la page reste l'écoute, puis « Partager ».
- **Toast (`toast`)** : un bandeau sombre et bref, en bas de l'écran au-dessus du lecteur. Il sert à « Lien copié » et à la confirmation d'envoi d'une précision.
- **Flèches du carrousel (`carousel-arrow`)** : des ronds blancs cerclés, de chaque côté du carrousel de l'accueil.
- **Champs (`input`)** : un cadre `{colors.outline}`, qui passe en `{colors.on-surface}` au focus et en `{colors.error}` en cas d'erreur, avec un message sous le champ.
- **Pied de page** : une bande `{colors.surface}` avec des liens en `{typography.caption}` : à propos du projet, code source (MIT, NFR-6), vie privée (NFR-8), crédits photos (FR-27).
- **Back-office** : il reprend la même charte (fond, surfaces, typographie, boutons, champs). Les alertes de vidéos indisponibles et de nouveaux signalements utilisent `admin-alert`. Les états de publication s'affichent avec `badge-status`.

## Do's and Don'ts

| À faire | À éviter |
|---|---|
| Réserver le rouge brique aux actions et à l'état « en cours ». | Utiliser le rouge pour décorer. |
| Dire l'absence de source par une phrase calme, sur la page de l'apparition. | Répéter « Non sourcée » dans les listes, ou le mettre en couleur. |
| Laisser la photo de l'instrument être la seule image du site. | Ajouter des pochettes, des portraits ou des visuels d'illustration aux morceaux et aux musiciens. |
| Garder une couleur d'aplat stable pour chaque carte typographique. | Tirer la couleur au hasard à chaque affichage. |
| Toujours montrer la fenêtre vidéo quand le lecteur est ouvert. | Une barre purement audio qui masque la vidéo (FR-14). |
| Afficher le crédit et la licence sous chaque photo. | Publier une photo sans crédit : le visuel neutre la remplace. |
| Le thème clair, partout. | Un mode sombre, même automatique. |
| Des boutons d'action sobres et pleins. | Des boutons d'achat, des logos de marchands ou des bandeaux sponsorisés. |
