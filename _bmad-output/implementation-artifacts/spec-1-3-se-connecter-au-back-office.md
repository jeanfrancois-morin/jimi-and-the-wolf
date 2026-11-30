---
title: 'Story 1.3 : se connecter au back-office'
type: 'feature'
created: '2026-11-30'
status: 'done'
baseline_commit: '476ab23ae205e49d843f2f04c69ab938e9df9887'
route: 'dispatch'
review_loop_iteration: 0
story_key: '1-3-se-connecter-au-back-office'
context:
  - '{project-root}/_bmad-output/implementation-artifacts/epic-1-context.md'
---

<frozen-after-approval reason="human-owned intent — do not modify unless human renegotiates">

## Intent

**Problem:** Aucun back-office n'existe : ni compte, ni pare-feu, ni EasyAdmin. Jef ne peut rien saisir, et les stories 1.4 à 1.12 n'ont pas de socle.

**Approach:** Ajouter le module Identity (agrégat `User`, use case `CreateAuthor` lancé par une commande console interactive), un pare-feu unique `form_login` avec limitation par IP et par identifiant, un voter pour toute décision d'accès, et un tableau de bord EasyAdmin habillé des jetons de DESIGN.md déclarés une seule fois dans `assets/styles/tokens.css`.

## Boundaries & Constraints

**Always:**
- `^/admin` et `^/apercu` réservés à `ROLE_AUTHOR` par `access_control` ; seules `/admin/login` (`admin_login`) et `/admin/logout` (`admin_logout`) en sont exclues.
- Toute autre décision d'accès dans le code : `isGranted()` sur un attribut de voter (`Permission::BACK_OFFICE`), jamais un test sur l'utilisateur ou ses rôles.
- Domaine pur : `User` sans Symfony ni Doctrine ; l'adaptateur de sécurité (`UserInterface`) vit dans `Identity/Infrastructure/Security`.
- Le hachage passe par un port d'Application implémenté avec le hacheur `auto` de Symfony ; le mot de passe en clair ne sort jamais du handler.
- Limitation : 5 tentatives par fenêtre fixe de 15 minutes, compteur par IP **et** compteur par identifiant, chacun bloquant seul.
- Tous les textes dans `translations/messages.fr.yaml` ; jetons en variables CSS dans `assets/styles/tokens.css` uniquement, aucune couleur codée en dur ailleurs.
- Décision (Jef) : l'identifiant de connexion est choisi par la personne qui lance la commande, rien n'est imposé ni prérempli ; il est sans espace, insensible à la casse (stocké en minuscules), 180 caractères au plus. La commande le demande de façon interactive, ou le prend en argument facultatif.
- Décision (Jef) : le tableau de bord affiche un bloc « Créer » ; vide en 1.3, il montre « Aucune fiche à créer pour le moment. » et chaque story suivante y ajoute son lien.

**Never:**
- Pas de Tailwind, ni de police Inter auto-hébergée (story 2.2) : la pile `Inter, system-ui, sans-serif` suffit ici.
- Pas de CRUD, de raccourci vers une fiche inexistante, ni de vraie page `/apercu` (1.4+, 2.11).
- Pas de « se souvenir de moi », d'inscription, de réinitialisation de mot de passe, ni de drapeau Umami (5.4).
- Ne jamais viser `app_contenu`.

## I/O & Edge-Case Matrix

| Scenario | Input / State | Expected Output / Behavior | Error Handling |
|----------|--------------|---------------------------|----------------|
| Création d'auteur | `app:author:create`, identifiant choisi saisi à l'invite (ou en argument), mot de passe saisi deux fois, masqué | `User` avec cet identifiant, `ROLE_AUTHOR`, mot de passe haché ; message de succès | N/A |
| Identifiant invalide | vide ou avec espace | rien n'est créé | message explicite, code ≠ 0 |
| Identifiant déjà pris | l'identifiant saisi existe déjà | rien n'est créé | message explicite, code ≠ 0 |
| Mot de passe trop court ou différent à la confirmation | < 12 caractères ou deux saisies différentes | rien n'est créé | message explicite, code ≠ 0 |
| Visiteur anonyme | `GET /admin`, `/admin/…`, `/apercu/…` | 302 vers `/admin/login` | N/A |
| Connexion réussie | bon identifiant et mot de passe | 302 vers `/admin`, tableau de bord 200 | N/A |
| Échecs répétés | 5 échecs même IP, ou même identifiant depuis IP différentes | 6ᵉ tentative refusée même avec le bon mot de passe | message de limitation traduit |

</frozen-after-approval>

## Code Map

- Environnement (cf. spec 1.2) : `composer`, `docker` et le réseau échouent dans le bac à sable de l'agent, à lancer hors bac à sable ; outils PHP via `docker compose exec -T app …` ; `.env*` illisibles.
- `composer.json` -- ajouter `easycorp/easyadmin-bundle` ^5.10, `symfony/security-bundle`, `symfony/rate-limiter`, `symfony/twig-bundle` (si non tiré).
- `config/services.yaml` -- `App\:` exclut `*/Domain/` ; `when@test` sert à brancher des services de test (précédent : handlers de `tests/Integration/Shared/Messenger/Fixture`).
- `config/packages/doctrine.yaml` -- `mappings: {}` avec exemple commenté : ajouter `Identity` (XML, `src/Identity/Infrastructure/Doctrine/mapping`, préfixe `App\Identity\Domain`).
- `src/Shared/Domain/AggregateId.php`, `AggregateRoot.php` -- base de `UserId` et `User` ; `TestAggregate` montre le style (constructeur privé, id stocké en chaîne, mapping `guid`).
- `src/Shared/Application/Bus/CommandBus.php` -- la commande console envoie `CreateAuthor` par ce bus.
- `migrations/Version20261129165719.php` -- style des migrations ; la nouvelle crée `app_user` (`user` est réservé en PostgreSQL).
- `deptrac.yaml` -- les bundles tiers (EasyCorp) ne sont pas contrôlés ; `Catalog_Infrastructure` peut lire `Identity_Domain`, pas `Identity_Infrastructure`.
- `phpunit.dist.xml` -- ajouter la suite `functional` (`tests/Functional`). Les tests d'intégration supposent les migrations jouées sur `app_test`.
- `importmap.php`, `assets/app.js` -- ajouter l'entrée `admin`.
- `translations/messages.fr.yaml` -- clés `admin.*`, `console.author.*`, `security.*`.

## Tasks & Acceptance

**Execution:**
- [x] `composer.json`, `config/bundles.php` -- dépendances ci-dessus.
- [x] `src/Identity/Domain/` -- `UserId`, `Role` (enum, `Author` = `ROLE_AUTHOR`), `Permission` (constante `BACK_OFFICE`), `User::registerAuthor()`, `UserRepository`, exceptions typées (`InvalidIdentifier`, `IdentifierAlreadyTaken`).
- [x] `src/Identity/Application/` -- `CreateAuthor` + `CreateAuthorHandler`, port `PasswordHasher`.
- [x] `src/Identity/Infrastructure/` -- `DoctrineUserRepository`, mapping XML, `SecurityUser`, `UserProvider`, `SymfonyPasswordHasher`, `BackOfficeVoter`, `LoginRateLimiter` (deux limiteurs), `LoginController` (template de connexion d'EasyAdmin).
- [x] `src/Identity/UI/Console/CreateAuthorCommand.php` -- `app:author:create [identifiant]` (demandé à l'invite s'il manque), mot de passe masqué, confirmation, 12 caractères minimum.
- [x] `src/Catalog/Infrastructure/Admin/DashboardController.php`, `templates/admin/` -- tableau de bord `#[IsGranted(Permission::BACK_OFFICE)]`, menu latéral, bloc de raccourcis, entrée AssetMapper `admin`.
- [x] `config/packages/security.yaml`, `framework` rate limiter, `config/routes.yaml` (`when@test` : route de test sous `/apercu`).
- [x] `assets/styles/tokens.css`, `assets/styles/admin.css`, `assets/admin.js` -- jetons, puis variables d'EasyAdmin branchées sur les jetons ; page de connexion habillée aussi.
- [x] `migrations/` -- table `app_user`.
- [x] Tests : unitaires (`User`, handler sur repository en mémoire, voter) ; fonctionnels (`WebTestCase` : redirections, connexion, tableau de bord, limitation IP et identifiant, CSS des jetons servi) ; commande console (`CommandTester`).

**Acceptance Criteria:**
- Given le tableau de bord, when il est rendu, then ses styles et ceux de la page de connexion proviennent de `tokens.css` et `git grep -E '#[0-9A-Fa-f]{3,6}\b' -- assets templates` ne trouve des couleurs que dans `tokens.css`.
- Given le code, when on cherche `getRoles()` ou `ROLE_AUTHOR` hors `security.yaml`, `Role`, `SecurityUser` et le voter, then rien n'est trouvé.
- Given la CI, then PHPUnit, PHPStan max, PHP-CS-Fixer, deptrac et `composer audit` passent.

## Design Notes

Le tableau de bord vit dans `Catalog/Infrastructure/Admin` : ses liens futurs (`linkToCrud(Brand::class)`) visent des entités de domaine, permises par deptrac, alors qu'`Identity_Infrastructure` ou `Shared_Infrastructure` ne pourraient pas lire le Catalog. `/apercu` n'a pas encore de route : le `RouterListener` (priorité 32) répondrait 404 avant le pare-feu (priorité 8), d'où une route de test sous `/apercu` en environnement `test` seulement. Le limiteur par défaut de Symfony compte par IP+identifiant et laisse un identifiant attaqué depuis plusieurs IP : un `AbstractRequestRateLimiter` à deux limiteurs (IP, identifiant normalisé) suit AD-7 à la lettre.

## Verification

**Commands:**
- `docker compose exec -T app bin/console doctrine:migrations:migrate -n --env=test` puis `docker compose exec -T app vendor/bin/phpunit` -- vert
- `docker compose exec -T app vendor/bin/phpstan analyse`, `vendor/bin/php-cs-fixer fix --dry-run`, `vendor/bin/deptrac analyse`, `composer audit` -- 0 erreur

**Manual checks (if no CLI):**
- `app:author:create` sur `app_dev`, connexion dans le navigateur, capture du tableau de bord et de la page de connexion.

## Implementation Notes

- Dépendances : EasyAdmin 5.10.4, `security-bundle`, `rate-limiter`, `twig-bundle`, `lock` (8.2). Les recettes Flex ont ajouté `csrf_protection`, `form`, `twig`, `twig_component` et les routes d'EasyAdmin et de sécurité ; `templates/base.html.twig` et `config/packages/validator.yaml` de recette supprimés. `lock.yaml` réécrit en `framework: lock: flock` (la recette ajoute probablement `LOCK_DSN` au `.env`, illisible pour l'agent : à retirer s'il y est).
- Application/ reste sans attribut Symfony (deptrac) : les handlers sont branchés sur `command.bus` par le prototype `command_handlers` de `config/services.yaml` (`src/*/Application/**/*Handler.php`) ; `UserRepository` est lié à `DoctrineUserRepository` au même endroit.
- Jetons préfixés `--jw-` (EasyAdmin définit déjà `--color-primary`…) ; `admin.css` branche les variables d'EasyAdmin sur ces jetons sous `:root:root`.
- Limiteur : fenêtre fixe 5/15 min par IP (IPv6 par /64) et par identifiant en minuscules, clés de cache en HMAC ; une connexion réussie remet à zéro le compteur de l'identifiant et rend une tentative à l'IP.
- La page de connexion sans contexte EasyAdmin n'a pas de domaine de traduction : `LoginController` passe `translation_domain: messages`. La cible après connexion est celle gardée en session par le pare-feu, sinon `/admin`. Déconnexion protégée par CSRF.
- CSRF de connexion sans état (recette Symfony) : jeton contrôlé avec `Origin`/`Referer`.
- Les deux critères « couleurs » et « rôles » sont figés par `tests/Architecture/BackOfficeAcceptanceTest.php`.
- Pas de capture d'écran : le certificat local n'est pas approuvé dans le navigateur intégré.

## Spec Change Log

## Review Triage Log

Passe 1 (Blind Hunter, Edge Case Hunter, Verification Gap).

| # | Source | Constat | Verdict | Preuve | Route |
|---|--------|---------|---------|--------|-------|
| 1 | ECH | `%count%` = 0 quand la fenêtre se termine dans la seconde : aucune forme plurielle ne correspond, le traducteur lève une exception, page de connexion en 500 | medium | `LoginThrottlingListener` : `ceil((retryAfter - time() - 1) / 60)` peut valoir 0 ; `TranslatorTrait` lève `InvalidArgumentException` sans intervalle | patch (minimum 1) |
| 2 | ECH, BH | Identifiant avec octet nul ou caractère de contrôle/format accepté : requête PostgreSQL en erreur (500 à la connexion), identifiants trompeurs | medium | `normalizeIdentifier()` ne refuse que `\s` et `\p{Z}` | patch (refuser `\p{C}`) |
| 3 | ECH, BH | `symfony/lock` absent : limiteurs sans verrou, des tentatives parallèles dépassent 5 | medium | `lock_factory: auto` ne verrouille que si le composant est installé ; absent de `composer.lock` | patch (`symfony/lock`, verrou local) |
| 4 | BH | `_target_path` forcé : la page demandée avant connexion (`/apercu/…`, futur CRUD) est perdue | medium | Le template EasyAdmin met `target_path` dans le champ caché, prioritaire sur la cible en session | patch (cible de session, sinon `admin`) |
| 5 | ECH, BH | Déconnexion sans CSRF (`<img src="/admin/logout">`) | low | `logout` sans `enable_csrf` | patch (`enable_csrf: true`) |
| 6 | ECH | Route de test `/apercu/{path}` : la variable écrase le défaut `path: /admin` | low | `urlRedirectAction` reçoit `path` = la variable | patch (renommer la variable) |
| 7 | VG, BH | `LoginRateLimiter::reset()` jamais exercé | medium | Aucun test ne se connecte avec succès entre des échecs | patch (deux tests) |
| 8 | VG, BH | Regroupement IPv6 /64 non testé | medium | Toutes les IP des tests sont IPv4 | patch (cas IPv6) |
| 9 | VG, BH | CSRF de connexion et son message non testés | medium | Aucun test ne poste un jeton faux | patch (test) |
| 10 | VG | Nombre de minutes du message de limitation non vérifié | low | `assertThrottled()` ne lit que le début | patch (phrase complète) |
| 11 | VG | Espaces de début et de fin du mot de passe conservés : non testé | low | Mots de passe de test sans espace extérieur | patch (cas de test) |
| 12 | BH | Critères « couleurs » et « rôles » vérifiés à la main seulement | medium | La prochaine story peut les casser sans échec | patch (test d'architecture) |
| 13 | BH | Libellés traduits de la page de connexion non vérifiés | low | Seuls `h1` et noms de champs testés | patch (assertions) |
| 14 | BH | `config/packages/validator.yaml` de la recette entièrement commenté et faux | low | `#validation:` sans `framework:`, `App\Entity\` inexistant | patch (supprimer) |
| 15 | BH, VG | `consume(-1)` sur fenêtre fixe : une tentative de plus si la fenêtre a tourné | low | Cas rare, 6 essais au lieu de 5 une fois | rejeté |
| 16 | BH | `trusted_proxies` absent : derrière un proxy, compteur IP commun à tous | medium | Pas de proxy en local ; Caddy arrive avec l'epic 6 | defer (epic 6) |
| 17 | ECH | Verrouillage ciblé d'un identifiant depuis des IP tournantes | false | Compteur par identifiant exigé par AD-7 et l'AC | rejeté |
| 18 | ECH, BH | Course sur l'index unique lors de deux créations simultanées | low | Commande manuelle lancée par Jef seul | rejeté |
| 19 | ECH, BH | Mot de passe > 4096 octets : exception non traduite | low | Saisie improbable | rejeté |
| 20 | ECH | Jeton CSRF sans état refusé sans Origin ni Referer | low | Les navigateurs envoient `Origin` sur un POST | rejeté |
| 21 | ECH, BH | Identifiants NFC/NFD différents | low | Saisie improbable ; correction = normalisation Unicode | rejeté |
| 22 | BH | UTF-8 invalide : mauvais message, octets bruts affichés | low | Console seulement ; la connexion intercepte l'exception | rejeté |
| 23 | BH | Changement de mot de passe et sessions non testé | false | Aucun changement de mot de passe n'existe | rejeté |
| 24 | BH | Motif `*Handler.php` trop large | low | Aucune autre classe concernée aujourd'hui | rejeté |
| 25 | BH | IPv4 mappée en IPv6 : compteur distinct | low | Adresse non choisie par le client | rejeté |
