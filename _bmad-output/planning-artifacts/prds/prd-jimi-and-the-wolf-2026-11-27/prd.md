---
title: "PRD : Jimi and the Wolf"
status: final
created: 2026-11-27
updated: 2026-11-27
---

# PRD : Jimi and the Wolf

## 0. Objet du document

Ce PRD transforme le [product brief](../../briefs/brief-jimi-and-the-wolf-2026-11-26/brief.md) en exigences testables pour la v1. Il sert d'entrée à l'UX, à l'architecture, puis au découpage en epics et stories. Les termes du domaine sont définis dans le glossaire (§3) et employés tels quels partout ailleurs. Les exigences fonctionnelles (FR) et transverses (NFR) sont numérotées globalement. Chaque fonctionnalité indique les parcours (UJ) ou les critères de réussite (SM) qu'elle réalise. La recherche concurrentielle, l'esquisse du modèle de domaine, les points destinés à l'UX et les idées pour la v2 sont dans l'[addendum](addendum.md). Le contexte technique hérité de la v0 est dans l'addendum du brief.

## 1. Vision

Entre musiciens, une question revient sans cesse : « sur quoi il joue, là ? » Les réponses existent, mais elles sont éparpillées, rarement sourcées et toujours séparées du son. Le nom du projet est un clin d'œil à *Pierre et le Loup* de Prokofiev, où chaque personnage est un instrument.

Jimi and the Wolf relie des modèles d'instruments iconiques aux passages de morceaux célèbres où on les entend. Le visiteur entre par un modèle, une marque, un morceau, un interprète ou un musicien. Il lit une anecdote sourcée, puis écoute le passage au moment exact où l'instrument sonne. Le lecteur reste actif pendant que le visiteur explore, et le visiteur peut partager un passage précis avec un autre musicien ou un élève.

La valeur tient au contenu : la preuve sonore, le détail qui corrige l'idée reçue, et le regard d'un musicien professionnel, sources à l'appui. La recherche concurrentielle confirme qu'aucun site étudié ne réunit le passage, la source et l'écoute au timecode (voir l'addendum).

À terme, si la collection prend, le site s'ouvre aux amis musiciens, puis à tous les instruments : des contributeurs rédigent sous modération et les membres commentent. La v1 n'en construit rien (§7.2), mais elle ne doit pas l'empêcher (NFR-11).

### Ligne éditoriale

Le contenu est le produit. Chaque apparition et chaque article de modèle respecte ces règles :

- **Nommer les versions réellement jouées**, avec leur année et leur contexte (époque, album).
- **Sourcer autant que possible** qui a joué quoi, et sur quel enregistrement : un lien, ou une référence à un documentaire, une biographie, une interview. Ce qui n'est pas sourcé est indiqué comme tel (FR-10).
- **Privilégier l'anecdote qui surprend**, et corriger les légendes plutôt que de les répéter.
- **Le ton d'un musicien qui parle à d'autres musiciens.**

## 2. Utilisateurs

### 2.1 Ce qu'ils viennent chercher

- **Musiciens curieux du matériel**, guitaristes en premier : trouver comment le son d'un morceau qu'ils travaillent a été obtenu.
- **Professeurs de musique** : montrer un passage précis à un élève.
- **Mélomanes curieux** : découvrir l'histoire des instruments.
- **L'auteur** : publier et maintenir les apparitions seul, sans friction.
- **Curieux de la démarche** (responsables techniques, collègues, apprenants) : comprendre la démarche spec-driven en quelques minutes.

### 2.2 Parcours utilisateurs

#### UJ-1 : Du musicien au modèle, puis de modèle en modèle

*Léa, 34 ans, joue de la guitare en amateur depuis dix ans. En ce moment, elle travaille Pink Floyd.*

1. Léa tape « David Gilmour » dans un moteur de recherche et tombe sur la **page musicien** de Gilmour.
2. Elle y voit ses apparitions, dont plusieurs morceaux de Pink Floyd. Elle peut lancer l'écoute dès cette page.
3. Elle ouvre *Another Brick in the Wall pt. 2*. La **page morceau** montre d'abord la ou les anecdotes et les modèles associés.
4. Elle lance l'écoute du solo. Le lecteur démarre au timecode.
5. Elle découvre que ce solo a été joué sur une Les Paul, pas sur la Strat qu'elle attendait. Elle ouvre la **page modèle**. La lecture continue.
6. La page Les Paul liste d'autres apparitions : Jimmy Page, Slash, Billy Gibbons. Elle en écoute une directement, ou rebondit vers un autre musicien.
7. Le maillage l'emmène de page en page. Elle finit par **partager le passage** du solo avec un ami.

#### UJ-2 : Un prof envoie un solo à son élève

*Marc donne des cours de guitare. Son élève Inès, 16 ans, découvre le rock des années 70.*

1. Pendant qu'il prépare son cours, Marc retrouve l'apparition de la Les Paul dans le solo d'*Another Brick in the Wall pt. 2*.
2. Il copie le lien de cette **apparition** et l'envoie à Inès par le canal de son choix. Il peut aussi partager l'URL d'une page de façon classique.
3. Dans la messagerie, l'aperçu du lien montre le modèle, le titre du morceau et l'interprète.
4. Inès ouvre le lien sur son téléphone. Elle voit tout de suite de quelle apparition il s'agit.
5. La lecture ne démarre pas toute seule. Inès lance la lecture, qui démarre au timecode.
6. Inès reste et explore, comme Léa.

#### UJ-3 : Jef saisit une apparition

*Jef, guitariste professionnel, est l'unique auteur du site en v1.*

1. Jef s'installe avec ses notes, ses idées et un lien YouTube.
2. Il part le plus souvent du **modèle** : il ouvre la fiche Les Paul dans le back-office, ou la crée.
3. Il ajoute une **apparition** à ce modèle. Il la rattache à un **morceau**, à son **interprète** et au **musicien**, qu'il crée à la volée s'ils n'existent pas encore.
4. Il colle le lien de partage YouTube « à partir de t ». Le back-office en déduit la vidéo et le timecode de début.
5. Il ajoute une ou plusieurs sources. S'il n'en a pas, l'apparition sera affichée comme non sourcée.
6. L'apparition reste en **brouillon**. Jef la prévisualise telle que les visiteurs la verront.
7. Il **publie**. L'apparition s'affiche sur les pages du modèle, du morceau, de l'interprète et du musicien.

#### UJ-4 : La vidéo a disparu

*Six mois plus tard, Inès rouvre le lien de Marc. Entre-temps, la vidéo YouTube a été retirée.*

1. Le site détecte que la vidéo n'est plus disponible. Jef est prévenu dans le back-office et par mail.
2. Inès arrive sur la page. L'anecdote, le modèle, le morceau et le musicien restent lisibles.
3. À la place du lecteur, elle voit un visuel de remplacement et le message « Contenu non disponible, une mise à jour est en cours ».
4. Jef trouve un lien de remplacement et met à jour l'apparition. L'écoute redevient possible.

#### UJ-5 : Découvrir le site depuis l'accueil

*Thomas, bassiste, voit passer sur un réseau social une publication de Jef qui présente le projet. Il clique par curiosité.*

1. Sur la **page d'accueil**, une courte présentation lui explique le projet.
2. Il voit 5 à 10 **modèles en vedette**, une section de **morceaux en vedette** et la liste des **marques**.
3. Il clique sur Fender. La **page marque** présente la marque et liste ses modèles présents sur le site.
4. Il ouvre la liste des modèles et la filtre sur les basses.
5. Il ouvre une basse qui l'intrigue, puis enchaîne comme Léa.

## 3. Glossaire

- **Statut** : l'état de publication d'un modèle, d'une marque ou d'une apparition, soit **brouillon** (visible de l'auteur seul), soit **publié** (visible des visiteurs).
- **Modèle** : un modèle d'instrument, par exemple la Gibson Les Paul. Il a sa page (appelée « instrument » dans l'interface), qui porte son **article** : le texte qui présente le modèle et cite les versions réellement jouées. Il appartient à une marque et à un type d'instrument. Il a de zéro à plusieurs apparitions. Il est en brouillon ou publié.
- **Marque** : le fabricant d'un modèle, par exemple Gibson ou Fender. Elle a sa page. Une marque a un ou plusieurs modèles. Elle est en brouillon ou publiée.
- **Type d'instrument** : la famille d'un modèle (guitare électrique, guitare acoustique, basse, batterie, clavier, autre). Il sert de filtre.
- **Morceau** : un morceau enregistré, par exemple *Another Brick in the Wall pt. 2*. Il a un interprète et de zéro à plusieurs apparitions.
- **Interprète** : le groupe ou l'artiste solo qui signe un morceau, par exemple Pink Floyd. Il a sa page. Il n'est pas lié directement à un modèle : sa page en déduit les modèles à partir des apparitions de ses morceaux.
- **Musicien** : la personne qui joue l'instrument dans une apparition, par exemple David Gilmour. Elle a sa page. Pour un artiste solo, l'interprète et le musicien désignent la même personne.
- **Apparition** : l'unité centrale du site. Elle relie un modèle à un passage d'un morceau, joué par un musicien. Elle porte l'anecdote, la version de l'instrument, l'enregistrement s'il est connu, au plus une vidéo avec son timecode, et de zéro à plusieurs sources. Elle est en brouillon ou publiée. Elle existe indépendamment de sa vidéo : une apparition sans vidéo, ou dont la vidéo est indisponible, reste une apparition.
- **Passage** : le moment d'un morceau où l'on entend le modèle, par exemple un solo. Il commence au timecode.
- **Anecdote** : le texte de l'auteur qui raconte une apparition.
- **Version** : la précision sur l'instrument joué dans une apparition (année, finition, exemplaire nommé), par exemple « Goldtop de 1955 ».
- **Enregistrement** : la précision facultative, en texte libre, sur l'enregistrement où l'on entend l'apparition, par exemple « studio, *The Wall*, 1979 » ou « live à Pompéi, 1972 ». Elle aide à départager des sources contradictoires.
- **Source** : la référence qui étaie une apparition (lien, interview, documentaire, biographie). Une apparition sans source est dite **non sourcée**.
- **Signalement** : une correction ou une précision envoyée par un visiteur sur une apparition (FR-28).
- **Vidéo** : la vidéo YouTube qui permet d'écouter une apparition. Une apparition a zéro ou une vidéo, remplaçable. Une vidéo est **indisponible** quand le lecteur intégré ne peut plus la lire : supprimée, rendue privée, ou intégration désactivée par son propriétaire. Sinon, elle est disponible.
- **Timecode** : l'instant de début du passage dans la vidéo. Il n'y a pas de fin de passage.
- **Lecteur** : le lecteur intégré, persistant pendant la navigation. Il montre la vidéo dans une fenêtre visible.
- **Vedette** : un repère posé à la main par l'auteur sur un modèle ou un morceau, pour la page d'accueil.
- **Auteur** : la personne qui rédige et publie dans le back-office. En v1, c'est Jef seul.
- **Visiteur** : toute personne qui consulte le site, sans compte.

## 4. Fonctionnalités

### 4.1 Pages du catalogue

Le site est un maillage de pages qui se renvoient les unes aux autres (référencement et URL : NFR-1, NFR-5).

**Réalise :** UJ-1, UJ-5.

#### FR-1 : Page modèle
Le visiteur consulte la page d'un modèle. Elle affiche l'article du modèle, qui le présente et cite les versions réellement jouées avec leur année et leur contexte (voir la ligne éditoriale). Elle affiche aussi sa marque, son type d'instrument, sa période de production, son image, et la liste de ses apparitions publiées, chacune avec le musicien, le morceau, l'interprète et la version (écoute : FR-12).
- Chaque apparition listée renvoie vers le morceau, le musicien et l'interprète.

#### FR-2 : Page marque
Le visiteur consulte la page d'une marque : présentation de la marque et liste de ses modèles présents sur le site.

#### FR-3 : Page morceau
Le visiteur consulte la page d'un morceau. Elle montre d'abord la ou les anecdotes et les modèles associés, puis l'interprète, l'année et l'album du morceau (écoute : FR-12). Le genre n'est pas affiché.

#### FR-4 : Page interprète
Le visiteur consulte la page d'un interprète : ses morceaux présents sur le site, ses musiciens, et les modèles déduits des apparitions de ses morceaux (écoute : FR-12).

#### FR-5 : Page musicien
Le visiteur consulte la page d'un musicien : ses apparitions publiées, tous interprètes confondus, et les modèles qu'il joue (écoute : FR-12).

#### FR-6 : Listes du catalogue
Le visiteur parcourt la liste des modèles, des marques, des morceaux, des interprètes et des musiciens.
- La liste des modèles se filtre par type d'instrument. Le filtre actif figure dans l'URL, qui peut être partagée.
- Le visiteur réinitialise le filtre en une seule action.

**Hors périmètre :** filtre des morceaux par genre (la frontière entre rock et blues est trop poreuse).

#### FR-7 : Page d'accueil
Le visiteur voit une présentation succincte du projet, de 5 à 10 modèles en vedette, une sélection de morceaux en vedette et la liste des marques.

#### FR-8 : Règles de visibilité
Seuls les contenus publiés sont visibles des visiteurs.
- Un modèle ou une marque a son propre statut, brouillon ou publié. Publié, il a sa page et figure dans les listes, même sans apparition. Une page modèle sans apparition affiche « Aucune apparition pour l'instant ».
- Un morceau, un interprète ou un musicien n'a de page et ne figure dans les listes qu'à partir de sa première apparition publiée, qu'elle ait une vidéo ou non.

### 4.2 Apparitions et sources

L'apparition est l'unité éditoriale. Sa crédibilité tient aux sources.

**Réalise :** UJ-1, UJ-2, UJ-3.

#### FR-9 : Contenu d'une apparition
Une apparition affiche l'anecdote, le modèle, la version, l'enregistrement s'il est renseigné, le musicien, le morceau, l'interprète et ses sources.

#### FR-10 : Apparition non sourcée
Une apparition sans source affiche clairement qu'il s'agit d'une attribution de l'auteur, non sourcée.

#### FR-11 : Lien vers une apparition
Chaque apparition a une URL qui l'identifie sans ambiguïté : le visiteur qui l'ouvre voit tout de suite de quel modèle, de quel passage et de quel morceau il s'agit. La forme de cet accès direct reste à trancher en UX (question ouverte 1, §10).
- Si l'apparition est dépubliée ou supprimée, l'ouverture de son lien affiche « Cette apparition n'est plus disponible », avec des liens vers le modèle et le morceau quand ils restent visibles.

### 4.3 Écoute

**Réalise :** UJ-1, UJ-2.

#### FR-12 : Lancer l'écoute
Le visiteur lance l'écoute d'une apparition depuis toute page qui l'affiche (modèle, morceau, interprète, musicien), et depuis l'accès direct à l'apparition par son lien (FR-11). La lecture démarre au timecode.
- Une nouvelle écoute remplace celle en cours.

#### FR-13 : Jamais de lecture automatique
Aucune lecture ne démarre sans action du visiteur, y compris à l'ouverture d'un lien partagé.

#### FR-14 : Lecteur persistant
Le lecteur reste visible et la lecture continue pendant la navigation entre les pages du site.
- Le lecteur montre la vidéo dans une fenêtre visible, comme l'exigent les conditions d'utilisation de YouTube : pas de barre purement audio qui cache la vidéo. La taille minimale et les règles exactes sont à vérifier en architecture.
- Le lecteur affiche le morceau, l'interprète et le ou les modèles de l'apparition en cours, avec un lien vers chacun.
- Le visiteur peut mettre en pause et reprendre. L'état du bouton lecture/pause reflète l'état de la lecture, et une barre de progression avance en temps réel.
- Fermer le lecteur arrête la lecture et masque le lecteur.
- Si la vidéo échoue à se charger, le lecteur affiche le message de FR-19 et l'échec déclenche la détection (FR-17).

### 4.4 Partage

**Réalise :** UJ-2.

#### FR-15 : Partager une apparition
Le visiteur copie le lien d'une apparition, ou utilise le partage natif de son appareil, pour l'envoyer par le canal de son choix.

#### FR-16 : Aperçu de lien
Le lien d'une apparition produit un aperçu riche dans les messageries et réseaux sociaux : modèle, titre du morceau, interprète et image du modèle. Les autres pages publiques produisent aussi un aperçu.

### 4.5 Vidéo indisponible

**Réalise :** UJ-4.

#### FR-17 : Détection
Le système détecte qu'une vidéo est devenue indisponible de deux façons : par une vérification au moins quotidienne et quand le lecteur échoue à la charger.

#### FR-18 : Alerte à l'auteur
L'auteur est prévenu de chaque vidéo devenue indisponible, dans le back-office et par mail.

#### FR-19 : Apparition sans écoute possible
Quand une apparition n'a pas de vidéo, ou que sa vidéo est indisponible, elle reste publiée et sa page reste lisible (anecdote, modèle, morceau, musicien, sources). Le bouton d'écoute laisse place à un visuel de remplacement et à un message :
- vidéo indisponible : « Contenu non disponible, une mise à jour est en cours » ;
- pas encore de vidéo : « Écoute bientôt disponible ».

### 4.6 Back-office

Un espace d'édition réservé à l'auteur.

**Réalise :** UJ-3, UJ-4.

#### FR-20 : Accès réservé
Seul l'auteur, authentifié, accède au back-office.

#### FR-21 : Gestion du catalogue
L'auteur crée, modifie et supprime les modèles, marques, morceaux, interprètes, musiciens et apparitions.
- Depuis une apparition, il crée à la volée le morceau, l'interprète ou le musicien qui manque.

#### FR-22 : Saisie de la vidéo et du timecode
L'auteur colle un lien de partage YouTube. Le back-office en déduit la vidéo et le timecode de début, que l'auteur peut corriger. La vidéo est facultative : une apparition peut être publiée sans vidéo, et en recevoir une plus tard.

#### FR-23 : Sources
L'auteur ajoute, modifie ou retire les sources d'une apparition, qui peut en avoir zéro, une ou plusieurs.

#### FR-24 : Brouillon, prévisualisation, publication
Les apparitions, les modèles et les marques sont créés en brouillon. L'auteur les prévisualise tels qu'ils apparaîtront aux visiteurs, puis les publie ou les dépublie.

#### FR-25 : Remplacement de vidéo
L'auteur remplace la vidéo d'une apparition sans la recréer. Une fois la vidéo remplacée, l'écoute redevient possible.

#### FR-26 : Mise en vedette
L'auteur met un modèle ou un morceau en vedette, ou l'en retire.

#### FR-27 : Images, crédits et texte alternatif
L'auteur associe des images aux modèles et aux marques, avec leur crédit et leur licence, affichés aux visiteurs. Il peut renseigner un texte alternatif : sans lui, l'image est traitée comme décorative.
- Une image dont le crédit ou la licence n'est pas renseigné n'est jamais publiée : un visuel neutre la remplace.
- Les morceaux, interprètes et musiciens n'ont pas d'image en v1 (pochettes et portraits sont protégés) : ils affichent un visuel neutre.

### 4.7 Retours des visiteurs et mesure

Ce qui permet d'observer les critères de réussite.

**Réalise :** SM-1, SM-2.

#### FR-28 : Signaler une précision
Depuis une apparition, le visiteur ouvre un formulaire pour signaler une correction ou une précision. Le formulaire est prérempli avec l'apparition concernée. L'adresse mail du visiteur est facultative.
- L'auteur consulte les signalements dans le back-office et en est prévenu par mail.
- Le formulaire est protégé contre le spam et les abus (voir NFR-7), sans CAPTCHA visuel qui nuirait à l'accessibilité.

#### FR-29 : Mesure d'audience
Le système mesure la fréquentation des pages, l'usage du bouton de partage et les visites arrivées par un lien d'apparition partagé, sans cookie ni donnée personnelle (solution de type Plausible ou Matomo sans cookies). L'auteur consulte ces mesures.
- Le lien copié par le bouton de partage porte un marqueur non personnel, qui permet de compter les visites arrivées par un lien partagé.

## 5. Exigences transverses

#### NFR-1 : Référencement
Chaque page publique est indexable par les moteurs de recherche : contenu rendu sans dépendre de l'exécution de JavaScript par le robot, titre et description propres à chaque page, plan du site.

#### NFR-2 : Accessibilité
Le site vise la conformité au RGAA 4.1, soit l'équivalent de WCAG 2.1 AA. Aucune lecture automatique (FR-13). Règle A11Y-01 de la v0 : une image est décorative (`alt=""`) par défaut, informative quand l'auteur renseigne un texte alternatif (FR-27).

#### NFR-3 : Mobile
Toutes les pages publiques sont utilisables sur téléphone, y compris le lecteur.

#### NFR-4 : Performance
Score Lighthouse supérieur à 90 sur les pages publiques, mesuré sur mobile, dans les quatre catégories : performance, accessibilité, bonnes pratiques et SEO. Le lecteur YouTube n'est chargé qu'à la première action d'écoute du visiteur, ce qui sert aussi FR-13.

#### NFR-5 : URL
Chaque page publique a une URL stable et lisible. Le schéma d'URL est harmonisé pour toutes les entités : la v0 mélangeait `/instruments` et `/?type=…`. Quand l'auteur renomme un contenu, son ancienne URL redirige définitivement vers la nouvelle, pour que les liens partagés restent valides.

#### NFR-6 : Open source
Le code est publié sous licence MIT, avec un README et un guide de contribution.

#### NFR-7 : Sécurité
Les secrets ne sont jamais versionnés. Accès au back-office : FR-20. Le formulaire de signalement (FR-28) est la seule saisie publique : ses entrées sont validées et nettoyées, sa fréquence d'envoi est limitée, il est protégé contre le spam, et son contenu n'est jamais affiché tel quel sans échappement.

#### NFR-8 : Vie privée
Aucun cookie non essentiel : le site n'affiche donc pas de bandeau de consentement. Les données du formulaire de signalement sont limitées au nécessaire et conformes au RGPD (finalité affichée, durée de conservation, suppression possible).

#### NFR-9 : Erreurs
Une URL inconnue affiche une page « introuvable » qui propose de revenir à l'accueil et aux listes du catalogue. Une indisponibilité temporaire du site affiche un message d'erreur explicite, jamais une page blanche.

#### NFR-10 : Langue
En v1, le site est uniquement en français.

#### NFR-11 : Ouverture à plusieurs auteurs
La v1 n'a qu'un auteur, mais ni le modèle de données ni l'authentification ne doivent empêcher d'accueillir plus tard plusieurs auteurs et un circuit de modération (voir la vision, §1).

## 6. Ce que le produit n'est pas

- Pas une base exhaustive du matériel des musiciens : chaque apparition est choisie et rédigée.
- Pas un hébergeur audio : l'écoute passe par YouTube.

## 7. Périmètre de la v1

### 7.1 Inclus
- Les pages modèle, marque, morceau, interprète et musicien, leurs listes, la page d'accueil, et l'accès direct à une apparition par son lien (sa forme est à trancher en UX, question ouverte 1, §10).
- Le lecteur persistant qui démarre au timecode.
- Le partage d'une apparition, avec un aperçu de lien.
- La détection des vidéos indisponibles, l'alerte et l'état dégradé.
- Le back-office pour un auteur unique.
- Le formulaire « signaler une précision » et la mesure d'audience sans cookies.
- 50 apparitions publiées au lancement, guitares surtout.

### 7.2 Exclu
- Plateforme communautaire : comptes publics, contributions, modération et commentaires, en v2.
- Appel à précisions de la communauté à partir des sources : en v2.
- Bascule automatique vers une vidéo de secours : on ne trouve pas toujours plusieurs vidéos d'un même passage. Cela remplace la piste « plusieurs sources possibles par passage » du brief.
- Fin de passage : seul le début compte.
- Filtre des morceaux par genre.
- Site marchand : ni affiliation, ni publicité, ni sponsoring. L'affiliation est une idée pour la v2, en tension avec le caractère non commercial (voir l'addendum).
- Recherche dans le site : avec 50 apparitions, les listes et le maillage suffisent. À reconsidérer au-delà de 150 à 200 apparitions.
- Images des morceaux, interprètes et musiciens (pochettes, portraits).
- Version dans une autre langue que le français.
- SSO, historique et reprise de lecture.
- Promesse de publication régulière.

## 8. Critères de réussite

Il n'y a pas d'objectif d'audience. La réussite se lit à des signaux observables.

**Principaux**
- **SM-1 Partages spontanés** : des musiciens et des élèves partagent des liens vers des apparitions. Observé par la mesure d'audience : usage du bouton de partage et visites arrivées par un lien d'apparition. Valide FR-11, FR-15, FR-16, FR-29.
- **SM-2 Corrections extérieures** : des musiciens extérieurs au cercle de l'auteur signalent des corrections ou des précisions par le formulaire. Observé par l'auteur, qui repère les signalements venus de personnes qu'il ne connaît pas. Valide FR-28.
- **SM-3 Lancement** : 50 apparitions publiées. Valide FR-21 à FR-24.

**Secondaire**
- **SM-4 Lisibilité du dépôt** : un responsable technique, un collègue ou un apprenant comprend le dépôt et la démarche spec-driven (BMAD) en quelques minutes, grâce au README et aux artefacts de planification versionnés. Valide NFR-6.

**À ne pas optimiser**
- **SM-C1 Volume d'audience** : le trafic n'est pas un objectif. Contrebalance SM-1.
- **SM-C2 Nombre d'apparitions au détriment des sources** : atteindre 50 ne justifie pas de multiplier les apparitions non sourcées. Contrebalance SM-3.

## 9. Risques

- **Charge éditoriale.** Les 50 apparitions sont le chemin critique, plus que le code. Le temps de rédaction d'une apparition n'est pas encore estimé. SM-C2 protège la qualité face à cette pression.
- **Dépendance à YouTube.** Risque accepté, traité par atténuation : détection des vidéos indisponibles (FR-17), alerte (FR-18), page utile sans le son (FR-19) et remplacement manuel (FR-25).
- **Droits des images.** Le caractère non commercial du projet ne dispense pas de respecter les droits du photographe. Voir la question ouverte 2 (§10).

## 10. Questions ouvertes

1. Vers quelle page mène le lien d'une apparition : une page propre, le morceau, ou le modèle avec l'apparition mise en avant ? À trancher en UX.
2. Droits des photos : quelles options retenir (photos personnelles, licence libre, autorisation écrite ; voir l'addendum du brief) ? Responsable : Jef, avant le lancement. En attendant, la règle de repli de FR-27 s'applique.
