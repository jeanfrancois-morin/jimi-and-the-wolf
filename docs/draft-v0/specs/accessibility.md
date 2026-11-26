# Accessibilité — Règles & Décisions

## A11Y-01 · Images décoratives vs informatives

**Règle** : Par défaut, toutes les images de l'application sont considérées comme **décoratives** (`alt=""`).

**Justification** : En l'absence d'un système explicite pour qualifier le contenu d'une image (légende rédactionnelle, flag en base, etc.), laisser un `alt` vide est plus sûr que d'injecter un texte alternatif générique potentiellement trompeur pour les lecteurs d'écran.

**Exception à implémenter ultérieurement** : quand une image est identifiée comme *informative* (ex. : photo de l'instrument avec une légende validée), le champ `altText` correspondant devra être renseigné en base et exposé par l'API.

**Application** :
- `InstrumentImage` : `alt` optionnel, valeur par défaut `""`. L'attribut HTML `alt=""` doit **toujours être présent** dans le DOM.
- Dans `InstrumentCard` et tout autre composant qui affiche une image d'instrument : ne pas passer de `alt` (laisse la valeur par défaut `""`).
- Référence : [WCAG 2.1 – 1.1.1 Contenu non textuel](https://www.w3.org/WAI/WCAG21/Understanding/non-text-content)
