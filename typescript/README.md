# Gilded Rose en TypeScript

Point de départ du [kata d’Emily Bache](https://github.com/emilybache/GildedRose-Refactoring-Kata/tree/main/TypeScript). Les [règles en français](../GildedRoseRequirements_fr.md) sont communes aux trois langages.

## Commandes

Depuis ce dossier, installer les dépendances avec `bun install --frozen-lockfile`, puis lancer :

- `bun run test` pour les tests Jest ;
- `bun run typecheck` pour vérifier les types ;
- `bun run fixture 2` pour afficher l’inventaire du jour 0 au jour 2.

## Organisation du code

- `Item` n’est pas modifiée.
- `GildedRose.updateQuality()` demande à chaque article de terminer sa journée.
- `createStockItem()` choisit la classe qui correspond au nom de l’article.
- `PerishableItem` est la classe abstraite. Elle fixe les trois phases d’une journée (qualité du jour, `sellIn`, ajustement après péremption) et garde la qualité entre 0 et 50.
- `StandardItem`, `ConjuredItem`, `AgedBrie` et `BackstagePass` ne contiennent que leur propre règle.
- `LegendaryItem` (Sulfuras) ne change jamais.

Pour ajouter un type d’article, créer sa classe et la déclarer dans `stock-item-factory.ts`.

## Tests

- `gilded-rose.spec.ts` vérifie une règle par ligne, après une journée.
- `golden-master.spec.ts` compare 20 jours d’un grand inventaire avec `test/resources/golden-master.txt`. Ce fichier est le même que celui des versions Java et PHP.
