# ADR 003 — API Platform Resources in Infrastructure Layer

**Date:** 2026-05-11  
**Status:** Accepted  
**Branch:** feat/fixtures-and-media

## Context

API Platform's maker bundle generates `ApiResource` classes in `src/ApiResource/` by default. In a DDD architecture, this placement is ambiguous: these classes are neither domain objects nor infrastructure concerns in the Symfony-convention sense, but they are clearly a delivery/presentation detail (HTTP/JSON-LD).

## Decision

Move all API Platform Resources and Providers from `src/ApiResource/Catalog/` to `src/Infrastructure/ApiPlatform/Catalog/`, following the DDD three-layer model strictly:

```
src/
├── Domain/           ← pure business logic, no framework dependencies
├── Application/      ← use cases / CQRS (to be added when needed)
└── Infrastructure/
    ├── ApiPlatform/  ← HTTP delivery (API Platform Resources + Providers)
    └── Persistence/  ← Doctrine repositories
```

Namespaces updated: `App\ApiResource\Catalog` → `App\Infrastructure\ApiPlatform\Catalog`.

## Rationale

- API Platform Resources are a **delivery mechanism** (HTTP/JSON-LD), not a domain concern. Infrastructure is the correct home.
- Keeps `src/` free of Symfony-convention folders that conflict with DDD intentions.
- Makes the architecture self-documenting: any class under `Infrastructure/` is framework-dependent by design.

## Consequences

- Deviates from Symfony maker bundle defaults → generated code must be moved manually or via `sed`.
- All agents and contributors must target `src/Infrastructure/ApiPlatform/` for new API resources.
- `AGENTS.md` updated accordingly.
