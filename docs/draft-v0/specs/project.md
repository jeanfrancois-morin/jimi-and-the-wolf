# Spécifications du Projet : Jimi and the Wolf

## 1. Vision Globale
- **Objectif :** Créer une plateforme de collection d'instruments de musique en ligne, permettant aux utilisateurs de découvrir des instruments et de pouvoir écouter des morceaux célèbres joués avec ces instruments. Exemple : une Fender Stratocaster série L utilisée par David Gilmour sur "Another Brick in the Wall". La plateforme s'appellera "Jimi and the Wolf" en clin d'œil à Pierre et le Loup, la pièce de Prokofiev où chaque personnage est représenté par un instrument de musique. Ici, un morceau de musique célèbre sera associé à un instrument de musique iconique, créant ainsi une expérience immersive pour les utilisateurs.
- **Public cible :** Les passionnés de musique, les collectionneurs d'instruments, et les curieux souhaitant découvrir l'histoire des instruments de musique.
- **Valeur ajoutée :** La plateforme propose deux entrées : par instrument et par morceau de musique, offrant une expérience unique de découverte musicale. Les utilisateurs peuvent explorer les instruments utilisés dans leurs morceaux préférés et découvrir de nouveaux morceaux associés à des instruments qu'ils aiment. De plus, la plateforme mettra en avant des anecdotes et des histoires fascinantes sur les instruments et les morceaux, enrichissant ainsi l'expérience utilisateur. Les utilisateurs pourront contribuer en ajoutant leurs propres anecdotes et découvertes, créant ainsi une communauté engagée autour de la musique et des instruments. Ils seront également encouragés à partager en commentaires des précisions sur les instruments et les morceaux.

## 2. Exigences Techniques (Stack)
- **Frontend :** React avec TypeScript, Tailwind CSS pour le design, Vite pour le bundling monté dans un projet Symfony 8 avec Symfony & Vite https://symfony-vite.pentatrion.com/
- **Backend :** Symfony avec API Platform
- **Base de données :** PostgreSQL
- **Serveur :** FrankenPHP intégré dans environnement Symfony Docker https://github.com/dunglas/symfony-docker.
- **Authentification :** SSO avec Google, Qobuz, Spotify, etc.
- **Déploiement :** Docker, CI/CD avec GitHub Actions vers VPS (Ex: DigitalOcean, AWS EC2, OVH)

## 3. Fonctionnalités Clés (MVP)
- [ ] **Feature A :** Parcourir le catalogue d'instruments classé par marque, modèle, époque, etc. Afficher un instrument avec sa fiche détaillée (description, photos, morceaux associés, anecdotes, etc.). Lire le ou les morceaux associés à un instrument directement sur la plateforme.
- [ ] **Feature B :** Parcourir le catalogue de morceaux de musique classé par genre, époque, etc. Afficher un morceau avec sa fiche détaillée (description, photos, instruments associés, anecdotes, etc.). Lire le morceau directement sur la plateforme.
- [ ] **Feature C :** Un lecteur de musique intégré pour écouter les morceaux associés aux instruments. La lecture n'est pas interrompue lorsque l'utilisateur navigue entre les pages, offrant une expérience fluide. L'historique de lecture est sauvegardé pour chaque utilisateur, permettant de reprendre la lecture là où elle a été laissée.

## 4. Architecture & Design
- **Structure des dossiers :** Backend : DDD (Domain-Driven Design) — `Domain/`, `Infrastructure/Persistence/`, `Infrastructure/ApiPlatform/`. Frontend : architecture domain-alignée — `components/ui/` (primitives génériques), `components/<domaine>/` (ex. `catalog/`), `components/pages/` (routes), `api/` (hooks TanStack Query), `types/` (types TS), `lib/` (utilitaires partagés).
- **Aesthétique :** Plateforme de streaming de musique avec une interface moderne type Spotify, Deezer, Qobuz, etc. Utilisation de couleurs sombres avec des accents de couleurs vives pour les éléments interactifs.
- **Standards de code :** Biome pour le frontend, PHPStan pour le backend, respect des conventions PSR-12 pour PHP et des meilleures pratiques React/TypeScript.

## 5. Contraintes & Sécurité
- **Secrets :** (Gestion via .env obligatoire)
- **Performance :** (Ex: Score Lighthouse > 90)
- **Open Source :** (Ex: Licence MIT, README complet, contribution guide)

## 6. Prochaines Étapes Immédiates
1. ~~Initialisation du dépôt avec la structure de base.~~ ✅
2. ~~Configuration de l'environnement de développement (Docker, Symfony, Vite).~~ ✅
3. ~~Modélisation du domaine (DDD) + Migrations + API Platform (Resources/Providers).~~ ✅
4. ~~Fixtures & seed data (Artists, Instruments, MusicPieces).~~ ✅
5. ~~Rédaction des user stories (CAT-01..06, PLY-01..06) + GitHub Issues #1–#12.~~ ✅
6. Développement du frontend React 19 — CAT-01 : liste instruments *(en cours)*.
7. Authentification SSO (Google, Spotify, Qobuz, etc.).
8. Déploiement CI/CD (GitHub Actions → VPS).
