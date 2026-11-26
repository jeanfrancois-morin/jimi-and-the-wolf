# ADR 002 — Gestion des médias avec VichUploader

- **Statut** : Accepté
- **Date** : 2026-05-07
- **Contexte** : Ajout des images pour Artist, Instrument et MusicPiece

---

## Contexte

Le projet nécessite de stocker des images associées aux entités du catalogue (photos d'instruments, pochettes de morceaux, portraits d'artistes). Plusieurs approches existent pour gérer les uploads de fichiers dans Symfony.

## Décision

Utilisation de **[VichUploader Bundle](https://github.com/dustin10/VichUploaderBundle)** (v2.x) pour la gestion des uploads.

### Options envisagées

| Option | Pour | Contre |
|--------|------|--------|
| **VichUploader** | Intégration Doctrine native, naming automatique, éprouvé | Dépendance supplémentaire |
| Upload manuel (Symfony HttpFoundation) | Contrôle total | Boilerplate important, gestion du nommage à la main |
| Stockage URL externe uniquement | Simplicité | Pas de gestion locale, dépend d'un CDN dès le départ |

### Configuration adoptée

Trois mappings définis dans `config/packages/vich_uploader.yaml` :

```yaml
vich_uploader:
    db_driver: orm
    mappings:
        instrument_image:
            uri_prefix: /uploads/instruments
            upload_destination: '%kernel.project_dir%/public/uploads/instruments'
            namer: Vich\UploaderBundle\Naming\SmartUniqueNamer
        music_piece_image: ...
        artist_image: ...
```

### Pattern appliqué sur les entités

Chaque entité gère deux propriétés :
- `$imageFile` (`?File`) — non persistée en BDD, annotée `#[Vich\UploadableField]`, déclenche l'upload
- `$imageName` (`?string`) — persistée en BDD (colonne `image_name`), contient le nom du fichier généré

Le setter `setImageFile()` met à jour `$updatedAt` pour déclencher le listener Doctrine de VichUploader.

## Conséquences

- Les fichiers sont stockés localement dans `public/uploads/{entity}/`
- **Migration future vers S3/CDN** : remplacer le `upload_destination` par un adapter Flysystem — le reste du code (entités, API) est inchangé
- Les fixtures utilisent `setImageName()` directement (copie de fichiers dans le répertoire d'upload) sans passer par le mécanisme d'upload HTTP

## Diagramme

```mermaid
flowchart LR
    subgraph Entity
        IF["imageFile: ?File\n(non persisté)"]
        IN["imageName: ?string\n(ORM column)"]
    end

    subgraph VichUploader
        V["VichUploaderBundle\nListener Doctrine"]
    end

    subgraph Storage
        FS["public/uploads/{entity}/\n(local filesystem)"]
    end

    IF -->|"setImageFile() → updatedAt"| V
    V -->|"SmartUniqueNamer → setImageName()"| IN
    V -->|"store file"| FS
    IN -->|"uri_prefix + imageName"| URL["URL publique\n/uploads/{entity}/file.jpg"]
```
