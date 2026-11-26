# ADR 001 — Repository Interfaces et inversion de dépendance (DDD)

- **Statut** : Accepté
- **Date** : 2026-05-07
- **Contexte** : Mise en place de la couche domaine sur la branche `feat/Entities`

---

## Diagramme

```mermaid
flowchart TD
    subgraph API["API Layer — src/ApiResource/Catalog/"]
        R[InstrumentResource\nDTO API Platform]
        P[InstrumentProvider]
    end

    subgraph Domain["Domain — src/Domain/Catalog/"]
        I[InstrumentRepositoryInterface]
        E[Instrument\nArtist · MusicPiece]
        VO[ValueObject\nInstrumentType · Genre]
    end

    subgraph Infra["Infrastructure — src/Infrastructure/Persistence/Doctrine/"]
        D[InstrumentRepository\nextends ServiceEntityRepository]
        DB[(PostgreSQL)]
    end

    Client -->|HTTP GET /instruments| P
    P -->|depends on| I
    P -->|maps entity →| R
    D -->|implements| I
    D -->|ORM queries| DB
    P -->|uses| E
    VO -->|typed field of| E

    style API fill:#1e3a5f,stroke:#4a90d9,color:#fff
    style Domain fill:#1e4d2b,stroke:#4caf50,color:#fff
    style Infra fill:#4d2b1e,stroke:#d97c4a,color:#fff
```

## Contexte

La documentation officielle Symfony génère des repositories directement liés à Doctrine via le Maker Bundle (`make:entity`). Ces repositories étendent `ServiceEntityRepository` et sont utilisés directement dans les controllers ou services, sans abstraction.

Dans ce projet, nous appliquons le **Domain-Driven Design (DDD)**, ce qui impose une règle stricte : **le domaine ne doit dépendre d'aucune bibliothèque technique** (Doctrine, Symfony, etc.).

## Décision

Chaque aggregate root possède deux fichiers distincts :

1. **Une interface** dans `src/Domain/Catalog/Repository/` — définit le *contrat métier* (quelles opérations sont nécessaires), sans aucun import technique.
2. **Une implémentation** dans `src/Infrastructure/Persistence/Doctrine/` — implémente ce contrat avec Doctrine.

```
src/
├── Domain/Catalog/Repository/
│   └── InstrumentRepositoryInterface.php   ← contrat (domaine pur)
└── Infrastructure/Persistence/Doctrine/
    └── InstrumentRepository.php             ← implémentation Doctrine
```

Symfony injecte automatiquement l'implémentation Doctrine partout où l'interface est demandée (autowiring par type-hint).

## Pourquoi `save()` et `remove()` alors que le Maker ne les génère pas ?

Le Maker Bundle adopte une approche pragmatique : il expose directement `EntityManagerInterface` dans les services. C'est simple, mais cela fait "fuiter" un détail d'implémentation Doctrine dans le code applicatif.

Avec des interfaces de repository, on exprime l'intention métier :

```php
// ✅ DDD : le domaine exprime ce dont il a besoin
interface InstrumentRepositoryInterface {
    public function save(Instrument $instrument): void;
    public function remove(Instrument $instrument): void;
}

// ❌ Sans interface : le service connaît Doctrine
$this->entityManager->persist($instrument);
$this->entityManager->flush();
```

L'appel à `persist()` + `flush()` est un détail d'implémentation Doctrine, pas une notion du domaine.

## Bénéfices

| Bénéfice | Explication |
|----------|-------------|
| **Testabilité** | On peut injecter un `InMemoryInstrumentRepository` dans les tests sans base de données |
| **Interchangeabilité** | Changer d'ORM (ou utiliser une API externe) ne touche pas au domaine |
| **Domaine pur** | `src/Domain/` ne contient aucun `use Doctrine\...` |
| **Inversion de dépendance** | La flèche de dépendance pointe *vers* le domaine, jamais vers l'infrastructure |

## Conséquences

- Légèrement plus de fichiers à créer par aggregate root (interface + implémentation).
- Les providers API Platform dépendent de l'interface, pas de la classe concrète.
- Ajouter une méthode de requête nécessite de la déclarer dans l'interface **et** de l'implémenter — ce qui est voulu : cela force à réfléchir au contrat avant l'implémentation.

## Alternatives envisagées

- **Utiliser directement `ServiceEntityRepository`** sans interface : plus simple, approche standard Symfony, mais couplage fort à Doctrine dans le domaine.
- **Repository générique** (pattern `GenericRepository<T>`) : possible, mais moins expressif et plus complexe à typer en PHP.
