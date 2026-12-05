# Travail reporté

- source_spec: `_bmad-output/implementation-artifacts/spec-1-1-initialiser-depot-ci.md`
  summary: Durcir la configuration de production héritée du starter : Mercure désactivé en prod (`anonymous` et `subscriptions` du Caddyfile), `compose.prod.yaml` qui échoue si `APP_SECRET`, `CADDY_MERCURE_JWT_SECRET` ou `POSTGRES_PASSWORD` manquent (`${VAR:?}`), aucun mot de passe par défaut en prod.
  evidence: Le Caddyfile active `anonymous` et `subscriptions` pour tous les environnements ; `compose.prod.yaml` passe `${APP_SECRET}` sans garde ; AD-19 réserve Mercure au développement. À traiter avec les stories 6.2 et 6.4.
- source_spec: `_bmad-output/implementation-artifacts/spec-1-1-initialiser-depot-ci.md`
  summary: Construire en CI la cible `frankenphp_prod` (image de production) pour détecter une image cassée avant le merge.
  evidence: Le job `docker` ne construit que `compose.yaml` et `compose.override.yaml` (cible dev). Relève de la story 6.2 (image GHCR).
- source_spec: `_bmad-output/implementation-artifacts/spec-1-1-initialiser-depot-ci.md`
  summary: Ajouter le service `worker` (`messenger:consume async scheduler_default`) qui consomme la boîte d'envoi.
  evidence: Les événements sont routés vers `async`, mais rien ne les consomme ; AD-19 décrit le service `worker`. À poser avec le premier handler d'événement (epic 4).
- source_spec: `_bmad-output/implementation-artifacts/spec-1-1-initialiser-depot-ci.md`
  summary: Vider ou réinitialiser l'EntityManager après une commande en échec sur `command.bus`.
  evidence: Après un rollback, les entités persistées restent planifiées dans l'UnitOfWork ; une seconde commande dans la même requête ou le même processus les écrirait. Le worker Messenger vide l'EM entre deux messages, pas entre deux commandes d'une même requête.
- source_spec: `_bmad-output/implementation-artifacts/spec-1-1-initialiser-depot-ci.md`
  summary: Choisir le format de sérialisation des événements dans la boîte d'envoi (JSON versionné plutôt que la sérialisation PHP native).
  evidence: `async` utilise le sérialiseur PHP natif par défaut : renommer ou déplacer une classe d'événement rend illisibles les messages déjà en file. À trancher avant le premier événement consommé en production.
- source_spec: `_bmad-output/implementation-artifacts/spec-1-2-proteger-contenu-editorial-local.md`
  summary: En production, `DATABASE_NAME` doit être exigé (pas de repli sur `app_dev`).
  evidence: `config/services.yaml` déclare `env(DATABASE_NAME): app_dev` pour tous les environnements ; un déploiement qui oublie la variable écrirait dans `app_dev` (à régler avec les stories 6.2 et 6.4).
- source_spec: `_bmad-output/implementation-artifacts/spec-1-2-proteger-contenu-editorial-local.md`
  summary: Appliquer par des règles `deny` de `.claude/settings.json` l'interdiction faite aux agents de toucher à l'instance de contenu.
  evidence: `AGENTS.md` interdit `app_contenu`, `bin/content-instance`, les volumes et `backups/` de l'instance, mais aucune permission ne l'impose ; fichier de contexte agent, à décider par Jef.
- source_spec: `_bmad-output/implementation-artifacts/spec-1-3-se-connecter-au-back-office.md`
  summary: Configurer `trusted_proxies` et `trusted_headers` pour que la limitation des connexions compte la vraie IP du client derrière le proxy Caddy.
  evidence: `LoginRateLimiter::clientNetwork()` lit `Request::getClientIp()` ; derrière un proxy non déclaré, tous les clients partagent l'IP du proxy et 5 échecs bloquent tout le monde (epic 6).
- source_spec: `_bmad-output/implementation-artifacts/spec-1-4-gerer-marques-statut.md`
  summary: Le contrôle d'origine des actions Publier/Dépublier exige `trusted_proxies` derrière le proxy TLS de production.
  evidence: `comesFromThisSite()` compare `Origin` à `getSchemeAndHttpHost()` ; derrière Caddy sans en-têtes de confiance, la requête paraît en http et toutes les actions répondraient 403 (même cause que le constat 16 de la 1.3, epic 6).

- source_spec: `_bmad-output/implementation-artifacts/spec-1-6-gerer-artistes-morceaux.md`
  summary: Mesurer la croissance de la mémoire de la suite PHPUnit, que `memory_limit` à 512M (story 1.6) pourrait masquer.
  evidence: pic de 125 Mo, sous la limite de 128 Mo, alors que la suite a dépassé 128M pendant l'implémentation ; même famille que les fins prématurées `zend_mm_heap corrupted` notées en 1.4 et 1.5. Pour trancher, mesurer la mémoire par classe de test (noyaux gardés par `disableReboot()`, services surchargés).
