---
title: "Réconciliation PRD → spine d'architecture"
reviewed: ARCHITECTURE-SPINE.md (draft du 2026-11-28)
against:
  - ../../../prds/prd-jimi-and-the-wolf-2026-11-27/prd.md
  - ../../../prds/prd-jimi-and-the-wolf-2026-11-27/addendum.md
  - ../../../briefs/brief-jimi-and-the-wolf-2026-11-26/addendum.md
context: .memlog.md (décisions validées par Jef, non remises en cause), EXPERIENCE.md (consulté pour les textes et états)
date: 2026-11-28
---

# Réconciliation PRD → spine

## Verdict

La spine couvre l'essentiel du PRD, et les grandes décisions (AD-1 à AD-20) tiennent. Elle perd en revanche plusieurs exigences discrètes. Les principales :

- la visibilité en cascade d'une apparition publiée dont le modèle est en brouillon ;
- la trace qui permet de répondre en 410, avec les liens de FR-11, pour une apparition supprimée ;
- l'état initial de la disponibilité d'une vidéo, et l'alerte quand une vidéo est indisponible dès sa saisie ;
- la panne complète du site (NFR-9) ;
- les cookies de l'iframe YouTube face à NFR-8 ;
- les URL des listes et des pages annexes ;
- le guide de contribution et la licence (NFR-6).

Il y a aussi une contradiction non signalée : NFR-7 dit que le signalement est « la seule saisie publique », alors que AD-13 ajoute un `POST` anonyme et que AD-15 ajoute la collecte d'Umami.

Légende :

- **Couvert** : un AD, une convention, la carte ou Deferred porte l'exigence.
- **Partiel** : l'exigence est couverte, mais un cas limite ou une contrainte s'est perdu.
- **Manquant** : rien dans la spine ne porte l'exigence.
- **Contradiction** : la spine contredit le PRD sans que l'écart figure dans « Écarts à reporter en amont ».

## 1. Exigences fonctionnelles

| Exigence | Verdict | Où dans la spine | Remarque |
| --- | --- | --- | --- |
| FR-1 Page modèle | Couvert | AD-9, AD-10, carte | Les attributs (article, période de production) figurent dans l'addendum du PRD, pas dans la spine, ce qui suffit à cette altitude. |
| FR-2 Page marque | Partiel | AD-9 | « Ses modèles présents sur le site » : rien ne dit si une marque publiée liste ses modèles en brouillon. La règle de cascade manque (voir C-1). |
| FR-3 Page morceau | Couvert | AD-4, AD-9 | L'absence du genre est cohérente : aucun attribut de genre n'existe. |
| FR-4 Page interprète | Partiel | AD-4 | La liste « ses musiciens » d'un artiste solo n'est pas réglée. AD-4 exclut l'artiste lui-même de « Joue pour », mais rien n'est dit du cas symétrique (Clapton listé parmi les musiciens de Clapton). |
| FR-5 Page musicien | Couvert | AD-4 | |
| FR-6 Listes du catalogue | **Manquant** (URL) | AD-10 | Le schéma figé de AD-10 ne contient que `/instruments` comme liste. Les URL `/marques`, `/morceaux`, `/artistes` et `/musiciens` manquent, ainsi que `/` pour l'accueil. Le filtre et sa réinitialisation sont couverts (`?type=`). |
| FR-7 Accueil | Partiel | AD-6 (use case vedette), AD-9 | Les bornes de 5 à 10 modèles en vedette ne sont pas dites. Rien ne précise si c'est une règle du use case ou une limite d'affichage. |
| FR-8 Visibilité | Partiel | AD-8, AD-9 | La règle par entité est couverte. Deux points manquent : **la cascade** (une apparition publiée dont le modèle, ou la marque du modèle, est en brouillon) et la mention que la visibilité ne dépend pas de la vidéo. Le message « Aucune apparition pour l'instant » relève de l'UX. |
| FR-9 Contenu d'une apparition | Couvert | AD-3 | La version et l'enregistrement sont dans l'addendum, pas dans la spine. |
| FR-10 Non sourcée | Couvert | AD-3 | L'état se déduit de zéro source. |
| FR-11 Lien d'une apparition | Partiel | AD-10 | Le 410 est couvert, et l'écart est listé. Il manque : **les liens vers le modèle et le morceau quand ils restent visibles** ; la **trace d'une apparition supprimée**, sans laquelle on ne peut ni distinguer 410 de 404 ni retrouver le modèle et le morceau ; la règle pour un brouillon jamais publié (404, pas 410). |
| FR-12 Lancer l'écoute | Couvert | AD-11 | |
| FR-13 Pas de lecture automatique | Partiel | AD-11, conventions (Playwright) | Le chargement différé de l'API est couvert. Aucune règle n'interdit d'émettre `player:play` hors d'un geste du visiteur (au `connect()` d'un contrôleur, depuis un paramètre d'URL, ou au retour par l'historique de Turbo). |
| FR-14 Lecteur persistant | Couvert | AD-5 (écart listé), AD-11, AD-12 | La contrainte YouTube de l'en-tête Referer, notée au memlog, ne figure pas dans la spine (voir C-9). |
| FR-15 Partager | Couvert | AD-15 | |
| FR-16 Aperçu de lien | Couvert | AD-18 | Point de droit : l'image Open Graph s'affiche dans les messageries sans son crédit (voir FR-27). |
| FR-17 Détection | Partiel | AD-13 | `uploadStatus` (`rejected`, `deleted`, `failed`), vérifié au memlog, n'est pas compté comme une indisponibilité. Une vidéo rejetée pour droits d'auteur peut encore figurer dans la réponse. |
| FR-18 Alerte à l'auteur | Partiel | AD-13, AD-14 | L'événement n'est émis qu'au passage de `available` à `unavailable`. Une vidéo **indisponible dès sa saisie ou son remplacement** n'a pas d'état antérieur, et ne déclencherait donc aucune alerte. L'état initial, avant la première vérification, n'est pas modélisé. |
| FR-19 Sans écoute possible | Partiel | AD-13 | Rien dans la spine ne distingue **les deux messages**, « pas de vidéo » et « vidéo indisponible ». Chaque template devrait le recalculer, alors que c'est le risque qu'AD-9 et AD-16 évitent ailleurs. La règle « elle reste publiée » est implicite : rien n'interdit qu'un handler dépublie. |
| FR-20 Accès réservé | Couvert | AD-7 | |
| FR-21 Gestion du catalogue | Partiel | AD-6, AD-3 | Les **règles de suppression** manquent : supprimer un modèle, un morceau, un artiste ou une marque encore référencé par identifiant (AD-3 n'impose pas de clé étrangère entre agrégats). Le fait que FR-21 liste « interprètes, musiciens » séparément est couvert par l'écart du glossaire. |
| FR-22 Vidéo et timecode | Couvert | AD-6, convention Timecode | Le parseur liste `?t=`, `&t=` et `youtu.be`. Les formes `t=1m30s`, `/shorts/`, `/live/`, `m.youtube.com` et le paramètre `si=` ne sont pas dites. Sévérité faible. |
| FR-23 Sources | Couvert | AD-3, AD-6 | |
| FR-24 Brouillon, aperçu, publication | Couvert | AD-8, AD-9 | Les pages `/apercu` doivent être exclues de l'indexation (voir NFR-1). |
| FR-25 Remplacement de vidéo | Partiel | AD-6, AD-13 | « L'écoute redevient possible » : si la vérification qui suit le remplacement échoue techniquement (quota), AD-13 ne change pas l'état, qui reste `unavailable`. L'écoute reste alors bloquée malgré un bon lien. |
| FR-26 Mise en vedette | Couvert | AD-6, vocabulaire `featured` | Voir FR-7 pour les bornes. |
| FR-27 Images, crédits, alt | Partiel | AD-16 | AD-16 dit quand une image est publiée, mais pas que **le crédit et la licence sont affichés** près de l'image. La page « crédits photos » du pied de page (EXPERIENCE.md) n'a pas d'URL. Le visuel neutre des morceaux et des artistes n'est pas cité (Song et Artist n'ont pas d'image : couvert). |
| FR-28 Signalement | Couvert | AD-17, AD-14 | Le préremplissage, l'adresse mail facultative, le mail, le back-office et l'absence de CAPTCHA sont couverts. Pour le RGPD, voir NFR-8. |
| FR-29 Mesure d'audience | Partiel | AD-15 | « L'auteur consulte ces mesures » : l'UX met des « chiffres d'audience clés » sur le tableau de bord EasyAdmin. Ni le port de lecture d'Umami, ni l'accès à l'interface d'Umami (compte séparé, exposition publique de son administration) ne sont décrits. |

## 2. Exigences transverses

| Exigence | Verdict | Où dans la spine | Remarque |
| --- | --- | --- | --- |
| NFR-1 Référencement | Partiel | AD-1, AD-18 | Ni `robots.txt` ni `noindex` ne sont prévus pour `/apercu/…` et les réponses 410. La prévisualisation rend les mêmes templates, donc le même bloc `PageMeta`. |
| NFR-2 Accessibilité | Couvert (délégué) | EXPERIENCE.md, AD-16 | Il n'y a pas de contrôle automatique (axe dans Playwright) dans la convention Tests. |
| NFR-3 Mobile | Couvert | AD-12 | |
| NFR-4 Performance | Partiel | AD-1, AD-11, AD-16 | Les moyens sont couverts, mais pas la **vérification** : le score Lighthouse supérieur à 90 dans les quatre catégories n'apparaît ni dans la convention Tests ni dans la CI. |
| NFR-5 URL | Partiel | AD-10 | L'historique et le 301 sont couverts. Deux cas manquent : **les chaînes de renommage** (A → B → C : A doit rediriger directement vers C) et **la réutilisation d'un ancien slug** par une nouvelle fiche (conflit avec l'historique). |
| NFR-6 Open source | **Manquant** | AD-19 la lie sans rien en dire | La spine ne dit rien de la licence MIT (`LICENSE`), du README pour SM-4, ni du **guide de contribution** (`CONTRIBUTING.md`). La ligne de la carte (« CI, secrets hors dépôt ») ne couvre pas NFR-6. |
| NFR-7 Sécurité | **Contradiction** | AD-17, AD-13, AD-15, AD-7, AD-19 | NFR-7 et AD-17 font du signalement « la seule saisie publique ». Or AD-13 ajoute un `POST` anonyme, et Umami reçoit des `POST` publics de collecte. L'écart n'est pas listé (voir C-2). Aucune politique d'en-têtes (CSP, Referrer-Policy) n'est prévue. |
| NFR-8 Vie privée et RGPD | Partiel | AD-15, AD-17, Deferred | Les points couverts : Umami sans cookie, purge, suppression par l'auteur. Les manques : **l'iframe YouTube** dépose des traceurs dès son chargement, sans hôte `youtube-nocookie.com` ni mention d'information ; la **conservation dans les sauvegardes** (jusqu'à 6 mois après une suppression, AD-20) ; le **fournisseur de mail** comme sous-traitant de l'adresse du visiteur ; les **adresses IP** gardées par le RateLimiter et les journaux de Caddy ; la page « vie privée » qui doit afficher tout cela ; une échéance (« avant le lancement ») pour fixer la durée de conservation mise en Deferred. |
| NFR-9 Erreurs | Partiel | AD-1 | Les pages 404 et 500 rendues par l'application sont couvertes. Il manque : **l'indisponibilité temporaire hors de l'application** (PHP, base ou conteneur arrêté, déploiement sans continuité de service) qui donne une page blanche ou une erreur du navigateur ; l'échec réseau d'une visite Turbo (`turbo:fetch-request-error`), qui ne montre rien ; une page 500 qui ne dépend pas de la base. Les URL des listes vers lesquelles renvoie la page « introuvable » manquent aussi (voir FR-6). |
| NFR-10 Langue | Couvert | convention Langue | |
| NFR-11 Plusieurs auteurs | Couvert | AD-6, AD-7, AD-8 | |

## 3. Parcours

| Parcours | Verdict | Remarque |
| --- | --- | --- |
| UJ-1 Léa | Couvert | Référencement de la page musicien (AD-18), lecture qui continue pendant la navigation (AD-11). |
| UJ-2 Marc et Inès | Couvert | Aperçu (AD-18), pas de lecture automatique (AD-11). Le partage classique d'une URL de page dépend de l'URL canonique (AD-10). |
| UJ-3 Saisie par Jef | Couvert | AD-6 (formulaire, création à la volée), AD-9 (prévisualisation). |
| UJ-4 Vidéo disparue | Partiel | Les étapes 1 à 3 sont couvertes (AD-13, AD-14). L'étape 4, « l'écoute redevient possible », dépend de l'état après remplacement (voir FR-25). |
| UJ-5 Thomas | Partiel | Le parcours est couvert, mais `/` et `/marques` n'ont pas d'URL dans AD-10. |

## 4. Glossaire

| Terme | Verdict | Remarque |
| --- | --- | --- |
| Statut | Couvert | AD-8. |
| Modèle (page « instrument ») | Couvert | `/instruments/{slug}`. |
| Marque | Couvert | Le glossaire dit « un ou plusieurs modèles », ce que le domaine ne peut pas imposer à la création. C'est une incohérence interne au PRD, de faible portée. |
| Type d'instrument | Couvert | Liste de référence (AD-3). Les six valeurs sont celles des puces de filtre de l'UX. |
| Morceau | Couvert | `Song.performer` est obligatoire (AD-4). |
| Interprète, Musicien | Couvert (écart listé) | AD-4. |
| Apparition | Couvert | AD-3, AD-5 (écart listé). L'existence indépendante de la vidéo est couverte. |
| Passage, Timecode (pas de fin) | Couvert | Convention Timecode. |
| Anecdote, Version, Enregistrement | Couvert (addendum) | Ce sont des attributs, absents du diagramme, ce qui est acceptable. |
| Source, non sourcée | Couvert | |
| Signalement | Couvert | AD-17. |
| Vidéo, indisponible | Partiel | La définition (supprimée, privée, intégration désactivée) correspond à AD-13. Le cas d'une vidéo rejetée (`uploadStatus`) manque. |
| Lecteur | Couvert | AD-11, AD-12. |
| Vedette | Couvert | |
| Auteur, Visiteur sans compte | Couvert | AD-7. Aucun compte public. |

## 5. Addendum du PRD (pour l'architecture) et addendum du brief

| Point | Verdict | Remarque |
| --- | --- | --- |
| Lien entre interprète et musicien, artiste solo | Couvert | AD-4. |
| CGU YouTube : taille minimale, pas d'audio séparé | Couvert | AD-12. Le Referer obligatoire, noté au memlog, manque (C-9). |
| Vidéo bloquée par région | Couvert | AD-13 : le signal ne change pas l'état. Un blocage **en France**, où se trouve presque tout le public, reste invisible à l'auteur. On pourrait au moins le signaler dans le back-office à partir de `contentDetails.regionRestriction`, déjà interrogé. |
| Historique des URL | Couvert | AD-10. Pour les chaînes de renommage et la réutilisation d'un slug, voir NFR-5. |
| Archivage des sources | Couvert | Deferred. |
| Conservation des signalements | Couvert | Deferred (12 mois par hypothèse). |
| Brief : Lighthouse supérieur à 90, MIT, README, guide de contribution | Partiel | Lighthouse est sans vérification, et MIT, README et guide de contribution sont absents (voir NFR-4 et NFR-6). |
| Brief : A11Y-01 | Couvert | AD-16. |
| Brief : harmoniser les routes, entrée par artiste, lien d'apparition | Partiel | Les routes de détail sont couvertes, celles des listes manquent. |
| Brief : choix du back-office | Couvert | EasyAdmin (AD-6). |
| Brief : droits des photos | Couvert | AD-16 applique la règle de repli. Le choix des options reste à Jef (question ouverte 2). |

## 6. Contradictions non listées dans « Écarts à reporter en amont »

1. **NFR-7 « seule saisie publique »** contre AD-13 (le `POST` anonyme du lecteur) et AD-15 (la collecte d'Umami). Le titre d'AD-17 reprend la formule et contredit lui-même AD-13.
2. **NFR-8 « aucun cookie non essentiel »** contre AD-11 et AD-12, qui chargent l'iframe de `youtube.com` sans réserve. Ce n'est pas une contradiction écrite, mais une conséquence non traitée : YouTube dépose des traceurs dès qu'on clique sur « Écouter ».
3. **FR-25 « l'écoute redevient possible »** contre AD-13 (« un contrôle en échec technique ne change jamais l'état ») : quand la vérification d'un remplacement échoue, l'écoute reste bloquée.
4. **FR-18 « chaque vidéo devenue indisponible »** contre AD-13 (« émis seulement à la transition `available` → `unavailable` ») : une vidéo indisponible dès sa saisie échappe à l'alerte.
5. **NFR-9 « jamais une page blanche »** contre AD-19 et Deferred (« déploiement sans coupure : hors v1 ») : pendant `docker compose up -d`, rien n'affiche le message promis.

Les écarts déjà listés (FR-14 et un seul modèle, glossaire et rôles, FR-11 et 410, EXPERIENCE.md) sont bien signalés et correspondent au memlog. On peut ajouter **FR-21**, qui liste « interprètes, musiciens » comme deux entités, à l'écart du glossaire.

## 7. Corrections proposées

Chaque correction dit où elle va et quoi écrire.

**C-1. Visibilité en cascade (FR-2, FR-8, FR-11).** Ajouter à la règle d'AD-9 : « Une apparition est visible si elle est publiée **et** si son modèle est visible. Un modèle est visible s'il est publié **et** si sa marque est publiée. Song et Artist se déduisent des apparitions **visibles**, et non des apparitions seulement publiées. La disponibilité de la vidéo n'entre jamais dans la visibilité. » Si Jef préfère interdire de publier une apparition dont le modèle est en brouillon, l'écrire comme garde du use case `PublishAppearance` et de la transition `unpublish` du modèle. La règle doit vivre à un seul endroit.

**C-2. Saisies publiques (NFR-7).** Renommer AD-17 en « Les saisies publiques sont défendues ». Énumérer les trois saisies : le signalement (texte libre) ; le signal d'échec du lecteur (un seul `AppearanceId` validé comme UUID, aucun texte, une limite par IP et un dédoublonnage par vidéo, par exemple une vérification au plus toutes les 10 min, pour protéger le quota de 10 000 unités) ; la collecte d'Umami. Ajouter l'écart en amont : « PRD, NFR-7 : "seule saisie publique" devient "seule saisie de texte libre" ».

**C-3. Trace des apparitions retirées (FR-11).** Ajouter à AD-10 : « La suppression d'une apparition publiée laisse une trace (slug, `ModelId`, `SongId`, date), dans la table d'historique ou dans une table dédiée. Le 410 n'est servi que pour un slug qui a été publié. Un brouillon jamais publié répond 404. La page 410 affiche "Cette apparition n'est plus disponible", avec un lien vers le modèle et vers le morceau **si `PublishedCatalog` les dit visibles**. »

**C-4. Disponibilité : état initial, remplacement, alerte (FR-18, FR-19, FR-25).** Modifier AD-13 :
- Les états sont `unchecked`, `available` et `unavailable`. Une vidéo saisie ou remplacée démarre en `unchecked`, et le public la traite comme jouable.
- `VideoBecameUnavailable` est émis à tout passage vers `unavailable` depuis `unchecked` ou `available`.
- Le remplacement remet l'état à `unchecked`, ce qui efface l'alerte et rend l'écoute possible même si la vérification échoue.
- `uploadStatus` valant `rejected`, `deleted` ou `failed` compte comme une indisponibilité.
- La disponibilité ne modifie jamais le statut éditorial.

**C-5. État d'écoute unique (FR-19).** Ajouter une ligne à AD-13 ou au vocabulaire : « `Appearance::listening()` renvoie `playable`, `no_video` ou `unavailable`. Les templates (page, tracklist, lecteur) n'utilisent que cette valeur pour choisir entre le bouton d'écoute, "Écoute bientôt disponible" et "Contenu non disponible, une mise à jour est en cours" (avec la variante courte de la tracklist). »

**C-6. Panne complète (NFR-9).** Ajouter une règle à AD-1 ou à AD-19 :
- Une page d'erreur statique (HTML autonome, sans base ni PHP, avec le message « Le site rencontre un problème. Réessayez dans un instant. » et le bouton « Réessayer ») est servie par Caddy (`handle_errors`) quand l'application ne répond pas, y compris pendant un déploiement.
- Le template 500 de Symfony n'interroge pas la base.
- Un contrôleur Stimulus écoute `turbo:fetch-request-error` et affiche ce même message dans la zone de contenu, sans toucher au lecteur.

Ajouter un test Playwright pour ce cas.

**C-7. URL manquantes (FR-6, FR-7, FR-27, NFR-8, NFR-9).** Compléter le schéma d'AD-10 avec `/`, `/marques`, `/morceaux`, `/artistes`, `/musiciens`, et les pages du pied de page : `/a-propos`, `/vie-privee`, `/credits-photos`. La page des crédits est générée depuis `PublishedCatalog` et ne liste que les images publiables. Ajouter `/robots.txt`. Préciser l'URL canonique d'une liste filtrée (avec `type`).

**C-8. Slugs (NFR-5).** Ajouter à AD-10 : « Un renommage réécrit les entrées existantes de l'historique vers le nouveau slug, pour qu'il n'y ait jamais de chaîne de 301. Un slug présent dans l'historique est réservé : le service de slug le traite comme une collision. »

**C-9. YouTube : Referer et cookies (FR-14, NFR-8).** Ajouter à AD-12 :
- `Referrer-Policy: strict-origin-when-cross-origin`, jamais `no-referrer`, faute de quoi YouTube refuse la lecture intégrée (vérifié au memlog).
- `YT.Player` est créé avec `host: 'https://www.youtube-nocookie.com'`.

Ajouter à AD-15 ou à NFR-8 : « La page "vie privée" indique que l'écoute charge le lecteur de YouTube, qui peut déposer ses propres traceurs. L'action "Écouter" vaut chargement volontaire. » Cette lecture est à confirmer avec Jef au regard des recommandations de la CNIL, en Deferred si nécessaire.

**C-10. RGPD du signalement (NFR-8).** Compléter AD-17 :
- La purge a sa durée affichée dans la modale et sur `/vie-privee`.
- Les sauvegardes conservent un signalement supprimé jusqu'à 6 mois (AD-20), ce qui est à mentionner.
- Le fournisseur de mail est un sous-traitant, hébergé dans l'UE de préférence (critère de choix à ajouter à Deferred).
- Le RateLimiter ne conserve l'IP que le temps de sa fenêtre.
- Les journaux d'accès de Caddy ont une rétention courte.

Donner une échéance à l'élément Deferred : « à fixer avant le lancement ».

**C-11. Open source (NFR-6).** Ajouter une convention ou un AD court : « Le dépôt contient `LICENSE` (MIT), `README.md` (présentation, démarche BMAD et lien vers `_bmad-output/`, pour SM-4), `CONTRIBUTING.md` (installation locale, règles de commit et de branche d'AGENTS.md, tests et lint exigés) et le README d'exploitation (AD-20). Toute dépendance a une licence compatible avec MIT. » Corriger la ligne NFR-6 de la carte.

**C-12. Vérifier NFR-4 et NFR-2.** Ajouter à la convention Tests : Lighthouse CI (mobile, quatre catégories, seuil de 90) sur l'accueil, une page modèle et une page apparition, qui bloque la CI ; axe-core dans Playwright pour les contrôles RGAA automatisables.

**C-13. Lecture automatique (FR-13).** Ajouter à AD-11 : « `player:play` n'est émis que depuis un gestionnaire de clic ou de touche du visiteur. Aucun `connect()`, paramètre d'URL ni restauration de Turbo ne l'émet. » Le test Playwright couvre l'ouverture d'un lien partagé et le retour arrière.

**C-14. Suppression (FR-21).** Ajouter à AD-6 : « Les use cases de suppression refusent de supprimer une marque qui a des modèles, ou un modèle, un morceau ou un artiste qui a des apparitions. La suppression d'une apparition laisse la trace de C-3. Les signalements gardent leur `AppearanceId` (AD-3). »

**C-15. Images : crédit affiché, Open Graph (FR-27, FR-16).** Ajouter à AD-16 : « Le composant d'image affiche le crédit et la licence près de l'image publiée. » Pour l'Open Graph, noter que l'image s'affiche sans crédit dans les messageries : ne prendre que des images dont la licence le permet, ou utiliser le visuel par défaut. Le point est à trancher avec la question ouverte 2.

**C-16. Mesure consultée par l'auteur (FR-29).** Ajouter à AD-15 : « Les chiffres clés du tableau de bord viennent d'un port `AudienceStats`, implémenté par l'API d'Umami et lu par le worker ou à la demande. L'interface d'Umami n'est accessible que derrière une authentification, sur un sous-domaine ou un chemin réservé. »

**C-17. Points mineurs.**
- AD-4 : préciser si la page interprète d'un artiste solo le liste parmi ses musiciens.
- FR-7 : fixer les bornes de la vedette (de 5 à 10 modèles) dans le use case ou dans la requête de l'accueil.
- Parseur YouTube : couvrir `t=1m30s`, `/shorts/`, `/live/` et `m.youtube.com`, et ignorer `si=`.
- NFR-1 : `noindex` sur `/apercu/…` et sur les réponses 410.
- Convention « Textes » : un catalogue unique `translations/messages.fr.yaml` porte tous les messages visibles (FR-8, FR-11, FR-19, NFR-9, toasts), dans le ton de la section Voice and Tone d'EXPERIENCE.md.
- Écarts en amont : ajouter FR-21 à l'écart du glossaire, et NFR-7 (C-2).
