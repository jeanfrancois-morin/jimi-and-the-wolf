# PRD Quality Review — Jimi and the Wolf

## Overall verdict

Le PRD tient bien. Il a une thèse claire (le contenu : passage, source et écoute au timecode) et un glossaire solide. Les exclusions sont motivées, et les contre-métriques sont nommées. La longueur convient à un projet personnel. Les risques se concentrent sur trois points. D'abord, l'existence d'une « page apparition » est à la fois incluse dans le périmètre et laissée ouverte (Q1). Ensuite, le cycle de vie des liens partagés n'est pas traité (dépublication, suppression), alors que tout SM-1 repose dessus. Enfin, deux questions ouvertes (Q2, Q3) n'ont ni propriétaire ni échéance, alors qu'elles touchent le modèle de domaine et le lancement. Rien n'est bloquant pour l'UX, mais il faut les régler avant l'architecture et les stories.

## Decision-readiness — adequate

Les décisions sont formulées comme des décisions, et la plupart disent ce qu'elles écartent. Par exemple, le filtre par genre est retiré (FR-6 : « la frontière entre rock et blues est trop poreuse »). La bascule automatique vers une vidéo de secours est écartée (§7.2), et le PRD dit explicitement ce qu'elle remplace dans le brief. Il n'y a pas de fin de passage (glossaire « Timecode », §7.2). La tension entre affiliation et caractère non commercial est nommée honnêtement (§7.2, addendum « Idées pour la v2 »).

Les faiblesses portent sur la propriété des questions ouvertes. Q1 est bien attribuée (« À trancher en UX »). Q2 et Q3 n'ont ni propriétaire ni moment de décision. Le PRD ne contient aucun `[NOTE FOR PM]`. Le coût de la distinction entre interprète et musicien n'est noté que dans l'addendum (« ajoute des entités au système et en base »), alors que c'est le choix de domaine le plus structurant du PRD.

### Findings
- **high** Q2 (précision de l'enregistrement) sans propriétaire (§9, Q2) — La question touche directement le modèle de domaine : un champ de l'apparition, ou une entité « enregistrement » entre morceau et apparition. Elle touche aussi l'URL et l'aperçu (FR-11, FR-16) et la saisie (UJ-3). La laisser ouverte sans dire qui tranche et quand, c'est risquer que l'architecture la tranche par défaut. *Fix :* attribuer Q2 à l'architecture, avec une option par défaut (par exemple un champ texte libre facultatif « enregistrement » sur l'apparition), ou la trancher maintenant.
- **high** Q3 (droits des photos) sans propriétaire, alors qu'elle bloque le lancement (§9, Q3) — Le PRD dit « avant publication ». Pourtant, FR-1, FR-7, FR-16 (image de l'aperçu) et FR-27 supposent des images, et SM-3 vise 50 apparitions publiées. Si la réponse est « pas de photos de marque », FR-16 et FR-27 changent. *Fix :* nommer un propriétaire (l'auteur) et une échéance (avant le début des epics qui touchent aux images). Prévoir aussi un repli explicite : visuel générique par type d'instrument si aucune image n'est disponible.
- **medium** Le coût de l'arbitrage interprète/musicien n'apparaît pas dans le PRD (§3 « Interprète », « Musicien » ; addendum, dernier paragraphe du modèle de domaine) — C'est un vrai compromis : précision éditoriale (UJ-1 part du musicien Gilmour) contre complexité. Il n'est mentionné qu'en passant, dans l'addendum. *Fix :* une phrase en §3 ou §7 qui assume le choix et ce qu'il coûte, avec un renvoi vers les deux points laissés à l'architecture.

## Substance over theater — strong

La vision est propre au produit et ne pourrait pas servir à un autre PRD : « la preuve sonore, le détail qui corrige l'idée reçue ». La revendication de différenciation s'appuie sur la recherche (addendum, avec ses limites : « Reddit et WhoSampled n'ont pas pu être consultés »). Les NFR ont des seuils propres au produit : RGAA 4.1, Lighthouse > 90 sur mobile dans les quatre catégories, aucun cookie non essentiel donc pas de bandeau. Les parcours font travailler les exigences : UJ-2 justifie FR-13 et FR-16, UJ-4 justifie FR-17 à FR-19.

### Findings
- **low** « Mélomanes curieux » ne pèse sur aucune décision (§2.1) — Aucun parcours ni aucune FR ne leur est propre. Thomas (UJ-5) est bassiste, donc musicien. *Fix :* les rattacher explicitement à UJ-5, ou les retirer de la liste.
- **low** NFR-3 se contente d'un adjectif (§5, NFR-3 : « utilisables sur téléphone ») — C'est la seule NFR sans borne. *Fix :* préciser la largeur minimale prise en charge (par exemple 360 px), l'absence de défilement horizontal et des cibles tactiles conformes au RGAA, ou renvoyer explicitement à NFR-4.

## Strategic coherence — adequate

La thèse est claire, et les fonctionnalités la servent : maillage (§4.1), apparition sourcée (§4.2), écoute au timecode (§4.3), partage (§4.4). Le périmètre est cohérent avec un MVP d'expérience. SM-1 et SM-2 valident bien la thèse (partage spontané, corrections extérieures) plutôt que l'activité, et les contre-métriques SM-C1 et SM-C2 sont pertinentes.

La faiblesse est qu'aucun signal n'a de seuil ni de fenêtre d'observation. Le PRD assume l'absence d'objectif d'audience. Mais sans fenêtre, on ne peut jamais conclure que SM-1 ou SM-2 a échoué.

### Findings
- **medium** SM-1 et SM-2 n'ont pas de critère d'échec (§8) — « des musiciens et des élèves partagent des liens » est vrai dès un seul partage. *Fix :* ajouter une fenêtre et un seuil modestes, par exemple « au moins N visites arrivées par lien d'apparition et au moins un signalement extérieur dans les 3 mois après le lancement ».
- **medium** SM-1 dépend d'une mesure techniquement ambiguë (FR-29, SM-1) — Une visite « arrivée par un lien d'apparition partagé » ne se distingue pas d'une arrivée organique sur la même URL, sauf si le lien copié porte un marqueur (paramètre de campagne) ou si l'on se fie au référent. Or le référent manque souvent dans les messageries. *Fix :* spécifier dans FR-15 ou FR-29 que le lien partagé porte un marqueur mesurable, ou ramener SM-1 à « usage du bouton de partage + visites directes sur les pages d'apparition ».
- **low** SM-C2 n'a pas de garde-fou chiffré (§8, SM-C2) — La crédibilité « tient aux sources » (§4.2), mais aucune proportion minimale d'apparitions sourcées n'est fixée pour SM-3. *Fix :* fixer une proportion cible au lancement (par exemple ≥ 80 % sourcées).

## Done-ness clarity — adequate

La plupart des FR ont une conséquence testable : FR-6 (filtre dans l'URL, réinitialisation en une action), FR-8 (règles de visibilité précises, message « Aucune apparition pour l'instant »), FR-13, FR-17 (« au moins quotidienne »), FR-19 (deux messages exacts), FR-22 (vidéo facultative). En revanche, plusieurs FR qui comptent pour les stories ont des trous ou se contredisent entre elles.

### Findings
- **high** Le cycle de vie des URL publiques n'est pas spécifié (FR-21, FR-24, NFR-5) — FR-21 permet de supprimer et FR-24 de dépublier, mais rien ne dit ce que voit Inès (UJ-2, UJ-4) si l'apparition partagée est dépubliée ou supprimée, ou si un morceau perd sa dernière apparition publiée (FR-8). NFR-5 promet des URL « stables », mais rien ne dit si le slug suit un renommage. C'est précisément le lien partagé dont dépend SM-1. *Fix :* ajouter une FR « Liens morts et renommages » : page 410/404 utile renvoyant vers le modèle ou le morceau, redirection permanente après renommage, et règle de suppression d'un modèle qui porte encore des apparitions (interdite, ou en cascade).
- **medium** FR-12 et FR-4 se contredisent sur la page interprète (FR-12, FR-4) — FR-12 dit que l'écoute se lance « depuis toute page qui l'affiche (modèle, morceau, musicien, interprète, apparition) ». Or FR-4 ne liste pas d'apparitions sur la page interprète : seulement morceaux, musiciens et modèles déduits. *Fix :* ajouter la liste des apparitions écoutables à FR-4, ou retirer « interprète » de FR-12.
- **medium** « Indisponible » n'est pas défini (FR-17, glossaire « Vidéo ») — Il faut savoir si une vidéo privée, supprimée, bloquée selon le pays ou dont l'intégration est désactivée compte comme indisponible. L'intégration désactivée est un cas fréquent, et il fait échouer le lecteur sans que la vidéo soit retirée. *Fix :* lister les cas couverts, et dire si un blocage géographique déclenche l'alerte de FR-18.
- **medium** FR-22 ne précise ni les formats acceptés ni le cas d'erreur (FR-22) — Il faut savoir quels formats de lien sont acceptés (`youtu.be/…?t=`, `watch?v=…&t=`, `t=1m23s`, Shorts, lien sans timecode) et ce qui se passe sur un lien invalide. *Fix :* lister les formats et le comportement par défaut : timecode 0 si absent, message d'erreur bloquant si la vidéo est introuvable.
- **medium** Le comportement du lecteur persistant aux limites n'est pas défini (FR-14) — Rien ne dit ce qui se passe au rechargement complet de la page, à l'ouverture d'un lien d'apparition alors qu'une lecture est en cours, ni sur mobile (verrouillage d'écran, lecture en arrière-plan, que YouTube interdit en intégration). *Fix :* ajouter deux ou trois conséquences testables, par exemple « un rechargement arrête la lecture » ou « pas de lecture en arrière-plan garantie sur mobile ».
- **low** Aucune règle si le nombre de vedettes sort de la fourchette (FR-7, FR-26) — FR-7 fixe « 5 à 10 modèles en vedette », et FR-26 ne borne rien. *Fix :* dire ce qui s'affiche au-delà de 10 (les 10 plus récents ?) et en dessous de 5.
- **low** La limite de fréquence n'est pas chiffrée (NFR-7) — « sa fréquence d'envoi est limitée » n'a pas de borne. *Fix :* donner un ordre de grandeur, par exemple 5 envois par heure et par IP, ou renvoyer explicitement la valeur à l'architecture.

## Scope honesty — adequate

§6 et §7.2 font un vrai travail : chaque exclusion est motivée, et la piste du brief remplacée est signalée. L'index des hypothèses (§10) est propre : tout a été confirmé, avec une date. Il manque pourtant deux omissions qu'un lecteur supposera en silence, et la tension entre NFR-4 et le lecteur YouTube n'est pas signalée.

### Findings
- **high** Pas de recherche interne, et le PRD ne le dit pas (§4.1, §7) — UJ-1 entre par un moteur externe, et la navigation se fait par listes et filtres. Un catalogue sans champ de recherche est un choix défendable avec 50 apparitions, mais l'UX et les stories le supposeront dans un sens ou dans l'autre. *Fix :* ajouter en §7.2 « Recherche plein texte interne : exclue en v1, la navigation passe par les listes, les filtres et le maillage », ou l'inclure.
- **medium** La langue du site et du contenu n'est pas déclarée (§5, §7) — Le site peut être en français seulement, en anglais, ou bilingue. Le choix pèse sur NFR-1 (référencement d'un public de guitaristes largement anglophone), sur le schéma d'URL (NFR-5) et sur la saisie (UJ-3). *Fix :* une ligne en §7 qui fixe la langue de v1, et l'internationalisation en v2 si c'est le cas.
- **medium** Tension non signalée entre NFR-4 et le lecteur YouTube (NFR-4, FR-12, FR-14) — Une intégration YouTube classique fait nettement baisser le score Lighthouse de performance sur mobile. Le seuil > 90 suppose une façade (chargement du lecteur au premier clic), ce que FR-13 rend naturel. *Fix :* un `[NOTE FOR PM]` ou une phrase dans NFR-4 qui assume la façade, ou qui exclut le lecteur chargé de la mesure.

## Downstream usability — adequate

Le glossaire est le point fort du PRD : les relations, les statuts et le cas de l'artiste solo sont explicites. Les termes y sont employés tels quels, et les sections renvoient aux UJ. Les ID sont contigus. Il reste deux incohérences qui gêneront l'extraction.

### Findings
- **medium** La « page apparition » est à la fois dans le périmètre et en question ouverte (§7.1, FR-12, §9 Q1) — §7.1 inclut « les pages … apparition » et FR-12 liste la page « apparition ». Pourtant, Q1 demande si le lien d'une apparition mène à « une page propre, le morceau, ou le modèle avec l'apparition mise en avant ». *Fix :* reformuler §7.1 et FR-12 en termes neutres (« la vue d'une apparition, cf. Q1 »), ou trancher Q1.
- **low** « Vedette » est défini avec le mot « marque » (§3 « Vedette », FR-26) — « une marque posée à la main » et « marque ou démarque » entrent en collision avec l'entité **Marque** (fabricant). *Fix :* remplacer par « un indicateur posé par l'auteur » et « met en vedette ou retire de la vedette ».
- **low** Glossaire et FR-14 divergent sur le nombre de modèles (§3 « Apparition », FR-14) — Le glossaire dit qu'une apparition relie *un* modèle. FR-14 affiche « le ou les modèles de l'apparition en cours ». *Fix :* aligner FR-14 sur « le modèle », ou ouvrir le glossaire à plusieurs modèles par apparition (par exemple un solo à deux guitares).

## Shape fit — strong

Le produit est grand public, et l'UX y pèse. Cinq parcours, chacun avec un protagoniste nommé et en contexte (Léa, Marc et Inès, Jef, Thomas), c'est proportionné pour un projet personnel en tête de chaîne. Le document fait environ 4 à 5 pages, dans la cible. Les choix techniques sont renvoyés à l'addendum, et le PRD ne les devance pas, sauf le rendu serveur implicite de NFR-1, que l'auteur a confirmé. Le PRD n'est ni sur-formalisé ni sous-formalisé.

## Mechanical notes

- **ID :** UJ-1 à UJ-5, FR-1 à FR-29, NFR-1 à NFR-8, SM-1 à SM-4 et SM-C1 et SM-C2 sont contigus et uniques. Les renvois se résolvent : FR-1 → FR-12, FR-28 → NFR-7, NFR-2 → FR-13 et FR-27, SM-3 → FR-21 à FR-24.
- **Liens :** les chemins `../../briefs/brief-jimi-and-the-wolf-2026-11-26/brief.md` et `research-competitive.md` (depuis l'addendum) existent.
- **Index des hypothèses :** il est cohérent. Aucune balise `[ASSUMPTION]` ne reste en ligne, et les huit hypothèses confirmées sont rattachées à leur FR ou NFR.
- **Rattachement aux UJ :** FR-6 à FR-8 et FR-20 à FR-27 sont rattachées au niveau de la section. FR-8 (visibilité) ne réalise aucun parcours en particulier. C'est acceptable, mais à noter pour les stories.
- **Référence à la v0 :** NFR-2 cite la « Règle A11Y-01 de la v0 », alors que `docs/draft-v0/` ne fait pas foi. La règle est heureusement reformulée en ligne. On peut retirer la référence ou la marquer « reprise de ».
- **Terme UI :** le glossaire note que le modèle s'affiche « instrument » dans l'interface. L'UX doit le reprendre pour éviter une dérive dans les URL (NFR-5).
